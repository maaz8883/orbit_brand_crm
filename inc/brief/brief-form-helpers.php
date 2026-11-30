<?php

function brief_field_value(string $field): string
{
    return htmlspecialchars((string) old_brief_value($field), ENT_QUOTES, 'UTF-8');
}

function old_brief_value(string $field): mixed
{
    return $_POST[$field] ?? '';
}

function brief_render_errors(): void
{
    global $error;

    if (empty($error)) {
        return;
    }

    echo '<div class="alert alert-danger"><ul class="mb-0">';
    foreach ((array) $error as $message) {
        echo '<li>' . htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ul></div>';
}

function brief_format_display_value(string $field, mixed $value, string $briefType): string
{
    require_once __DIR__ . '/brief-submission-display.php';

    if (brief_checkbox_is_checked($value)) {
        return '';
    }

    return brief_format_submission_field_value($field, $value, '', $briefType);
}

function brief_format_submitted_at(?string $submittedAt): string
{
    if ($submittedAt === null || $submittedAt === '') {
        return '';
    }

    $timestamp = strtotime($submittedAt);

    return $timestamp !== false ? date('d M Y, h:i A', $timestamp) : $submittedAt;
}

/** @param array<string, string> $labels */
/** @param array<string, mixed>|null $schema */
function brief_show_submitted_if_exists(
    int $saleId,
    string $briefType,
    string $briefTitle,
    array $labels,
    ?array $schema = null,
    int $brandBriefFormId = 0
): bool {
    require_once __DIR__ . '/brief-crm-fetch.php';

    $briefSubmission = brief_existing_submission(
        $saleId,
        $brandBriefFormId > 0 ? $brandBriefFormId : null,
        $briefType !== '' ? $briefType : null
    );

    if ($briefSubmission === null) {
        return false;
    }

    if (! empty($briefSubmission['schema_title'])) {
        $briefTitle = (string) $briefSubmission['schema_title'];
    } elseif (! empty($briefSubmission['meta']['schema_title'])) {
        $briefTitle = (string) $briefSubmission['meta']['schema_title'];
    }

    if (! empty($briefSubmission['field_labels']) && is_array($briefSubmission['field_labels'])) {
        $labels = $briefSubmission['field_labels'];
    } elseif (! empty($briefSubmission['meta']['field_labels']) && is_array($briefSubmission['meta']['field_labels'])) {
        $labels = $briefSubmission['meta']['field_labels'];
    }

    if ($schema !== null) {
        $briefFormSchema = $schema;
    }

    require __DIR__ . '/brief-form-submitted.php';

    return true;
}
