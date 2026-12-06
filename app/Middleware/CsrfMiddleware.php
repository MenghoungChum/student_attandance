<?php

declare(strict_types=1);

namespace App\Middleware;

class CsrfMiddleware
{
    private string $tokenName;

    public function __construct()
    {
        $this->tokenName = $_ENV['CSRF_TOKEN_NAME'] ?? '_token';
    }

    public function generate(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function verify(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            return;
        }

        $token = $_POST[$this->tokenName] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }
    }

    public function getToken(): string
    {
        return $this->generate();
    }

    public function getTokenName(): string
    {
        return $this->tokenName;
    }

    public function getField(): string
    {
        return '<input type="hidden" name="' . $this->tokenName . '" value="' . htmlspecialchars($this->generate()) . '">';
    }
}
