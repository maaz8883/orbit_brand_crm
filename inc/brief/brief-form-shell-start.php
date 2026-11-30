<?php



/** @var string $briefType */

/** @var string $briefTitle */

/** @var string $briefFormPath */

/** @var int $saleId */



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

.brief-form-header {

    position: static;

    width: 100%;

    background: var(--brief-header-bg);

    color: var(--brief-header-text);

    padding: 14px 16px;

    margin-bottom: 0;

}

.brief-form-header__inner {

    max-width: 920px;

    margin: 0 auto;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    flex-wrap: wrap;

}

.brief-form-header__brand {

    display: flex;

    align-items: center;

    gap: 12px;

    color: inherit;

    text-decoration: none;

}

.brief-form-header__logo {

    height: 42px;

    width: auto;

    max-width: 180px;

    object-fit: contain;

}

.brief-form-header__name {

    font-weight: 700;

    font-size: 1.05rem;

}

.brief-form-header__phone {

    color: inherit;

    text-decoration: none;

    font-weight: 600;

    white-space: nowrap;

}

.brief-form-header__phone:hover {

    opacity: 0.9;

    color: inherit;

}

.brief-form-footer {

    background: var(--brief-footer-bg);

    color: var(--brief-footer-text);

    padding: 24px 16px;

    margin-top: 0;

}

.brief-form-footer__inner {

    max-width: 920px;

    margin: 0 auto;

    text-align: center;

}

.brief-form-footer__brand {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    margin-bottom: 10px;

    font-weight: 600;

}

.brief-form-footer__logo {

    height: 36px;

    width: auto;

    max-width: 120px;

    object-fit: contain;

}

.brief-form-footer__contact {

    display: flex;

    flex-wrap: wrap;

    justify-content: center;

    gap: 8px 20px;

    margin-bottom: 10px;

}

.brief-form-footer__contact a {

    color: inherit;

    text-decoration: none;

}

.brief-form-footer__contact a:hover {

    text-decoration: underline;

}

.brief-form-footer__copy {

    font-size: 0.875rem;

    opacity: 0.85;

}

.brief-form-wrap { max-width: 920px; margin: 0 auto 0; padding: 32px 16px 40px; }

.brief-form-wrap h1 { margin-bottom: 10px; }

.brief-form-wrap .brief-form-intro,
.brief-form-wrap .section-help {
    font-size: 1rem;
    line-height: 1.5;
}

.brief-form-wrap .section-title { margin-top: 28px; margin-bottom: 12px; font-size: 1.15rem; font-weight: 700; }

.brief-form-wrap label:not(.form-check-label) { font-weight: 600; margin-bottom: 6px; display: block; }

.brief-form-wrap .brief-form-submit-btn {

    background: var(--brief-accent) !important;

    border-color: var(--brief-accent) !important;

}

.brief-form-wrap .brief-form-submit-btn:hover {

    filter: brightness(0.92);

}

/* Override site theme: .form-control uses brand green (--clr-2) globally */

.brief-form-wrap .form-control,

.brief-form-wrap input:not([type="radio"]):not([type="checkbox"]),

.brief-form-wrap textarea,

.brief-form-wrap select {

    margin-bottom: 14px;

    background: #fff !important;

    color: #212529 !important;

    border: 1px solid #ced4da !important;

    border-radius: 0.375rem !important;

    padding: 0.5rem 0.75rem !important;

    box-shadow: none;

}

.brief-form-wrap .form-control:focus,

.brief-form-wrap input:not([type="radio"]):not([type="checkbox"]):focus,

.brief-form-wrap textarea:focus,

.brief-form-wrap select:focus {

    background: #fff !important;

    color: #212529 !important;

    border-color: #86b7fe !important;

    outline: 0;

    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;

}

.brief-form-wrap .form-control::placeholder,

.brief-form-wrap input::placeholder,

.brief-form-wrap textarea::placeholder {

    color: #6c757d !important;

    opacity: 1;

}

.brief-form-wrap .form-check {
    padding-left: 1.75em;
    margin-bottom: 0.5rem;
    min-height: 1.5rem;
}

.brief-form-wrap .form-check-input[type="checkbox"],
.brief-form-wrap .form-check-input[type="radio"] {
    width: 1.15em;
    height: 1.15em;
    margin-top: 0.15em;
    background-color: #fff !important;
    border: 1px solid #ced4da !important;
    padding: 0 !important;
    box-shadow: none !important;
    margin-bottom: 0;
    cursor: pointer;
    flex-shrink: 0;
}

.brief-form-wrap .form-check-input[type="checkbox"]:checked,
.brief-form-wrap .form-check-input[type="radio"]:checked {
    background-color: var(--brief-accent, #0d6efd) !important;
    border-color: var(--brief-accent, #0d6efd) !important;
}

.brief-form-wrap .form-check-input:focus {
    border-color: #86b7fe !important;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}

.brief-form-wrap .form-check-label {
    font-weight: 400;
    display: inline;
    margin-bottom: 0;
    cursor: pointer;
}

.brief-form-wrap input[type="radio"]:not(.form-check-input) {
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
    box-shadow: none !important;
    margin-bottom: 0;
}

.brief-form-wrap .d-none { display: none !important; }

</style>



<?php require __DIR__ . '/brief-form-header.php'; ?>



<div class="brief-form-wrap">

    <h1><?= htmlspecialchars($briefTitle, ENT_QUOTES, 'UTF-8') ?></h1>

    <div id="brief-form-error" class="alert alert-danger d-none" role="alert"></div>

    <form id="brief-form" class="brief-form" novalidate>

        <input type="hidden" name="sale_id" value="<?= (int) $saleId ?>">

