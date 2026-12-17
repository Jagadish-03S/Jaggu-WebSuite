<?php
/**
 * Supabase REST API Configuration & cURL Helper
 *
 * Reads credentials from environment variables:
 *   - SUPABASE_URL
 *   - SUPABASE_PUBLISHABLE_KEY
 */

function get_supabase_config(): array {
    $url = getenv('SUPABASE_URL') ?: ($_ENV['SUPABASE_URL'] ?? ($_SERVER['SUPABASE_URL'] ?? ''));
    $key = getenv('SUPABASE_PUBLISHABLE_KEY') ?: ($_ENV['SUPABASE_PUBLISHABLE_KEY'] ?? ($_SERVER['SUPABASE_PUBLISHABLE_KEY'] ?? ''));

    return [
        'url' => rtrim(trim((string)$url), '/'),
        'key' => trim((string)$key),
    ];
}

function supabase_insert_registration(array $payload): array {
    $config = get_supabase_config();

    if ($config['url'] === '' || $config['key'] === '') {
        return [
            'ok' => false,
            'error' => 'Supabase configuration is missing. Please set SUPABASE_URL and SUPABASE_PUBLISHABLE_KEY environment variables.',
        ];
    }

    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'error' => 'PHP cURL extension is not enabled on this server.',
        ];
    }

    $endpoint = $config['url'] . '/rest/v1/student_registrations';
    $jsonBody = json_encode($payload);

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $jsonBody,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $config['key'],
            'Authorization: Bearer ' . $config['key'],
            'Content-Type: application/json',
            'Prefer: return=representation',
        ],
    ]);

    $responseBody = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($responseBody === false || $curlErr !== '') {
        return [
            'ok' => false,
            'error' => 'Network error while connecting to Supabase: ' . $curlErr,
        ];
    }

    $decoded = json_decode($responseBody, true);

    if ($httpCode === 409) {
        return [
            'ok' => false,
            'error' => 'A registration with this registration number already exists. Please try submitting again.',
        ];
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        $apiMsg = is_array($decoded) && isset($decoded['message']) ? $decoded['message'] : 'Database insertion failed (HTTP ' . $httpCode . ').';
        return [
            'ok' => false,
            'error' => 'Supabase API error: ' . $apiMsg,
        ];
    }

    return [
        'ok' => true,
        'data' => is_array($decoded) && isset($decoded[0]) ? $decoded[0] : $payload,
    ];
}
