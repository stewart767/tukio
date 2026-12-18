<?php

namespace App\Services;

use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BulkSmsService
{
    public const MAX_SMS_LENGTH = 160;

    protected string $apiKey;
    protected string $secretKey;
    protected string $senderId;
    protected ?string $callbackUrl;
    protected string $endpoint;

    public function __construct(protected SystemSettingsService $settings)
    {
        $this->apiKey = (string) ($this->settings->get('sms.beem.api_key') ?: config('services.sms.beem.api_key', ''));
        $this->secretKey = (string) ($this->settings->get('sms.beem.secret_key') ?: config('services.sms.beem.secret_key', ''));
        $this->senderId = (string) ($this->settings->get('sms.beem.sender_id') ?: config('services.sms.beem.sender_id', 'TUKIO360'));
        $this->callbackUrl = $this->settings->get('sms.beem.callback_url') ?: config('services.sms.beem.callback_url');
        $this->endpoint = (string) config('services.sms.beem.endpoint', 'https://apisms.beem.africa/v1/send');
    }

    /**
     * Check if the Bulk SMS API is properly configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey)
            && !empty($this->secretKey)
            && !empty($this->senderId)
            && $this->apiKey !== 'your_beem_sms_api_key_here'
            && $this->secretKey !== 'your_beem_sms_secret_key_here';
    }

    /**
     * Get HTTP client options including CA bundle if configured/present.
     */
    protected function httpOptions(): array
    {
        $options = [];
        $caCert = config('services.sms.beem.ca_bundle')
            ?: (env('HTTP_CA_BUNDLE') ? base_path((string) env('HTTP_CA_BUNDLE')) : base_path('storage/certs/cacert.pem'));

        if (!empty($caCert) && file_exists($caCert)) {
            $options['verify'] = $caCert;
        }

        return $options;
    }

    /**
     * Normalize phone number to Tanzanian international format (255XXXXXXXXX) without '+'.
     */
    public function formatPhoneNumber(string $phoneNumber): string
    {
        $clean = preg_replace('/[^\d]/', '', $phoneNumber);
        if (str_starts_with($clean, '0')) {
            $clean = '255' . substr($clean, 1);
        } elseif (strlen($clean) === 9 && in_array(substr($clean, 0, 1), ['6', '7'], true)) {
            $clean = '255' . $clean;
        }
        return $clean;
    }

    /**
     * Send a single SMS via Beem Africa Bulk SMS API.
     */
    public function sendSingle(string $phoneNumber, string $message, int $recipientId = 1): array
    {
        return $this->sendBulk([
            [
                'recipient_id' => $recipientId,
                'dest_addr' => $this->formatPhoneNumber($phoneNumber),
            ],
        ], $message);
    }

    /**
     * Send a bulk SMS to multiple recipients with the same message text.
     *
     * @param array<int, array{recipient_id: int|string, dest_addr: string}> $recipients
     */
    public function sendBulk(array $recipients, string $message): array
    {
        if (!$this->isConfigured()) {
            Log::warning('Bulk SMS API is not configured.');
            return [
                'success' => false,
                'error' => 'Bulk SMS API credentials are not configured in Admin Settings.',
            ];
        }

        $formattedRecipients = [];
        foreach ($recipients as $index => $recipient) {
            $dest = $this->formatPhoneNumber((string) ($recipient['dest_addr'] ?? $recipient['phone'] ?? ''));
            if (strlen($dest) >= 10) {
                $formattedRecipients[] = [
                    'recipient_id' => (string) ($recipient['recipient_id'] ?? ($index + 1)),
                    'dest_addr' => $dest,
                ];
            }
        }

        if (empty($formattedRecipients)) {
            return [
                'success' => false,
                'error' => 'No valid recipient phone numbers provided.',
            ];
        }

        $payload = [
            'source_addr' => $this->senderId,
            'schedule_time' => '',
            'encoding' => 0,
            'message' => $message,
            'recipients' => $formattedRecipients,
        ];

        try {
            $response = Http::withOptions($this->httpOptions())->withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':' . $this->secretKey),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(25)->post($this->endpoint, $payload);

            $json = $response->json() ?? [];

            if ($response->successful() && ($json['successful'] ?? true)) {
                Log::info('Bulk SMS sent successfully', [
                    'recipient_count' => count($formattedRecipients),
                    'request_id' => $json['request_id'] ?? null,
                ]);

                return [
                    'success' => true,
                    'request_id' => $json['request_id'] ?? null,
                    'valid' => $json['valid'] ?? count($formattedRecipients),
                    'invalid' => $json['invalid'] ?? 0,
                    'response' => $json,
                ];
            }

            Log::error('Bulk SMS API returned error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'status' => $response->status(),
                'error' => $json['message'] ?? $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error('Bulk SMS exception', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Normalize text to single-line GSM-7 safe characters so Beem counts 160 chars per SMS.
     */
    protected function sanitizeGsmText(string $text): string
    {
        $replacements = [
            "\r\n" => ' ',
            "\n" => ' ',
            "\r" => ' ',
            '‘' => "'",
            '’' => "'",
            '“' => '"',
            '”' => '"',
            '–' => '-',
            '—' => '-',
            '…' => '...',
            '•' => '-',
        ];
        $text = strtr($text, $replacements);
        // Strip emojis / non-ASCII symbols that force UCS-2 (70-char SMS limit)
        $text = preg_replace('/[^\x20-\x7E]/', '', $text) ?? $text;
        $text = preg_replace('/\s+/', ' ', $text) ?? $text;

        return trim($text);
    }

    /**
     * Build concise invitation SMS (strictly <= 160 chars for Beem Africa single-SMS limit)
     * containing the Guest Name, Event details, and Card Number (invitation_code).
     */
    public function prepareInvitationSmsText(Invitation $invitation, ?string $customMessage = null): string
    {
        $invitation->loadMissing(['guest', 'event']);
        $guest = $invitation->guest;
        $event = $invitation->event;

        $guestName = $this->sanitizeGsmText((string) ($guest?->full_name ?: 'Mgeni'));
        $eventTitle = $this->sanitizeGsmText((string) ($event?->title ?: 'Tukio'));
        $venue = $this->sanitizeGsmText((string) ($event?->venue ?: ''));
        $dateFormatted = $event?->date ? Carbon::parse($event->date)->format('d/m/Y') : '';
        $passType = (strtolower((string) ($guest?->guest_type ?? 'single')) === 'double' || ((int) ($guest?->pax ?? 1)) > 1)
            ? 'DOUBLE'
            : 'SINGLE';

        // Always ensure we have a Card Number (invitation_code)
        $cardNo = trim((string) ($guest?->invitation_code ?: ''));
        if ($cardNo === '' && $guest) {
            $cardNo = str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
            $guest->update(['invitation_code' => $cardNo]);
        }
        if ($cardNo === '') {
            $cardNo = trim((string) ($guest?->pin_code ?: $invitation->sms_code ?: ''));
        }

        // Mandatory suffix with Card Number (never truncated)
        $cardSuffix = $cardNo !== ''
            ? "Kadi No: {$cardNo} ({$passType})."
            : "Kadi: {$passType}.";

        // Ignore legacy WhatsApp default placeholder text
        $cleanCustom = $this->sanitizeGsmText((string) ($customMessage ?? ''));
        $lowerCustom = strtolower($cleanCustom);
        $isLegacyDefault = $cleanCustom === ''
            || str_contains($lowerCustom, 'click below to view your digital card')
            || str_contains($lowerCustom, 'cordially invited to our special celebration');

        // Keep guest name concise if extremely long
        if (strlen($guestName) > 28) {
            $guestName = rtrim(substr($guestName, 0, 27)) . '.';
        }

        $prefix = "Habari {$guestName}, ";
        $maxLen = self::MAX_SMS_LENGTH;
        $available = $maxLen - strlen($prefix) - strlen($cardSuffix) - 1; // 1 space before suffix

        if (!$isLegacyDefault) {
            $body = $cleanCustom;
            // Append date if it fits comfortably
            if ($dateFormatted !== '' && strlen($body) + strlen(" Trh:{$dateFormatted}.") <= $available) {
                $body = rtrim($body, '. ') . ". Trh:{$dateFormatted}.";
            }
            if (strlen($body) > $available) {
                $body = rtrim(substr($body, 0, max(0, $available - 3)), ' .,;:') . '...';
            }
            $sms = trim("{$prefix}{$body} {$cardSuffix}");
        } else {
            // Try full concise format first: event + date + venue
            $candidates = [];
            $datePart = $dateFormatted !== '' ? " Trh:{$dateFormatted}." : '';
            $venuePart = $venue !== '' ? " Ukumbi:{$venue}." : '';

            $candidates[] = "unaalikwa {$eventTitle}.{$datePart}{$venuePart}";
            $candidates[] = "unaalikwa {$eventTitle}.{$datePart}";
            if ($venue !== '') {
                $shortVenue = strlen($venue) > 20 ? substr($venue, 0, 20) : $venue;
                $shortTitle = strlen($eventTitle) > 25 ? substr($eventTitle, 0, 25) : $eventTitle;
                $candidates[] = "unaalikwa {$shortTitle}.{$datePart} Ukumbi:{$shortVenue}.";
            }
            $candidates[] = "unaalikwa {$eventTitle}.";

            $chosenBody = null;
            foreach ($candidates as $candidate) {
                $candidate = $this->sanitizeGsmText($candidate);
                if (strlen($candidate) <= $available) {
                    $chosenBody = $candidate;
                    break;
                }
            }

            if ($chosenBody === null) {
                $fallback = $this->sanitizeGsmText("unaalikwa {$eventTitle}.{$datePart}");
                $chosenBody = rtrim(substr($fallback, 0, max(0, $available - 3)), ' .,;:') . '...';
            }

            $sms = trim("{$prefix}{$chosenBody} {$cardSuffix}");
        }

        // Final hard cap at 160 characters while preserving Card Number at the end
        if (strlen($sms) > $maxLen) {
            $keepHead = max(0, $maxLen - strlen($cardSuffix) - 1);
            $sms = rtrim(substr($sms, 0, $keepHead)) . ' ' . $cardSuffix;
            if (strlen($sms) > $maxLen) {
                $sms = substr($sms, 0, $maxLen);
            }
        }

        return $sms;
    }

    /**
     * Send personalized invitation SMS for a single Invitation model and update its status.
     */
    public function sendInvitationSms(Invitation $invitation, ?string $customMessage = null): array
    {
        $invitation->loadMissing(['guest', 'event']);
        $guest = $invitation->guest;

        if (!$guest || empty($guest->phone)) {
            return [
                'success' => false,
                'error' => 'Guest phone number is missing.',
            ];
        }

        $smsText = $this->prepareInvitationSmsText($invitation, $customMessage);
        $result = $this->sendSingle($guest->phone, $smsText, (int) $invitation->id);

        if ($result['success']) {
            $invitation->update([
                'status' => 'sent',
                'sent_at' => now(),
                'sms_code' => $guest->pin_code ?: $invitation->sms_code,
            ]);
        } else {
            $invitation->update([
                'status' => 'failed',
            ]);
        }

        return $result;
    }

    /**
     * Send personalized invitation SMS to a collection of Invitations.
     */
    public function sendBulkInvitationSms(iterable $invitations, ?string $customMessage = null): array
    {
        $sent = 0;
        $failed = 0;
        $errors = [];

        foreach ($invitations as $invitation) {
            $res = $this->sendInvitationSms($invitation, $customMessage);
            if ($res['success']) {
                $sent++;
            } else {
                $failed++;
                $errors[] = $res['error'] ?? 'Unknown SMS error';
            }
        }

        return [
            'success' => $sent > 0 && $failed === 0,
            'sent_count' => $sent,
            'failed_count' => $failed,
            'errors' => array_unique($errors),
        ];
    }

    /**
     * Check Beem SMS credit balance / test API credentials.
     */
    public function testConnection(): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'SMS Gateway credentials are not configured.',
            ];
        }

        try {
            $response = Http::withOptions($this->httpOptions())->withHeaders([
                'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':' . $this->secretKey),
                'Accept' => 'application/json',
            ])->timeout(15)->get('https://apisms.beem.africa/public/v1/vendors/balance');

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'message' => 'Bulk SMS API connected successfully.',
                    'balance' => $data['data']['credit_balance'] ?? null,
                    'data' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => 'Bulk SMS authentication failed: ' . $response->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Bulk SMS connection error: ' . $e->getMessage(),
            ];
        }
    }
}
