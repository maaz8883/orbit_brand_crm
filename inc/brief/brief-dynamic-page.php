<?php

/**
 * Dynamic brief form loader — requires $briefFormPath (e.g. /website-brief).
 * Optional: $briefWebsite override for CRM brand resolve.
 */

require_once __DIR__ . '/brief-fields.php';
require_once __DIR__ . '/brief-form-helpers.php';
require_once __DIR__ . '/brief-schema-fetch.php';

global $url;

if (empty($briefFormPath)) {
    $briefFormPath = '/' . ltrim((string) ($page ?? ''), '/');
    $briefFormPath = preg_replace('/\.php$/', '', $briefFormPath);
    if ($briefFormPath !== '' && $briefFormPath[0] !== '/') {
        $briefFormPath = '/' . $briefFormPath;
    }
}

$briefWebsite = $briefWebsite ?? brief_env('BRIEF_BRAND_WEBSITE', (string) ($url ?? ''));
$brandBriefFormId = brief_resolve_form_id();

if ($brandBriefFormId === null) {
    $briefTitle = 'Brief Form';
    require __DIR__ . '/brief-form-missing-form-id.php';
    return;
}

$formMeta = brief_fetch_form_schema_from_crm((string) $briefWebsite, (string) $briefFormPath, $brandBriefFormId);

if ($formMeta === null || ! is_array($formMeta['schema'] ?? null)) {
    require_once __DIR__ . '/brief-brand-config.php';
    $briefBrand = brief_brand_config();
    ?>
    <style>
    .brief-form-wrap { max-width: 920px; margin: 40px auto 60px; padding: 0 16px; }
    </style>
    <?php require __DIR__ . '/brief-form-header.php'; ?>
    <div class="brief-form-wrap">
        <h1>Brief Form Unavailable</h1>
        <div class="alert alert-warning">
            This brief form is not configured yet. Please contact your account manager or configure the form in CRM.
        </div>
        <p class="text-muted small mb-0">Path: <code><?= htmlspecialchars((string) $briefFormPath, ENT_QUOTES, 'UTF-8') ?></code></p>
    </div>
    <?php require __DIR__ . '/brief-form-footer.php'; ?>
    <?php
    return;
}

$briefFormSchema = $formMeta['schema'];
$briefType = (string) ($formMeta['slug'] ?? 'brief');
$briefTitle = (string) ($formMeta['schema']['title'] ?? $formMeta['name'] ?? 'Brief Form');
$brandBriefFormId = (int) ($formMeta['id'] ?? $brandBriefFormId);
$labels = brief_schema_field_labels($briefFormSchema);

$saleId = brief_resolve_sale_id();

if ($saleId === null) {
    require __DIR__ . '/brief-form-no-sale.php';
    return;
}

if (brief_show_submitted_if_exists($saleId, $briefType, $briefTitle, $labels, $briefFormSchema, $brandBriefFormId)) {
    return;
}

require __DIR__ . '/brief-form-shell-start.php';
?>
<div id="brief-dynamic-fields"></div>
<?php require __DIR__ . '/brief-dynamic-shell-end.php'; ?>
