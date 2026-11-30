<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/sitemap/sitemap-helpers.php';

$sitemap_sections = sitemap_group_for_html();

require __DIR__ . '/inc/sitemap/sitemap-page-shell.php';
require __DIR__ . '/inc/sitemap/sitemap-html-render.php';
