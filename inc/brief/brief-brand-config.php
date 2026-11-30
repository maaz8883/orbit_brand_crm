<?php

require_once __DIR__ . '/brief-api-env.php';

/** @return array{name: string, logo: string, phone: string, phone_href: string, email: string, header_bg: string, header_text: string, footer_bg: string, footer_text: string, accent: string} */
function brief_brand_config(): array
{
    static $config = null;

    if (is_array($config)) {
        return $config;
    }

    global $no;

    $name  = brief_env('BRAND_NAME', 'Orbit Book Publishers');
    $logo  = brief_env('BRAND_LOGO', 'assets/img/logo.webp');
    $phone = trim((string) ($no ?? '')) ?: '+1 (754) 225-2490';
    $email = brief_env('BRAND_EMAIL', 'info@orbitbookpublishers.com');

    $config = [
        'name'        => $name,
        'logo'        => brief_brand_logo_url($logo),
        'phone'       => $phone,
        'phone_href'  => brief_brand_phone_href($phone),
        'email'       => $email,
        'header_bg'   => brief_brand_color(brief_env('BRIEF_HEADER_BG', '#0d8a6a'), '#0d8a6a'),
        'header_text' => brief_brand_color(brief_env('BRIEF_HEADER_TEXT', '#ffffff'), '#ffffff'),
        'footer_bg'   => brief_brand_color(brief_env('BRIEF_FOOTER_BG', '#f3f4f6'), '#f3f4f6'),
        'footer_text' => brief_brand_color(brief_env('BRIEF_FOOTER_TEXT', '#212529'), '#212529'),
        'accent'      => brief_brand_color(brief_env('BRIEF_ACCENT_COLOR', '#0d8a6a'), '#0d8a6a'),
    ];

    return $config;
}

function brief_brand_logo_url(string $logo): string
{
    if ($logo === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $logo)) {
        return $logo;
    }

    global $base_url;

    return rtrim((string) ($base_url ?? '/'), '/') . '/' . ltrim($logo, '/');
}

function brief_brand_phone_href(string $phone): string
{
    $digits = preg_replace('/[^\d+]/', '', $phone) ?: '';

    return $digits !== '' ? 'tel:' . $digits : '#';
}

function brief_brand_color(?string $value, string $fallback): string
{
    $value = trim((string) $value);

    if ($value !== '' && preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value)) {
        return $value;
    }

    return $fallback;
}
