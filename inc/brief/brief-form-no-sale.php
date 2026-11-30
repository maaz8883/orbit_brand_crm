<?php

/** @var string $briefTitle */

?>
<style>
.brief-form-wrap { max-width: 920px; margin: 40px auto 60px; padding: 0 16px; }
.brief-form-wrap h1 { margin-bottom: 10px; }
</style>

<div class="brief-form-wrap">
    <h1><?= htmlspecialchars($briefTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <div class="alert alert-warning">This brief form requires a valid <strong>sale_id</strong> in the URL.</div>
</div>
