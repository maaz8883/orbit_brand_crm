<?php
declare(strict_types=1);

require_once __DIR__ . '/sitemap-brand-config.php';

/**
 * Public site base URL (scheme + host + brand folder), trailing slash.
 */
function sitemap_public_base(): string
{
	global $base_url;

	if (isset($base_url) && is_string($base_url) && $base_url !== '') {
		return rtrim($base_url, '/') . '/';
	}

	$fromEnv = brief_env('BRIEF_BRAND_WEBSITE', brief_env('SITEMAP_PUBLIC_BASE', ''));
	if ($fromEnv !== '') {
		return rtrim($fromEnv, '/') . '/';
	}

	$config = sitemap_brand_config();
	$folder = trim((string) ($config['public_folder'] ?? ''), '/');

	$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
	$requestPath = str_replace('\\', '/', $requestPath);

	if ($folder !== '') {
		$needle = '/' . $folder . '/';
		$pos = stripos($requestPath, $needle);
		if ($pos !== false) {
			$scheme = sitemap_request_scheme();
			$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

			return $scheme . '://' . $host . substr($requestPath, 0, $pos + strlen($needle));
		}
	}

	$orbitPos = stripos($requestPath, '/orbit/');
	if ($orbitPos !== false) {
		$scheme = sitemap_request_scheme();
		$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

		return $scheme . '://' . $host . substr($requestPath, 0, $orbitPos + strlen('/orbit/'));
	}

	$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
	$scheme = sitemap_request_scheme();
	$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

	return rtrim($scheme . '://' . $host . $scriptDir, '/') . '/';
}

function sitemap_request_scheme(): string
{
	$host = $_SERVER['HTTP_HOST'] ?? '';
	$isLocal = in_array($host, ['localhost', '127.0.0.1'], true)
		|| str_starts_with($host, 'localhost:')
		|| str_starts_with($host, '127.0.0.1:');

	if ($isLocal) {
		return 'http';
	}

	return (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
}

/**
 * Absolute URL for a path under the brand site.
 */
function sitemap_absolute_url(string $path): string
{
	$path = trim(str_replace('\\', '/', $path), '/');
	$base = rtrim(sitemap_public_base(), '/');

	return $path === '' ? $base . '/' : $base . '/' . $path;
}
