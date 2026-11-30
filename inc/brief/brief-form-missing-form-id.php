<?php

/** @var string $briefTitle */

require_once __DIR__ . '/brief-brand-config.php';

$briefBrand = brief_brand_config();
?>
<style>
:root {
    --brief-header-bg: <?= htmlspecialchars($briefBrand['header_bg'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-header-text: <?= htmlspecialchars($briefBrand['header_text'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-footer-bg: <?= htmlspecialchars($briefBrand['footer_bg'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-footer-text: <?= htmlspecialchars($briefBrand['footer_text'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-accent: <?= htmlspecialchars($briefBrand['accent'], ENT_QUOTES, 'UTF-8') ?>;
}
.brief-form-wrap { max-width: 920px; margin: 40px auto 60px; padding: 0 16px; }
.brief-form-wrap h1 { margin-bottom: 10px; }
</style>
<?php require __DIR__ . '/brief-form-header.php'; ?>
<div class="brief-form-wrap">
    <h1><?= htmlspecialchars($briefTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <div class="alert alert-warning">
        This brief form link is incomplete. A valid <strong>form_id</strong> is required in the URL.
        Please use the link provided by your account manager.
    </div>
</div>
<?php require __DIR__ . '/brief-form-footer.php'; ?>
