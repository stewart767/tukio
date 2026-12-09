<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'app_id' => env('WHATSAPP_APP_ID'),
        'app_secret' => env('WHATSAPP_APP_SECRET'),
        'config_id' => env('WHATSAPP_CONFIG_ID'),
        'graph_api_version' => env('WHATSAPP_GRAPH_API_VERSION', 'v22.0'),
        'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN'),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'sender_phone' => env('WHATSAPP_SENDER_PHONE', '255638632570'),
    ],

    'wazuh' => [
        'host' => env('WAZUH_HOST', '127.0.0.1'),
        'port' => (int) env('WAZUH_PORT', 55000),
        'user' => env('WAZUH_USER', 'wazuh-wui'),
        'password' => env('WAZUH_PASSWORD', ''),
        'verify_ssl' => (bool) env('WAZUH_VERIFY_SSL', false),
        'enabled' => (bool) env('WAZUH_ENABLED', false),
    ],

    'beem' => [
        'api_key' => env('BEEM_API_KEY'),
        'secret_key' => env('BEEM_SECRET_KEY'),
        'from' => env('BEEM_WHATSAPP_FROM', '255638632570'),
        'broadcast_base' => env('BEEM_BROADCAST_BASE', 'https://apibroadcast.beem.africa'),
        'chat_base' => env('BEEM_CHAT_BASE', 'https://apichatcore.beem.africa'),
    ],

    'sms' => [
        'beem' => [
            'api_key' => env('BEEM_SMS_API_KEY'),
            'secret_key' => env('BEEM_SMS_SECRET_KEY'),
            'sender_id' => env('BEEM_SMS_SENDER_ID'),
            'callback_url' => env('BEEM_SMS_CALLBACK_URL'),
        ],
    ],

    'flutterwave' => [
        'public_key' => env('FLW_PUBLIC_KEY'),
        'secret_key' => env('FLW_SECRET_KEY'),
        'encryption_key' => env('FLW_ENCRYPTION_KEY'),
        'currency' => env('FLW_CURRENCY', 'TZS'),
        'environment' => env('FLW_ENV', 'production'),
    ],

];
