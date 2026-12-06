<?php

declare(strict_types=1);

namespace App\Helpers;

class ResponseHelper
{
    public static function redirectWithSuccess(string $url, string $message): never
    {
        $_SESSION['success'] = $message;
        header('Location: ' . self::location($url), true, 302);
        exit;
    }

    public static function redirectWithError(string $url, string $message): never
    {
        $_SESSION['error'] = $message;
        header('Location: ' . self::location($url), true, 302);
        exit;
    }

    public static function backWithErrors(array $errors, array $old = []): never
    {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
        header('Location: ' . $referer, true, 302);
        exit;
    }

    public static function notFound(string $message = 'Resource not found'): never
    {
        http_response_code(404);
        include __DIR__ . '/../../resources/views/errors/404.php';
        exit;
    }

    public static function serverError(string $message = 'Internal server error'): never
    {
        http_response_code(500);
        include __DIR__ . '/../../resources/views/errors/500.php';
        exit;
    }

    public static function getSuccess(): ?string
    {
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);
        return $success;
    }

    public static function getError(): ?string
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        return $error;
    }

    public static function getErrors(): array
    {
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        return $errors;
    }

    public static function getOld(): array
    {
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        return $old;
    }

    private static function location(string $url): string
    {
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return url($url);
    }
}
