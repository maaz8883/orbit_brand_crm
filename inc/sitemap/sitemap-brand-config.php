<?php
declare(strict_types=1);

require_once __DIR__ . '/../brief/brief-api-env.php';

/**
 * Sitemap settings from .env + sensible defaults (no configs/ folder).
 *
 * @return array<string, mixed>
 */
function sitemap_brand_config(): array
{
	static $config = null;

	if (is_array($config)) {
		return $config;
	}

	$sectionColor = brief_env('SITEMAP_SECTION_COLOR', 'rgb(81 223 207)');

	$config = [
		'slug' => brief_env('SITEMAP_BRAND_SLUG', brief_env('ORBIT_BRAND_SLUG', 'orbitbookpublishers')),
		'public_folder' => brief_env('SITEMAP_PUBLIC_FOLDER', 'orbit-new'),

		'sections' => [
			'company'   => brief_env('SITEMAP_SECTION_COMPANY', 'Our Company'),
			'services'  => brief_env('SITEMAP_SECTION_SERVICES', 'Book Services'),
			'locations' => brief_env('SITEMAP_SECTION_LOCATIONS', 'Locations'),
			'blog'      => brief_env('SITEMAP_SECTION_BLOG', 'Blog'),
		],

		'company_paths' => ['', 'blogs', 'location', 'privacy-policy', 'terms-conditions', 'sitemap'],

		'auto_discover_static' => brief_env('SITEMAP_AUTO_DISCOVER', '1') !== '0',

		'service_prefixes' => ['book-', 'audio-book-services', 'author-website-services'],

		'service_path_patterns' => [],

		'banner' => [
			'image'    => brief_env('SITEMAP_BANNER_IMAGE', 'assets/img/new-banner-2.webp'),
			'heading'  => brief_env('SITEMAP_BANNER_HEADING', 'Sitemap'),
			'subtitle' => brief_env('SITEMAP_BANNER_SUBTITLE', 'Browse every page on {brand} — services, locations, blog posts, and more.'),
		],

		'style' => [
			'section_bg' => $sectionColor,
			'link_hover' => brief_env('SITEMAP_LINK_HOVER', $sectionColor),
		],

		'seo' => [
			'title'       => brief_env('SITEMAP_SEO_TITLE', 'Sitemap | {brand}'),
			'description' => brief_env('SITEMAP_SEO_DESCRIPTION', 'Browse the complete sitemap of {brand} — all services, locations, blog posts, and company pages in one place.'),
			'robots'      => brief_env('SITEMAP_SEO_ROBOTS', 'INDEX, FOLLOW'),
		],

		'features' => [
			'api_locations' => brief_env('SITEMAP_API_LOCATIONS', '1') !== '0',
			'api_blogs'     => brief_env('SITEMAP_API_BLOGS', '1') !== '0',
		],
	];

	return $config;
}

/**
 * Replace {brand} placeholder using global $bname when available.
 */
function sitemap_brand_text(string $template): string
{
	global $bname;

	$brand = is_string($bname ?? null) && $bname !== '' ? $bname : brief_env('BRAND_NAME', 'Site');

	return str_replace('{brand}', $brand, $template);
}
