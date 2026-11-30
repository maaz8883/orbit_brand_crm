<?php
declare(strict_types=1);

require_once __DIR__ . '/sitemap-brand-config.php';
require_once __DIR__ . '/sitemap-url.php';
require_once __DIR__ . '/sitemap-api.php';

/**
 * @return array<int, string>
 */
function sitemap_static_paths(): array
{
	$config = sitemap_brand_config();
	$paths = is_array($config['company_paths'] ?? null) ? $config['company_paths'] : [''];
	$paths = array_values(array_map('strval', $paths));

	if (! empty($config['auto_discover_static'])) {
		$paths = array_values(array_unique(array_merge($paths, sitemap_discovered_static_paths())));
	}

	return $paths;
}

/**
 * Scan project root for routable book service *.php pages only.
 *
 * @return array<int, string>
 */
function sitemap_discovered_static_paths(): array
{
	$config = sitemap_brand_config();
	$exclude = $config['auto_discover_exclude'] ?? sitemap_default_auto_discover_exclude();
	$exclude = is_array($exclude) ? array_fill_keys(array_map('strval', $exclude), true) : [];

	$projectRoot = dirname(__DIR__, 2);
	$files = glob($projectRoot . '/*.php') ?: [];
	$paths = [];

	foreach ($files as $file) {
		$slug = preg_replace('/\.php$/i', '', basename($file));
		if ($slug === null || $slug === '' || isset($exclude[$slug])) {
			continue;
		}
		if (! sitemap_is_service_path($slug)) {
			continue;
		}
		$paths[] = $slug;
	}

	sort($paths);

	return $paths;
}

/**
 * @return array<int, string>
 */
function sitemap_default_auto_discover_exclude(): array
{
	return [
		'index',
		'home',
		'404',
		'thankyou',
		'sitemap',
		'sitemap-page',
		'blog-detail',
		'brief-form',
		'brief-dynamic',
		'service-dynamic',
		'feed',
		'robots',
		'confirm_payment',
		'create_payment',
		'paynow',
		'charge',
		'fail',
		'enroll-now',
		'logo',
		'website',
		'smm',
		'create_link',
		'link_details',
	];
}

function sitemap_path_label(string $path): string
{
	if ($path === '') {
		return 'Home';
	}

	if (! function_exists('orbit_seo_static_page_meta')) {
		$seoHelpers = __DIR__ . '/../seo-helpers.php';
		if (is_file($seoHelpers)) {
			require_once $seoHelpers;
		}
	}

	if (function_exists('orbit_seo_static_page_meta')) {
		$meta = orbit_seo_static_page_meta($path);
		if (is_array($meta) && ! empty($meta['title'])) {
			$parts = explode('|', (string) $meta['title']);

			return trim($parts[0]);
		}
	}

	return ucwords(str_replace('-', ' ', $path));
}

/**
 * @param  array<int, array<string, mixed>>  $nodes
 * @return array<int, array{path:string,label:string,lastmod:?string}>
 */
function sitemap_flatten_service_entries_labeled(array $nodes, string $prefix = ''): array
{
	$out = [];
	foreach ($nodes as $node) {
		if (! is_array($node)) {
			continue;
		}
		$slug = isset($node['slug']) ? (string) $node['slug'] : '';
		if ($slug === '') {
			continue;
		}
		$full = $prefix === '' ? $slug : $prefix . '/' . $slug;
		$title = isset($node['title']) ? trim((string) $node['title']) : '';
		$lm = $node['updated_at'] ?? null;
		$out[] = [
			'path' => $full,
			'label' => $title !== '' ? $title : sitemap_path_label($full),
			'lastmod' => is_string($lm) && $lm !== '' ? $lm : null,
		];
		$children = $node['children'] ?? [];
		if (is_array($children) && $children !== []) {
			$out = array_merge($out, sitemap_flatten_service_entries_labeled($children, $full));
		}
	}

	return $out;
}

/**
 * @return array<int, string>
 */
function sitemap_service_prefixes(): array
{
	$config = sitemap_brand_config();
	$prefixes = $config['service_prefixes'] ?? ['book-'];

	return is_array($prefixes) ? array_values(array_map('strval', $prefixes)) : ['book-'];
}

/**
 * @return array<int, string>
 */
function sitemap_service_path_patterns(): array
{
	$config = sitemap_brand_config();
	$patterns = $config['service_path_patterns'] ?? [];

	return is_array($patterns) ? array_values(array_map('strval', $patterns)) : [];
}

function sitemap_is_service_path(string $path): bool
{
	if ($path === '' || str_starts_with($path, '_')) {
		return false;
	}

	foreach (sitemap_service_path_patterns() as $pattern) {
		if (@preg_match($pattern, $path) === 1) {
			return true;
		}
	}

	foreach (sitemap_service_prefixes() as $prefix) {
		if ($prefix === 'book-' && str_starts_with($path, 'book-')) {
			return true;
		}
		if ($path === $prefix || str_starts_with($path, $prefix)) {
			return true;
		}
	}

	return false;
}

