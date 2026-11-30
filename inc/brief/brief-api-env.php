<?php

function brief_load_env(): void
{
    static $loaded = false;

    if ($loaded) {
        return;
    }

    $loaded = true;
    $envFile = dirname(__DIR__, 2) . '/.env';

    if (! file_exists($envFile)) {
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \"'");

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;

        if (function_exists('putenv')) {
            putenv("{$key}={$value}");
        }
    }
}

function brief_env(string $key, string $default = ''): string
{
    brief_load_env();

    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== false && $_ENV[$key] !== null) {
        return trim((string) $_ENV[$key]);
    }

    if (array_key_exists($key, $_SERVER) && $_SERVER[$key] !== false && $_SERVER[$key] !== null) {
        return trim((string) $_SERVER[$key]);
    }

    $value = getenv($key);

    return $value !== false ? trim((string) $value) : $default;
}
