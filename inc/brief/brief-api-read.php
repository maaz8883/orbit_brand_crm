<?php

require_once __DIR__ . '/db.php';

/** @return array<string, mixed>|null */
function brief_api_normalize_row(array $row): array
{
    $data = $row['data'] ?? null;
    if (is_string($data)) {
        $decoded = json_decode($data, true);
        $data = is_array($decoded) ? $decoded : [];
    } elseif (! is_array($data)) {
        $data = [];
    }

    $attachments = $row['attachments'] ?? null;
    if (is_string($attachments)) {
        $decoded = json_decode($attachments, true);
        $attachments = is_array($decoded) ? $decoded : [];
    } elseif (! is_array($attachments)) {
        $attachments = [];
    }

    return [
        'id'            => (int) ($row['id'] ?? 0),
        'sale_id'       => (int) ($row['sale_id'] ?? 0),
        'brief_type'    => (string) ($row['brief_type'] ?? ''),
        'form_path'     => (string) ($row['form_path'] ?? ''),
        'status'        => (string) ($row['status'] ?? 'submitted'),
        'submitted_at'  => $row['submitted_at'] ?? null,
        'client_name'   => $row['client_name'] ?? null,
        'client_email'  => $row['client_email'] ?? null,
        'client_ip'     => $row['client_ip'] ?? null,
        'data'          => $data,
        'attachments'   => $attachments,
    ];
}

/** @return list<array<string, mixed>> */
function brief_submissions_for_sale(int $saleId): array
{
    $pdo = orbit_db();
    $stmt = $pdo->prepare(
        'SELECT id, sale_id, brief_type, form_path, data, attachments, status, submitted_at, client_name, client_email, client_ip
         FROM brief_submissions
         WHERE sale_id = :sale_id
         ORDER BY brief_type ASC'
    );
    $stmt->execute([':sale_id' => $saleId]);

    $rows = $stmt->fetchAll();

    return array_map('brief_api_normalize_row', $rows ?: []);
}

/** @return array<string, mixed>|null */
function brief_submission_for_sale(int $saleId, string $briefType): ?array
{
    $pdo = orbit_db();
    $stmt = $pdo->prepare(
        'SELECT id, sale_id, brief_type, form_path, data, attachments, status, submitted_at, client_name, client_email, client_ip
         FROM brief_submissions
         WHERE sale_id = :sale_id AND brief_type = :brief_type
         LIMIT 1'
    );
    $stmt->execute([
        ':sale_id'    => $saleId,
        ':brief_type' => $briefType,
    ]);

    $row = $stmt->fetch();

    return is_array($row) ? brief_api_normalize_row($row) : null;
}
