<?php
declare(strict_types=1);

require_once __DIR__ . '/sitemap-brand-config.php';

/**
 * Route /sitemap to HTML page instead of XML generator sitemap.php
 */
function sitemap_resolve_page(string $page): string
{
	return $page === 'sitemap.php' ? 'sitemap-page.php' : $page;
}

/**
 * SEO meta for sitemap HTML page (use in head.php).
 *
 * @return array{class:string,title:string,description:string,robots:string,script:string}|null
 */
function sitemap_seo_meta(): ?array
{
	$config = sitemap_brand_config();
	$seo = is_array($config['seo'] ?? null) ? $config['seo'] : [];

	return [
		'class'       => 'sitemap-page',
		'title'       => sitemap_brand_text((string) ($seo['title'] ?? 'Sitemap | {brand}')),
		'description' => sitemap_brand_text((string) ($seo['description'] ?? 'Browse all pages on {brand}.')),
		'robots'      => (string) ($seo['robots'] ?? 'INDEX, FOLLOW'),
		'script'      => '',
	];
}

/**
 * Returns true when current page slug is the HTML sitemap.
 */
function sitemap_is_html_page(?string $pageSlug): bool
{
	return $pageSlug === 'sitemap-page' || $pageSlug === 'sitemap';
}
