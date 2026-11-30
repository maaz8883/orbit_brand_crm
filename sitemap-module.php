<?php
declare(strict_types=1);

/**
 * Portable sitemap module — dynamic XML (multi-brand, .env driven).
 * Optional: point .htaccess RewriteRule ^sitemap\.xml$ to this file instead of sitemap.php.
 */
require_once __DIR__ . '/inc/sitemap/sitemap-helpers.php';

$urls = sitemap_get_urls();

header('Content-Type: application/xml; charset=UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($urls as $u) {
	echo "  <url>\n";
	echo '    <loc>' . sitemap_xml_escape($u['loc']) . "</loc>\n";
	echo '    <lastmod>' . sitemap_xml_escape($u['lastmod']) . "</lastmod>\n";
	echo '    <changefreq>' . sitemap_xml_escape($u['changefreq']) . "</changefreq>\n";
	echo '    <priority>' . sitemap_xml_escape($u['priority']) . "</priority>\n";
	echo "  </url>\n";
}

echo "</urlset>\n";
