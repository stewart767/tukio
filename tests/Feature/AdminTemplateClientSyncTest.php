<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Host;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\TemplateField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTemplateClientSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_selected_boxes_render_exclusively_on_client_preview_and_survive_metadata_edit(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $template = Template::create([
            'name' => 'Godlisten Wedding Card',
            'slug' => 'godlisten-wedding-card',
            'category' => 'wedding',
            'template_type' => 'custom',
            'price' => 0,
            'currency' => 'TZS',
            'is_paid' => false,
            'version' => '1.0',
            'artwork_path' => 'templates/artwork/sample.jpg',
            'preview_image' => 'templates/previews/sample.jpg',
            'artwork_width' => 1000,
            'artwork_height' => 1400,
            'view_path' => 'invitations.templates.artwork-overlay.invitation',
            'is_active' => true,
            'approval_status' => 'approved',
            'created_by' => $admin->id,
            'placeholder_config' => [
                'fields' => [
                    'guest_name' => ['x' => 0.1, 'y' => 0.28, 'width' => 0.8, 'height' => 0.08, 'type' => 'text'],
                    'invitation_text' => ['x' => 0.1, 'y' => 0.38, 'width' => 0.8, 'height' => 0.10, 'type' => 'textarea'],
                    'event_title' => ['x' => 0.1, 'y' => 0.50, 'width' => 0.8, 'height' => 0.08, 'type' => 'text'],
                    'qr_code' => ['x' => 0.75, 'y' => 0.76, 'width' => 0.16, 'height' => 0.16, 'type' => 'qr'],
                ],
            ],
        ]);

        // 1. SuperAdmin saves ONLY guest_name and qr_code in Visual Editor
        $response = $this->actingAs($admin)->postJson(route('admin.templates.editor.update', $template), [
            'approve' => 1,
            'fields' => [
                'guest_name' => [
                    'label' => 'Invitee / Guest Name',
                    'type' => 'text',
                    'x' => 0.52,
                    'y' => 0.51,
                    'width' => 0.42,
                    'height' => 0.07,
                    'font_family' => 'Playfair Display',
                    'font_size' => 24,
                    'color' => '#FFFFFF',
                    'alignment' => 'center',
                    'is_editable' => true,
                ],
                'qr_code' => [
                    'label' => 'QR Pass Code',
                    'type' => 'qr',
                    'x' => 0.76,
                    'y' => 0.78,
                    'width' => 0.16,
                    'height' => 0.16,
                ],
            ],
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        // Verify removed fields were deleted from template_fields
        $dbKeys = TemplateField::where('template_id', $template->id)->pluck('field_key')->sort()->values()->all();
        $this->assertEquals(['guest_name', 'qr_code'], $dbKeys);

        // 2. SuperAdmin also edits metadata via /admin/templates/{id} (PUT) with guest_name + qr_code checked
        $updateResponse = $this->actingAs($admin)->put(route('admin.templates.update', $template), [
            'name' => 'Godlisten Wedding Card Updated',
            'slug' => 'godlisten-wedding-card',
            'category' => 'wedding',
            'template_type' => 'custom',
            'price' => 0,
            'currency' => 'TZS',
            'version' => '1.1',
            'fields' => ['guest_name', 'qr_code'],
        ]);

        $updateResponse->assertRedirect(route('admin.templates.index'));

        $template->refresh();
        $normalized = $template->getNormalizedFields();
        $this->assertArrayHasKey('guest_name', $normalized);
        $this->assertArrayHasKey('qr_code', $normalized);
        $this->assertCount(2, $normalized);
        $this->assertEquals(0.52, $normalized['guest_name']['x']);
        $this->assertEquals('#FFFFFF', $normalized['guest_name']['color']);

        // 3. Client (Host) previews an invitation using this template
        $host = Host::create([
            'full_name' => 'Innocent Moshi',
            'email' => 'innocent@example.com',
            'phone' => '+255712345678',
            'event_type' => 'wedding',
            'number_of_guests' => 200,
            'total_cost' => 500000,
            'event_configured' => true,
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $event = Event::create([
            'host_id' => $host->id,
            'template_id' => $template->id,
            'title' => 'Innocent & Miriam Wedding',
            'category' => 'wedding',
            'date' => '2026-12-19',
            'time' => '18:00:00',
            'venue' => 'Regal Naivera Complex A',
            'address' => 'Dar es Salaam, Tanzania',
            'status' => 'upcoming',
            'custom_data' => [
                'groom_parents' => 'INNOCENT MOSHI',
                'bride_parents' => 'MIRIAM MASANJA',
            ],
        ]);

        $guest = Guest::create([
            'event_id' => $event->id,
            'full_name' => 'RICHARD NYAULINGO',
            'phone' => '+255711111111',
            'guest_type' => 'double',
            'pax' => 2,
        ]);

        $invitation = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'template_id' => $template->id,
            'slug' => 'richard-nyaulingo-test',
            'type' => 'whatsapp',
            'status' => 'sent',
        ]);

        $previewResponse = $this->actingAs($host, 'host')
            ->get(route('host.invitations.preview', $invitation));

        $previewResponse->assertOk();
        $html = $previewResponse->getContent();

        // Guest name, QR code, and DOUBLE pass badge MUST be rendered
        $this->assertStringContainsString('RICHARD NYAULINGO', $html);
        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('DOUBLE', $html);

        // Switching guest to single MUST render SINGLE under QR code
        $guest->update(['guest_type' => 'single', 'pax' => 1]);
        $singleHtml = $this->actingAs($host, 'host')
            ->get(route('host.invitations.preview', $invitation))
            ->getContent();
        $this->assertStringContainsString('SINGLE', $singleHtml);

        // Legacy fallback text MUST NOT appear on the card!
        $this->assertStringNotContainsString('Zaburi 118:23', $html);
        $this->assertStringNotContainsString('FAMILIA YA BWANA &amp; BIBI INNOCENT MOSHI', $html);
        $this->assertStringNotContainsString('Kwa furaha, upendo na heshima kubwa', $html);

        // 4. Guest submits RSVP via public invitation link -> MUST sync into event_rsvps for Host RSVP List
        $rsvpResponse = $this->postJson(route('invitation.rsvp', ['slug' => $invitation->slug]), [
            'rsvp_status' => 'attending',
            'plus_one_count' => 1,
            'rsvp_notes' => 'Hongera sana, nitakuwepo!',
        ]);
        $rsvpResponse->assertOk()->assertJson(['success' => true, 'rsvp_status' => 'attending']);

        $this->assertDatabaseHas('event_rsvps', [
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'full_name' => 'RICHARD NYAULINGO',
            'attendance_status' => 'attending',
            'plus_one_count' => 1,
        ]);
    }

    public function test_corrupted_flat_placeholder_config_self_heals_from_template_fields_configuration(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);

        $template = Template::create([
            'name' => 'Previously Overwritten Template',
            'slug' => 'previously-overwritten',
            'category' => 'wedding',
            'template_type' => 'custom',
            'artwork_path' => 'templates/artwork/sample.jpg',
            'view_path' => 'invitations.templates.artwork-overlay.invitation',
            'is_active' => true,
            'created_by' => $admin->id,
            // Simulates the old bug where update() replaced placeholder_config with flat strings
            'placeholder_config' => ['guest_name', 'qr_code'],
        ]);

        TemplateField::create([
            'template_id' => $template->id,
            'field_key' => 'guest_name',
            'field_label' => 'Invitee / Guest Name',
            'field_type' => 'text',
            'configuration' => ['x' => 0.50, 'y' => 0.50, 'width' => 0.40, 'height' => 0.08, 'type' => 'text'],
        ]);

        TemplateField::create([
            'template_id' => $template->id,
            'field_key' => 'qr_code',
            'field_label' => 'QR Pass Code',
            'field_type' => 'qr',
            'configuration' => ['x' => 0.75, 'y' => 0.75, 'width' => 0.16, 'height' => 0.16, 'type' => 'qr'],
        ]);

        TemplateField::create([
            'template_id' => $template->id,
            'field_key' => 'venue',
            'field_label' => 'Venue',
            'field_type' => 'text',
            'configuration' => ['x' => 0.10, 'y' => 0.70, 'width' => 0.80, 'height' => 0.06, 'type' => 'text'],
        ]);

        $recovered = $template->getNormalizedFields();
        $this->assertEquals(['guest_name', 'qr_code'], array_keys($recovered));
        $this->assertEquals(0.50, $recovered['guest_name']['x']);
    }
}
