<?php

$briefBrand = brief_brand_config();
$year = date('Y');

?>
<div class="brief-form-footer" role="contentinfo">
    <div class="brief-form-footer__inner">
        <?php if ($briefBrand['logo'] !== ''): ?>
        <div class="brief-form-footer__brand">
            <img src="<?= htmlspecialchars($briefBrand['logo'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($briefBrand['name'], ENT_QUOTES, 'UTF-8') ?>"
                class="brief-form-footer__logo">
        </div>
        <?php endif; ?>
        <div class="brief-form-footer__contact">
            <?php if ($briefBrand['phone'] !== ''): ?>
                <a href="<?= htmlspecialchars($briefBrand['phone_href'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($briefBrand['phone'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endif; ?>
            <?php if ($briefBrand['email'] !== ''): ?>
                <a href="mailto:<?= htmlspecialchars($briefBrand['email'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($briefBrand['email'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endif; ?>
        </div>
        <p class="brief-form-footer__copy mb-0">&copy; <?= (int) $year ?></p>
    </div>
</div>
