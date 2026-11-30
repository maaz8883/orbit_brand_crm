<?php

require_once __DIR__ . '/brief-crm-fetch.php';

/** @param array<string, mixed> $data
 * @param list<array<string, mixed>> $attachments
 * @param array{client_name: ?string, client_email: ?string} $clientMeta
 */
function brief_submit_to_crm(
    int $saleId,
    string $briefType,
    string $formPath,
    array $data,
    array $attachments,
    array $clientMeta,
    ?string $clientIp
): void {
    $config = brief_crm_api_config();

    if ($config['url'] === '' || $config['key'] === '') {
        throw new RuntimeException('CRM brief API is not configured.');
    }

    $payload = json_encode([
        'brief_type'   => $briefType,
        'form_path'    => $formPath,
        'data'         => $data,
        'attachments'  => $attachments === [] ? null : $attachments,
        'status'       => 'submitted',
        'client_name'  => $clientMeta['client_name'] ?? null,
        'client_email' => $clientMeta['client_email'] ?? null,
        'client_ip'    => $clientIp,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($payload === false) {
        throw new RuntimeException('Unable to encode brief submission payload.');
    }

    $url = $config['url'] . '/sales/' . $saleId . '/brief-submissions';

    $ch = curl_init($url);

    if ($ch === false) {
        throw new RuntimeException('Unable to initialize CRM API request.');
    }

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $config['key'],
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $config['timeout'],
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException('CRM API request failed: ' . ($curlError ?: 'unknown error'));
    }

    if ($status === 409) {
        throw new RuntimeException('This brief has already been submitted.');
    }

    if ($status < 200 || $status >= 300) {
        $message = 'CRM API returned HTTP ' . $status;

        $decoded = json_decode((string) $body, true);
        if (is_array($decoded) && ! empty($decoded['error'])) {
            $message .= ': ' . (string) $decoded['error'];
        } elseif (is_array($decoded) && ! empty($decoded['message'])) {
            $message .= ': ' . (string) $decoded['message'];
        }

        throw new RuntimeException($message);
    }
}
