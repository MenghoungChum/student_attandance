<?php

declare(strict_types=1);

namespace App\Helpers;

class UrlHelper
{
    private static string $baseUrl = '';

    public static function setBaseUrl(string $url): void
    {
        self::$baseUrl = rtrim($url, '/');
    }

    public static function getBaseUrl(): string
    {
        if (self::$baseUrl === '') {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https' : 'http';
            self::$baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            self::$baseUrl = rtrim(self::$baseUrl, '/');
        }
        return self::$baseUrl;
    }

    public static function to(string $path = ''): string
    {
        return self::getBaseUrl() . '/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        return self::to('assets/' . ltrim($path, '/'));
    }

    public static function previous(): string
    {
        return $_SERVER['HTTP_REFERER'] ?? self::to('/');
    }

    public static function current(): string
    {
        return self::getBaseUrl() . $_SERVER['REQUEST_URI'];
    }

    public static function isActive(string $path): bool
    {
        $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return $current === self::to($path);
    }

    public static function withQuery(array $params): string
    {
        $query = http_build_query($params);
        return self::current() . ($query ? '?' . $query : '');
    }
}
