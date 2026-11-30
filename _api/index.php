<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/inc/brief/brief-api-env.php';
require_once dirname(__DIR__) . '/inc/brief/brief-api-auth.php';
require_once dirname(__DIR__) . '/inc/brief/brief-api-read.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    brief_api_json_response(405, ['error' => 'Method not allowed']);
}

brief_api_require_auth();

$path = $_SERVER['PATH_INFO'] ?? '';

if ($path === '') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    if (preg_match('#/api/v1/?(.*)$#', $uriPath, $matches)) {
        $path = '/' . ltrim((string) $matches[1], '/');
    }
}

$segments = array_values(array_filter(explode('/', trim($path, '/')), static fn ($part) => $part !== ''));

try {
  if (count($segments) === 3
      && $segments[0] === 'sales'
      && $segments[2] === 'brief-submissions'
      && ctype_digit($segments[1])) {
      $saleId = (int) $segments[1];
      brief_api_json_response(200, [
          'sale_id'     => $saleId,
          'submissions' => brief_submissions_for_sale($saleId),
      ]);
  }

  if (count($segments) === 4
      && $segments[0] === 'sales'
      && $segments[2] === 'brief-submissions'
      && ctype_digit($segments[1])
      && preg_match('/^[a-z0-9_-]+$/', $segments[3])) {
      $saleId = (int) $segments[1];
      $briefType = $segments[3];
      $submission = brief_submission_for_sale($saleId, $briefType);

      if ($submission === null) {
          brief_api_json_response(404, ['error' => 'Brief submission not found.']);
      }

      brief_api_json_response(200, [
          'sale_id'    => $saleId,
          'submission' => $submission,
      ]);
  }

  brief_api_json_response(404, ['error' => 'Not found']);
} catch (Throwable $e) {
  brief_api_json_response(500, ['error' => 'Unable to load brief submissions.']);
}