function sitemap_path_group(string $path): string
{
	$config = sitemap_brand_config();
	$companyPaths = $config['company_paths'] ?? [];
	if (is_array($companyPaths) && in_array($path, $companyPaths, true)) {
		return 'company';
	}

	if (sitemap_is_service_path($path)) {
		return 'services';
	}

	return 'company';
}

/**
 * @return array<int, array{loc:string,path:string,label:string,lastmod:string,changefreq:string,priority:string,group:string}>
 */
function sitemap_get_urls(?string $brandSlug = null): array
{
	$config = sitemap_brand_config();

	if ($brandSlug === null || $brandSlug === '') {
		$brandSlug = sitemap_brand_slug();
	}

	$features = is_array($config['features'] ?? null) ? $config['features'] : [];
	$now = gmdate('c');
	$urls = [];

	foreach (sitemap_static_paths() as $p) {
		$urls[] = [
			'loc' => sitemap_absolute_url($p),
			'path' => $p,
			'label' => sitemap_path_label($p),
			'lastmod' => $now,
			'changefreq' => $p === '' ? 'weekly' : 'monthly',
			'priority' => $p === '' ? '1.0' : '0.8',
			'group' => sitemap_path_group($p),
		];
	}

	if (! empty($features['api_locations'])) {
		$tree = sitemap_get_parent_services($brandSlug);
		foreach (sitemap_flatten_service_entries_labeled($tree['items'] ?? []) as $entry) {
			$path = $entry['path'] ?? '';
			if ($path === '') {
				continue;
			}
			$lm = $entry['lastmod'] ?? null;
			$urls[] = [
				'loc' => sitemap_absolute_url($path),
				'path' => $path,
				'label' => $entry['label'] ?? sitemap_path_label($path),
				'lastmod' => $lm !== null && $lm !== '' ? $lm : $now,
				'changefreq' => 'weekly',
				'priority' => '0.7',
				'group' => 'locations',
			];
		}
	}

	if (! empty($features['api_blogs'])) {
		$blogsUrl = sitemap_blogs_api_base() . '/blogs?status=published&brand=' . rawurlencode($brandSlug);
		$blogsPayload = sitemap_fetch_json($blogsUrl);
		if (is_array($blogsPayload) && ! empty($blogsPayload['success']) && is_array($blogsPayload['data'])) {
			foreach ($blogsPayload['data'] as $blog) {
				$slug = $blog['slug'] ?? '';
				if ($slug === '') {
					continue;
				}
				$blogPath = 'blog/' . ltrim((string) $slug, '/');
				$lm = $blog['updated_at'] ?? $blog['created_at'] ?? null;
				$title = trim((string) ($blog['title'] ?? ''));
				$urls[] = [
					'loc' => sitemap_absolute_url($blogPath),
					'path' => $blogPath,
					'label' => $title !== '' ? $title : sitemap_path_label($blogPath),
					'lastmod' => $lm !== null && $lm !== '' ? date('c', strtotime((string) $lm)) : $now,
					'changefreq' => 'monthly',
					'priority' => '0.6',
					'group' => 'blog',
				];
			}
		}
	}

	return $urls;
}

/**
 * @return array<int, array{title:string,links:array<int, array{path:string,label:string,href:string}>}>
 */
function sitemap_group_for_html(?string $brandSlug = null): array
{
	$config = sitemap_brand_config();
	$sectionTitles = is_array($config['sections'] ?? null) ? $config['sections'] : [];
	$urls = sitemap_get_urls($brandSlug);

	$groups = [
		'company'   => ['title' => (string) ($sectionTitles['company'] ?? 'Our Company'), 'links' => []],
		'services'  => ['title' => (string) ($sectionTitles['services'] ?? 'Services'), 'links' => []],
		'locations' => ['title' => (string) ($sectionTitles['locations'] ?? 'Locations'), 'links' => []],
		'blog'      => ['title' => (string) ($sectionTitles['blog'] ?? 'Blog'), 'links' => []],
	];
	$seen = [];

	foreach ($urls as $entry) {
		$group = $entry['group'] ?? 'company';
		if (! isset($groups[$group])) {
			continue;
		}
		$path = (string) ($entry['path'] ?? '');
		$key = $group . ':' . $path;
		if (isset($seen[$key])) {
			continue;
		}
		$seen[$key] = true;
		$groups[$group]['links'][] = [
			'path' => $path,
			'label' => (string) ($entry['label'] ?? sitemap_path_label($path)),
			'href' => $path === '' ? '' : $path,
		];
	}

	$out = [];
	foreach ($groups as $section) {
		if ($section['links'] === []) {
			continue;
		}
		$out[] = $section;
	}

	return $out;
}

function sitemap_xml_escape(string $s): string
{
	return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}
