<?php

function brief_checkbox_is_checked(mixed $value): bool
{
    if (is_bool($value)) {
        return $value;
    }

    if (is_numeric($value)) {
        return (int) $value === 1;
    }

    $normalized = strtolower(trim((string) $value));

    return in_array($normalized, ['1', 'true', 'on', 'yes'], true);
}

function brief_format_submission_field_value(string $fieldId, mixed $value, string $fieldType = '', string $briefType = ''): string
{
    if ($fieldType === 'checkbox') {
        return '';
    }

    if ($fieldId === 'site_type') {
        return match ((string) $value) {
            'new'     => 'New',
            'revamp'  => 'Revamp',
            'other'   => 'Other',
            default   => trim((string) $value),
        };
    }

    if (is_array($value)) {
        return implode(', ', array_map(static fn ($item) => (string) $item, $value));
    }

    return trim((string) $value);
}

/**
 * @param array<string, mixed>|null $schema
 * @param array<string, mixed> $data
 * @param array<string, string> $labels
 * @return list<array{type: string, question?: string, answers?: list<string>, label?: string, value?: string}>
 */
function brief_submission_display_blocks(?array $schema, array $data, array $labels, string $briefType = ''): array
{
    if (! is_array($schema) || ($schema['sections'] ?? []) === []) {
        return brief_submission_flat_display_blocks($data, $labels, $briefType);
    }

    $blocks = [];

    foreach ($schema['sections'] as $section) {
        if (! is_array($section)) {
            continue;
        }

        $fields = is_array($section['fields'] ?? null) ? $section['fields'] : [];
        $checkedAnswers = [];

        foreach ($fields as $field) {
            if (! is_array($field) || ($field['type'] ?? '') !== 'checkbox') {
                continue;
            }

            $id = (string) ($field['id'] ?? '');

            if ($id === '' || ! array_key_exists($id, $data) || ! brief_checkbox_is_checked($data[$id])) {
                continue;
            }

            $checkedAnswers[] = $labels[$id] ?? (string) ($field['label'] ?? $id);
        }

        if ($checkedAnswers !== []) {
            $blocks[] = [
                'type'     => 'checkbox_group',
                'question' => (string) ($section['title'] ?? ''),
                'answers'  => $checkedAnswers,
            ];
        }

        foreach ($fields as $field) {
            if (! is_array($field)) {
                continue;
            }

            $type = (string) ($field['type'] ?? '');

            if ($type === 'section' || $type === 'checkbox') {
                continue;
            }

            $id = (string) ($field['id'] ?? '');

            if ($id === '' || ! array_key_exists($id, $data)) {
                continue;
            }

            $value = brief_format_submission_field_value($id, $data[$id], $type, $briefType);

            if ($value === '') {
                continue;
            }

            $blocks[] = [
                'type'  => 'field',
                'label' => $labels[$id] ?? (string) ($field['label'] ?? $id),
                'value' => $value,
            ];
        }
    }

    brief_submission_append_unknown_fields($blocks, $schema, $data, $labels, $briefType);

    return $blocks;
}

/**
 * @param list<array{type: string, question?: string, answers?: list<string>, label?: string, value?: string}> $blocks
 * @param array<string, mixed> $schema
 * @param array<string, mixed> $data
 * @param array<string, string> $labels
 */
function brief_submission_append_unknown_fields(array &$blocks, array $schema, array $data, array $labels, string $briefType = ''): void
{
    $knownIds = [];

    foreach ($schema['sections'] ?? [] as $section) {
        foreach ($section['fields'] ?? [] as $field) {
            if (! is_array($field)) {
                continue;
            }

            $id = (string) ($field['id'] ?? '');

            if ($id !== '') {
                $knownIds[$id] = true;
            }
        }
    }

    foreach ($data as $id => $value) {
        $fieldId = (string) $id;

        if (isset($knownIds[$fieldId])) {
            continue;
        }

        if (brief_checkbox_is_checked($value)) {
            $blocks[] = [
                'type'     => 'checkbox_group',
                'question' => $labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId)),
                'answers'  => [$labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId))],
            ];

            continue;
        }

        $formatted = brief_format_submission_field_value($fieldId, $value, '', $briefType);

        if ($formatted === '') {
            continue;
        }

        $blocks[] = [
            'type'  => 'field',
            'label' => $labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId)),
            'value' => $formatted,
        ];
    }
}

/**
 * @param array<string, mixed> $data
 * @param array<string, string> $labels
 * @return list<array{type: string, question?: string, answers?: list<string>, label?: string, value?: string}>
 */
function brief_submission_flat_display_blocks(array $data, array $labels, string $briefType = ''): array
{
    $blocks = [];

    foreach ($data as $id => $value) {
        $fieldId = (string) $id;

        if (brief_checkbox_is_checked($value)) {
            $blocks[] = [
                'type'     => 'checkbox_group',
                'question' => $labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId)),
                'answers'  => [$labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId))],
            ];

            continue;
        }

        $formatted = brief_format_submission_field_value($fieldId, $value, '', $briefType);

        if ($formatted === '') {
            continue;
        }

        $blocks[] = [
            'type'  => 'field',
            'label' => $labels[$fieldId] ?? ucfirst(str_replace('_', ' ', $fieldId)),
            'value' => $formatted,
        ];
    }

    return $blocks;
}
