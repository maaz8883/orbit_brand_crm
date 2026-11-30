<?php
declare(strict_types=1);

require_once __DIR__ . '/sitemap-brand-config.php';

function sitemap_api_timeout(): int
{
	$timeout = (int) brief_env('SITEMAP_API_TIMEOUT', brief_env('CRM_BRIEF_API_TIMEOUT', '10'));

	return $timeout > 0 ? $timeout : 10;
}

/**
 * Brand CMS API base, e.g. https://brand.checkyourproject.co/api/v1
 *
 * Not the brief CRM — locations/blogs live on the brand CMS (orbit-api-config).
 */
function sitemap_api_base_url(): string
{
	$fromEnv = brief_env('SITEMAP_API_BASE', '');
	if ($fromEnv !== '') {
		return rtrim($fromEnv, '/');
	}

	if (! defined('ORBIT_API_BASE_URL')) {
		require_once __DIR__ . '/../orbit-api-config.php';
	}

	if (defined('ORBIT_API_BASE_URL') && ORBIT_API_BASE_URL !== '') {
		return rtrim((string) ORBIT_API_BASE_URL, '/');
	}

	$crmFallback = brief_env('CRM_BRIEF_API_URL', '');
	if ($crmFallback !== '') {
		return rtrim($crmFallback, '/');
	}

	return 'https://brand.checkyourproject.co/api/v1';
}

function sitemap_brand_slug(): string
{
	return (string) (sitemap_brand_config()['slug'] ?? 'orbitbookpublishers');
}

function sitemap_fetch_json(string $url): ?array
{
	$timeout = sitemap_api_timeout();
	$raw = '';
	$context = stream_context_create([
		'http' => [
			'method' => 'GET',
			'timeout' => $timeout,
			'header' => "Accept: application/json\r\nUser-Agent: SitemapModule/1.0\r\n",
			'ignore_errors' => true,
		],
		'ssl' => [
			'verify_peer' => true,
			'verify_peer_name' => true,
		],
	]);

	$streamResult = @file_get_contents($url, false, $context);
	if (is_string($streamResult) && $streamResult !== '') {
		$raw = $streamResult;
	} elseif (function_exists('curl_init')) {
		$ch = curl_init($url);
		if ($ch) {
			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_TIMEOUT => $timeout,
				CURLOPT_HTTPHEADER => ['Accept: application/json'],
				CURLOPT_FOLLOWLOCATION => true,
			]);
			$curlResult = curl_exec($ch);
			curl_close($ch);
			if (is_string($curlResult) && $curlResult !== '') {
				$raw = $curlResult;
			}
		}
	}

	if ($raw === '') {
		return null;
	}

	$decoded = json_decode($raw, true);

	return is_array($decoded) ? $decoded : null;
}

/**
 * @return array{api_base:string,list_url:string,items:array<int,array<string,mixed>>}
 */
function sitemap_get_parent_services(?string $brandSlug = null): array
{
	if ($brandSlug === null || $brandSlug === '') {
		$brandSlug = sitemap_brand_slug();
	}

	$apiBase = sitemap_api_base_url();
	$listUrl = $apiBase . '/brands/' . rawurlencode($brandSlug) . '/services';
	$payload = sitemap_fetch_json($listUrl);

	$items = [];
	if (is_array($payload) && ! empty($payload['success']) && is_array($payload['data'] ?? null)) {
		$items = $payload['data'];
	}

	return [
		'api_base' => $apiBase,
		'list_url' => $listUrl,
		'items' => $items,
	];
}

function sitemap_blogs_api_base(): string
{
	return preg_replace('#/api/v1$#', '/api', sitemap_api_base_url()) ?: sitemap_api_base_url();
}
