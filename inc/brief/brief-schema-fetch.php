<?php

require_once __DIR__ . '/brief-api-env.php';

/** @return array{url: string, key: string, timeout: int} */
function brief_crm_api_config(): array
{
    $url = rtrim(brief_env('CRM_BRIEF_API_URL'), '/');
    $key = trim(brief_env('CRM_BRIEF_API_KEY') ?: brief_env('CRM_API_KEY'));
    $timeout = (int) (brief_env('CRM_BRIEF_API_TIMEOUT', '15') ?: '15');

    return [
        'url'     => $url,
        'key'     => $key,
        'timeout' => max(5, $timeout),
    ];
}

/** @return array<string, mixed>|null */
function brief_crm_api_get(string $path, array $query = []): ?array
{
    $config = brief_crm_api_config();

    if ($config['url'] === '' || $config['key'] === '') {
        return null;
    }

    $url = $config['url'] . $path;

    if ($query !== []) {
        $url .= '?' . http_build_query($query);
    }

    $ch = curl_init($url);

    if ($ch === false) {
        return null;
    }

    curl_setopt_array($ch, [
        CURLOPT_HTTPGET        => true,
        CURLOPT_HTTPHEADER     => [
            'Accept: application/json',
            'Authorization: Bearer ' . $config['key'],
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $config['timeout'],
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false || $status < 200 || $status >= 300) {
        return null;
    }

    $decoded = json_decode((string) $body, true);

    return is_array($decoded) ? $decoded : null;
}

/** @return array<string, mixed>|null */
function brief_fetch_form_schema_from_crm(string $website, string $formPath, ?int $formId = null): ?array
{
    $query = [
        'website' => rtrim(trim($website), '/'),
        'path'    => '/' . ltrim(trim($formPath), '/'),
    ];

    if ($formId !== null && $formId > 0) {
        $query['form_id'] = $formId;
    }

    $response = brief_crm_api_get('/brand-brief-forms/resolve', $query);

    if (! is_array($response['form'] ?? null)) {
        return null;
    }

    return $response['form'];
}

/** @return array<string, mixed>|null */
function brief_fetch_submission_from_crm(int $saleId, ?int $brandBriefFormId = null, ?string $briefType = null): ?array
{
    $query = [];

    if ($brandBriefFormId !== null && $brandBriefFormId > 0) {
        $query['brand_brief_form_id'] = $brandBriefFormId;

        $response = brief_crm_api_get('/sales/' . $saleId . '/brief-submission', $query);

        if (is_array($response['submission'] ?? null)) {
            return $response['submission'];
        }

        return null;
    }

    if ($briefType !== null && $briefType !== '') {
        $query['brief_type'] = $briefType;
    }

    if ($query !== []) {
        $response = brief_crm_api_get('/sales/' . $saleId . '/brief-submission', $query);

        if (is_array($response['submission'] ?? null)) {
            return $response['submission'];
        }
    }

    if ($briefType !== null && $briefType !== '') {
        $response = brief_crm_api_get('/sales/' . $saleId . '/brief-submissions/' . rawurlencode($briefType));

        if (is_array($response['submission'] ?? null)) {
            return $response['submission'];
        }
    }

    return null;
}

/** @return array<string, mixed>|null */
function brief_existing_submission(int $saleId, ?int $brandBriefFormId = null, ?string $briefType = null): ?array
{
    $submission = brief_fetch_submission_from_crm($saleId, $brandBriefFormId, $briefType);

    if (! is_array($submission) || ($submission['status'] ?? '') !== 'submitted') {
        return null;
    }

    return $submission;
}

/** @return list<string> */
function brief_schema_field_ids(?array $schema): array
{
    if (! is_array($schema)) {
        return [];
    }

    $ids = [];

    foreach ($schema['sections'] ?? [] as $section) {
        foreach ($section['fields'] ?? [] as $field) {
            if (! is_array($field) || ($field['type'] ?? '') === 'section') {
                continue;
            }

            $id = (string) ($field['id'] ?? '');

            if ($id !== '') {
                $ids[] = $id;
            }
        }
    }

    return $ids;
}

/** @return array<string, string> */
function brief_schema_field_labels(?array $schema): array
{
    if (! is_array($schema)) {
        return [];
    }

    $labels = [];

    foreach ($schema['sections'] ?? [] as $section) {
        foreach ($section['fields'] ?? [] as $field) {
            if (! is_array($field) || ($field['type'] ?? '') === 'section') {
                continue;
            }

            $id = (string) ($field['id'] ?? '');

            if ($id !== '') {
                $labels[$id] = (string) ($field['label'] ?? $id);
            }
        }
    }

    return $labels;
}
