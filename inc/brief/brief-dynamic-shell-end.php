            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary brief-form-submit-btn px-4">Submit Brief</button>
            </div>
        </form>
</div>

<?php
require_once __DIR__ . '/brief-crm-fetch.php';
$briefCrmConfig = brief_crm_api_config();
$briefJsBase = rtrim((string) ($base_url ?? '/'), '/');
?>
<script>
window.BRIEF_FORM_CONFIG = {
    saleId: <?= (int) $saleId ?>,
    briefType: <?= json_encode($briefType, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    formPath: <?= json_encode($briefFormPath, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    brandBriefFormId: <?= (int) ($brandBriefFormId ?? 0) ?>,
    schema: <?= json_encode($briefFormSchema ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    apiUrl: <?= json_encode($briefCrmConfig['url'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    apiKey: <?= json_encode($briefCrmConfig['key'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    thankyouUrl: <?= json_encode($briefJsBase . '/thankyou', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    dynamic: true
};
</script>
<script src="<?= htmlspecialchars($briefJsBase . '/inc/brief/brief-dynamic-renderer.js', ENT_QUOTES, 'UTF-8') ?>"></script>

<?php require __DIR__ . '/brief-form-footer.php'; ?>
