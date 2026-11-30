<?php

/** @var string $briefType */
/** @var string $briefTitle */
/** @var int $saleId */
/** @var array<string, string> $labels */
/** @var array<string, mixed> $briefSubmission */

require_once __DIR__ . '/brief-brand-config.php';
require_once __DIR__ . '/brief-schema-fetch.php';
require_once __DIR__ . '/brief-fields.php';
require_once __DIR__ . '/brief-submission-display.php';

$briefBrand = brief_brand_config();

$data = is_array($briefSubmission['data'] ?? null) ? $briefSubmission['data'] : [];
$attachments = is_array($briefSubmission['attachments'] ?? null) ? $briefSubmission['attachments'] : [];
$submittedAt = brief_format_submitted_at(isset($briefSubmission['submitted_at']) ? (string) $briefSubmission['submitted_at'] : null);

$snapshotLabels = [];

if (! empty($briefSubmission['field_labels']) && is_array($briefSubmission['field_labels'])) {
    $snapshotLabels = $briefSubmission['field_labels'];
} elseif (! empty($briefSubmission['meta']['field_labels']) && is_array($briefSubmission['meta']['field_labels'])) {
    $snapshotLabels = $briefSubmission['meta']['field_labels'];
}

if ($snapshotLabels !== []) {
    $labels = $snapshotLabels;
}

$schema = (! empty($briefFormSchema) && is_array($briefFormSchema)) ? $briefFormSchema : null;
$displayBlocks = brief_submission_display_blocks($schema, $data, $labels, $briefType);

?>
<style>
:root {
    --brief-header-bg: <?= htmlspecialchars($briefBrand['header_bg'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-header-text: <?= htmlspecialchars($briefBrand['header_text'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-footer-bg: <?= htmlspecialchars($briefBrand['footer_bg'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-footer-text: <?= htmlspecialchars($briefBrand['footer_text'], ENT_QUOTES, 'UTF-8') ?>;
    --brief-accent: <?= htmlspecialchars($briefBrand['accent'], ENT_QUOTES, 'UTF-8') ?>;
}
.brief-form-header { position: static; width: 100%; background: var(--brief-header-bg); color: var(--brief-header-text); padding: 14px 16px; margin-bottom: 0; }
.brief-form-header__inner { max-width: 920px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
.brief-form-header__brand { display: flex; align-items: center; gap: 12px; color: inherit; text-decoration: none; }
.brief-form-header__logo { height: 42px; width: auto; max-width: 180px; object-fit: contain; }
.brief-form-header__name { font-weight: 700; font-size: 1.05rem; }
.brief-form-header__phone { color: inherit; text-decoration: none; font-weight: 600; white-space: nowrap; }
.brief-form-header__phone:hover { opacity: 0.9; color: inherit; }
.brief-form-footer { background: var(--brief-footer-bg); color: var(--brief-footer-text); padding: 24px 16px; margin-top: 0; }
.brief-form-footer__inner { max-width: 920px; margin: 0 auto; text-align: center; }
.brief-form-footer__brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px; font-weight: 600; }
.brief-form-footer__logo { height: 36px; width: auto; max-width: 120px; object-fit: contain; }
.brief-form-footer__contact { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px 20px; margin-bottom: 10px; }
.brief-form-footer__contact a { color: inherit; text-decoration: none; }
.brief-form-footer__contact a:hover { text-decoration: underline; }
.brief-form-footer__copy { font-size: 0.875rem; opacity: 0.85; }
.brief-form-wrap { max-width: 920px; margin: 0 auto 0; padding: 32px 16px 40px; }
.brief-form-wrap h1 { margin-bottom: 10px; }
.brief-submitted-badge { display: inline-block; background: #198754; color: #fff; font-size: 0.875rem; font-weight: 600; padding: 0.35rem 0.75rem; border-radius: 999px; margin-bottom: 1rem; }
.brief-submitted-meta { color: #6c757d; margin-bottom: 1.5rem; }
.brief-submitted-list { margin: 0; }
.brief-submitted-list dt { font-weight: 600; margin-top: 1rem; }
.brief-submitted-list dd { margin: 0.25rem 0 0; white-space: pre-wrap; word-break: break-word; }
.brief-submitted-list .brief-checkbox-group { margin-top: 1rem; }
.brief-submitted-list .brief-checkbox-group__question { font-weight: 600; margin: 0 0 0.35rem; }
.brief-submitted-list .brief-checkbox-group__answers { margin: 0; padding-left: 1.25rem; }
.brief-submitted-list .brief-checkbox-group__answers li { margin: 0.15rem 0; }
.brief-submitted-attachments { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #dee2e6; }
.brief-submitted-attachments ul { margin: 0.5rem 0 0; padding-left: 1.25rem; }
</style>

<?php require __DIR__ . '/brief-form-header.php'; ?>

<div class="brief-form-wrap">
    <h1><?= htmlspecialchars($briefTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <span class="brief-submitted-badge">Already Submitted</span>
    <?php if ($submittedAt !== ''): ?>
        <p class="brief-submitted-meta">Submitted on <?= htmlspecialchars($submittedAt, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <dl class="brief-submitted-list">
        <?php foreach ($displayBlocks as $block): ?>
            <?php if (($block['type'] ?? '') === 'checkbox_group'): ?>
                <div class="brief-checkbox-group">
                    <dt class="brief-checkbox-group__question"><?= htmlspecialchars((string) ($block['question'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dt>
                    <dd class="brief-checkbox-group__answers">
                        <ul>
                            <?php foreach ($block['answers'] ?? [] as $answer): ?>
                                <li><?= htmlspecialchars((string) $answer, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </dd>
                </div>
            <?php elseif (($block['type'] ?? '') === 'field'): ?>
                <dt><?= htmlspecialchars((string) ($block['label'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dt>
                <dd><?= nl2br(htmlspecialchars((string) ($block['value'] ?? ''), ENT_QUOTES, 'UTF-8')) ?></dd>
            <?php endif; ?>
        <?php endforeach; ?>
    </dl>

    <?php if ($attachments !== []): ?>
        <div class="brief-submitted-attachments">
            <strong>Attachments</strong>
            <ul>
                <?php foreach ($attachments as $attachment): ?>
                    <?php if (! is_array($attachment)) { continue; } ?>
                    <li>
                        <?php if (! empty($attachment['public_url'])): ?>
                            <a href="<?= htmlspecialchars((string) $attachment['public_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
                                <?= htmlspecialchars((string) ($attachment['original_name'] ?? 'Download file'), ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php else: ?>
                            <?= htmlspecialchars((string) ($attachment['original_name'] ?? 'File'), ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/brief-form-footer.php'; ?>
