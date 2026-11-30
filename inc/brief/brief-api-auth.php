<?php

function brief_api_json_response(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function brief_api_request_key(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';

    if ($header === '' && function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (is_array($headers)) {
            $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
    }

    if (is_string($header) && preg_match('/^Bearer\s+(.+)$/i', trim($header), $matches)) {
        return trim($matches[1]);
    }

    $apiKey = $_SERVER['HTTP_X_ORBIT_API_KEY'] ?? null;

    if (($apiKey === null || $apiKey === '') && function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (is_array($headers)) {
            $apiKey = $headers['X-Orbit-Api-Key'] ?? $headers['x-orbit-api-key'] ?? null;
        }
    }

    return is_string($apiKey) && $apiKey !== '' ? trim($apiKey) : null;
}

function brief_api_require_auth(): void
{
    $expected = getenv('CRM_API_KEY') ?: '';

    if ($expected === '') {
        brief_api_json_response(503, ['error' => 'API key is not configured on the server.']);
    }

    $provided = brief_api_request_key();

    if ($provided === null || ! hash_equals($expected, $provided)) {
        brief_api_json_response(401, ['error' => 'Unauthorized']);
    }
}
