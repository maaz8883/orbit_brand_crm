<?php

$briefBrand = brief_brand_config();

?>
<div class="brief-form-header" role="banner">
    <div class="brief-form-header__inner">
        <a href="<?= htmlspecialchars((string) ($base_url ?? '/'), ENT_QUOTES, 'UTF-8') ?>" class="brief-form-header__brand">
            <?php if ($briefBrand['logo'] !== ''): ?>
                <img src="<?= htmlspecialchars($briefBrand['logo'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($briefBrand['name'], ENT_QUOTES, 'UTF-8') ?>"
                    class="brief-form-header__logo">
            <?php else: ?>
                <span class="brief-form-header__name"><?= htmlspecialchars($briefBrand['name'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </a>
        <?php if ($briefBrand['phone'] !== ''): ?>
            <a href="<?= htmlspecialchars($briefBrand['phone_href'], ENT_QUOTES, 'UTF-8') ?>" class="brief-form-header__phone">
                <?= htmlspecialchars($briefBrand['phone'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endif; ?>
    </div>
</div>
