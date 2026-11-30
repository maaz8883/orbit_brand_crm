<?php

require_once __DIR__ . '/brief-fields.php';
require_once __DIR__ . '/brief-crm-submit.php';

/** @return array{ok: bool, errors: list<string>} */
function brief_validate_submission(string $briefType, array $data): array
{
    $errors = [];

    foreach (brief_required_fields($briefType) as $field) {
        if (! isset($data[$field]) || trim((string) $data[$field]) === '') {
            $labels = brief_field_labels()[$briefType] ?? [];
            $errors[] = ($labels[$field] ?? $field) . ' is required.';
        }
    }

    if ($briefType === 'website' && ($data['site_type'] ?? '') === 'other' && trim((string) ($data['site_type_other'] ?? '')) === '') {
        $errors[] = 'Please elaborate the changes for Other / Revamp.';
    }

    if (isset($data['email']) && $data['email'] !== '' && ! filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (isset($data['person_email']) && $data['person_email'] !== '' && ! filter_var($data['person_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid contact person email.';
    }

    return ['ok' => $errors === [], 'errors' => $errors];
}

/** @return list<array{field: string, original_name: string, stored_path: string, public_url: string}> */
function brief_store_uploads(string $briefType, int $saleId, string $baseUrl): array
{
    $uploadRoot = dirname(__DIR__, 2) . '/upload/brief/' . $saleId . '/' . $briefType;

    if (! is_dir($uploadRoot) && ! mkdir($uploadRoot, 0755, true) && ! is_dir($uploadRoot)) {
        throw new RuntimeException('Unable to create upload directory.');
    }

    $stored = [];

    foreach (brief_file_fields($briefType) as $fieldName => $allowedExtensions) {
        if (! isset($_FILES[$fieldName])) {
            continue;
        }

        $fileBag = $_FILES[$fieldName];

        if (is_array($fileBag['name'])) {
            $count = count($fileBag['name']);
            for ($i = 0; $i < $count; $i++) {
                if (($fileBag['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $stored[] = brief_move_upload([
                    'name'     => $fileBag['name'][$i],
                    'tmp_name' => $fileBag['tmp_name'][$i],
                    'error'    => $fileBag['error'][$i],
                    'size'     => $fileBag['size'][$i],
                ], $fieldName, $uploadRoot, $baseUrl, $allowedExtensions);
            }
        } else {
            if (($fileBag['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $stored[] = brief_move_upload($fileBag, $fieldName, $uploadRoot, $baseUrl, $allowedExtensions);
        }
    }

    return array_values(array_filter($stored));
}

/** @param array<string, mixed> $file
 * @param list<string> $allowedExtensions
 * @return array{field: string, original_name: string, stored_path: string, public_url: string}|null
 */
function brief_move_upload(array $file, string $fieldName, string $uploadRoot, string $baseUrl, array $allowedExtensions): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('File upload failed.');
    }

    $originalName = (string) ($file['name'] ?? 'file');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if ($extension === '' || ! in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Invalid file type uploaded for ' . $fieldName . '.');
    }

    $safeName = $fieldName . '_' . round(microtime(true)) . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadRoot . '/' . $safeName;

    if (! move_uploaded_file((string) $file['tmp_name'], $destination)) {
        throw new RuntimeException('Unable to save uploaded file.');
    }

    $relativePath = 'upload/brief/' . basename(dirname($uploadRoot)) . '/' . basename($uploadRoot) . '/' . $safeName;

    return [
        'field'         => $fieldName,
        'original_name' => $originalName,
        'stored_path'   => $relativePath,
        'public_url'    => rtrim($baseUrl, '/') . '/' . $relativePath,
    ];
}

/** @return array{client_name: ?string, client_email: ?string} */
function brief_client_meta(string $briefType, array $data): array
{
    if ($briefType === 'website') {
        return [
            'client_name'  => $data['client_name'] ?? null,
            'client_email' => null,
        ];
    }

    return [
        'client_name'  => $data['name'] ?? null,
        'client_email' => $data['email'] ?? null,
    ];
}

function brief_handle_submission(string $briefType, string $formPath): void
{
    global $base_url, $domainname, $error, $error_prefex, $error_sufex;

    $saleId = brief_resolve_sale_id();

    if ($saleId === null) {
        http_response_code(400);
        echo 'A valid sale_id is required in the URL.';
        exit;
    }

    require_once __DIR__ . '/brief-crm-fetch.php';

    if (brief_existing_submission($saleId, $briefType) !== null) {
        global $base_url;

        $redirectPath = rtrim((string) ($formPath ?: '/' . $briefType . '-brief'), '/');
        header('Location: ' . rtrim($base_url, '/') . $redirectPath . '?sale_id=' . $saleId);
        exit;
    }

    $data = [];
    foreach (brief_text_fields($briefType) as $field) {
        $value = $_POST[$field] ?? '';
        $data[$field] = is_array($value)
            ? array_map(static fn ($v) => trim(strip_tags((string) $v)), $value)
            : trim(strip_tags((string) $value));
    }

    $validation = brief_validate_submission($briefType, $data);

    if (! $validation['ok']) {
        $error = array_merge($error ?? [], $validation['errors']);
        return;
    }

    try {
        $attachments = brief_store_uploads($briefType, $saleId, $base_url);
        $clientMeta = brief_client_meta($briefType, $data);
        $clientIp = $_SERVER['REMOTE_ADDR'] ?? null;

        brief_submit_to_crm(
            $saleId,
            $briefType,
            $formPath,
            $data,
            $attachments,
            $clientMeta,
            is_string($clientIp) ? $clientIp : null
        );

        header('Location: ' . rtrim($base_url, '/') . '/thankyou');
        exit;
    } catch (Throwable $e) {
        $error[] = 'Unable to save your brief. Please try again.';
    }
}
