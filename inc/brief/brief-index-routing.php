<?php

/**
 * Resolve a CRM brief form for a missing Orbit page file.
 * Sets $briefFormPath and rewrites $page / $path when a schema exists.
 */
function orbit_try_resolve_brief_dynamic_page(string &$page, string &$path): bool
{
    require_once __DIR__ . '/brief-schema-fetch.php';

    global $url, $briefFormPath;

    $pageStem = preg_replace('/\.php$/i', '', $page);
    $pathNorm = str_replace('\\', '/', $path);

    $dynBriefPath = $pathNorm !== ''
        ? '/' . rtrim($pathNorm, '/') . '/' . ltrim($pageStem, '/')
        : '/' . ltrim($pageStem, '/');

    $briefWebsite = brief_env('BRIEF_BRAND_WEBSITE', (string) ($url ?? ''));
    $formMeta = brief_fetch_form_schema_from_crm($briefWebsite, $dynBriefPath);

    if (! is_array($formMeta) || ! is_array($formMeta['schema'] ?? null)) {
        if ($dynBriefPath !== '/brief-form') {
            $formMeta = brief_fetch_form_schema_from_crm($briefWebsite, '/brief-form');
            $dynBriefPath = '/brief-form';
        }

        if (! is_array($formMeta) || ! is_array($formMeta['schema'] ?? null)) {
            return false;
        }
    }

    $briefFormPath = $dynBriefPath;
    $page = 'brief-dynamic.php';
    $path = '';

    return true;
}
