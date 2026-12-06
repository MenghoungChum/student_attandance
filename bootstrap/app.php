<?php

declare(strict_types=1);

use App\Repositories\AttendanceRepository;
use App\Repositories\AttendanceRepositoryInterface;
use App\Repositories\ScheduleRepository;
use App\Repositories\ScheduleRepositoryInterface;
use App\Repositories\StudentRepository;
use App\Repositories\StudentRepositoryInterface;
use App\Repositories\SubjectRepository;
use App\Repositories\SubjectRepositoryInterface;

$basePath = dirname(__DIR__);

$composerAutoload = $basePath . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

spl_autoload_register(static function (string $class) use ($basePath): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $basePath . '/app/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

if (!function_exists('load_environment')) {
    function load_environment(string $basePath): void
    {
        if (class_exists(\Dotenv\Dotenv::class)) {
            \Dotenv\Dotenv::createImmutable($basePath)->safeLoad();
            return;
        }

        $file = $basePath . '/.env';
        if (!is_file($file)) {
            return;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            $length = strlen($value);
            if ($length >= 2) {
                $first = $value[0];
                $last = $value[$length - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if (!function_exists('detect_base_url')) {
    function detect_base_url(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        if ($basePath === '.' || $basePath === '/') {
            $basePath = '';
        }

        return $scheme . '://' . $host . $basePath;
    }
}

load_environment($basePath);

$appConfig = require $basePath . '/app/Config/app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

class_alias(\App\Helpers\DateHelper::class, 'DateHelper');
class_alias(\App\Helpers\ResponseHelper::class, 'ResponseHelper');
class_alias(\App\Helpers\UrlHelper::class, 'UrlHelper');
class_alias(\App\Helpers\ValidationHelper::class, 'ValidationHelper');

$container = [];

$container['config'] = static function () use ($basePath): array {
    return [
        'app' => require $basePath . '/app/Config/app.php',
        'database' => require $basePath . '/app/Config/database.php',
    ];
};

$container['db'] = static function (): PDO {
    $config = app('config')['database'];
    $dsn = sprintf(
        '%s:host=%s;port=%d;dbname=%s;charset=%s',
        $config['driver'],
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    return new PDO($dsn, $config['username'], $config['password'], $config['options']);
};

$container['view'] = static function () use ($appConfig): object {
    $configuredUrl = trim((string)($appConfig['url'] ?? ''));
    $baseUrl = PHP_SAPI === 'cli'
        ? ($configuredUrl !== '' ? $configuredUrl : 'http://localhost')
        : detect_base_url();

    return new class($baseUrl) {
        private string $baseUrl;

        public function __construct(string $baseUrl)
        {
            $this->baseUrl = rtrim($baseUrl, '/');
        }

        public function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
        {
            $viewPath = dirname(__DIR__) . '/resources/views/' . $view . '.php';

            if (!is_file($viewPath)) {
                throw new RuntimeException("View not found: {$view}");
            }

            $data['errors'] = $data['errors'] ?? ($_SESSION['errors'] ?? []);
            $data['title'] = $data['title'] ?? 'Student Attendance System';
            $data['currentRoute'] = $data['currentRoute'] ?? $this->currentRoute();

            extract($data);

            ob_start();
            include $viewPath;
            $content = ob_get_clean();

            unset($_SESSION['errors'], $_SESSION['old']);

            if ($layout === null) {
                echo $content;
                return;
            }

            $layoutPath = dirname(__DIR__) . '/resources/views/' . $layout . '.php';

            if (!is_file($layoutPath)) {
                echo $content;
                return;
            }

            include $layoutPath;
        }

        public function url(string $path = ''): string
        {
            return $this->baseUrl . '/' . ltrim($path, '/');
        }

        public function asset(string $path): string
        {
            return $this->url('assets/' . ltrim($path, '/'));
        }

        public function csrfField(): string
        {
            $token = $_SESSION['csrf_token'] ?? '';
            return '<input type="hidden" name="_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
        }

        public function old(string $key, mixed $default = ''): mixed
        {
            return $_SESSION['old'][$key] ?? $default;
        }

        public function errors(): array
        {
            return $_SESSION['errors'] ?? [];
        }

        public function hasError(string $key): bool
        {
            return isset($_SESSION['errors'][$key]);
        }

        public function error(string $key): string
        {
            return $_SESSION['errors'][$key] ?? '';
        }

        private function currentRoute(): string
        {
            $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            return rtrim($uri, '/') ?: '/';
        }
    };
};

$bindings = [
    PDO::class => static fn (): PDO => app('db'),
    StudentRepositoryInterface::class => static fn (): StudentRepositoryInterface => new StudentRepository(app('db')),
    SubjectRepositoryInterface::class => static fn (): SubjectRepositoryInterface => new SubjectRepository(app('db')),
    ScheduleRepositoryInterface::class => static fn (): ScheduleRepositoryInterface => new ScheduleRepository(app('db')),
    AttendanceRepositoryInterface::class => static fn (): AttendanceRepositoryInterface => new AttendanceRepository(app('db')),
];

if (!function_exists('resolve')) {
    function resolve(string $class): object
    {
        global $bindings;

        if (isset($bindings[$class])) {
            return $bindings[$class]();
        }

        $reflection = new ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new RuntimeException("Cannot instantiate {$class}");
        }

        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $reflection->newInstance();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $arguments[] = $parameter->getDefaultValue();
                    continue;
                }

                if ($type instanceof ReflectionNamedType && $type->allowsNull()) {
                    $arguments[] = null;
                    continue;
                }

                throw new RuntimeException(
                    sprintf('Cannot resolve parameter $%s of %s', $parameter->getName(), $class)
                );
            }

            $arguments[] = resolve($type->getName());
        }

        return $reflection->newInstanceArgs($arguments);
    }
}

function app(string $key): mixed
{
    global $container;

    if (array_key_exists($key, $container)) {
        $service = $container[$key];

        if (is_callable($service) && !is_string($service)) {
            $container[$key] = $service = $service();
        }

        return $service;
    }

    return resolve($key);
}

function view(string $view, array $data = [], ?string $layout = 'layouts/main'): void
{
    app('view')->render($view, $data, $layout);
}

function redirect(string $url, int $status = 302): never
{
    $location = str_starts_with($url, 'http') ? $url : app('view')->url($url);
    header('Location: ' . $location, true, $status);
    exit;
}

function back(): never
{
    $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
    header('Location: ' . $referer, true, 302);
    exit;
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $file = dirname(__DIR__) . "/resources/views/errors/{$code}.php";

    if (is_file($file)) {
        include $file;
    } else {
        echo htmlspecialchars($message !== '' ? $message : 'An error occurred', ENT_QUOTES, 'UTF-8');
    }

    exit;
}

function csrf_token(): string
{
    return app('csrf');
}

function csrf_field(): string
{
    return app('view')->csrfField();
}

function url(string $path = ''): string
{
    return app('view')->url($path);
}

function asset(string $path): string
{
    return app('view')->asset($path);
}

function old(string $key, mixed $default = ''): mixed
{
    return app('view')->old($key, $default);
}

function config(string $key, mixed $default = null): mixed
{
    $keys = explode('.', $key);
    $value = app('config');

    foreach ($keys as $k) {
        if (!is_array($value) || !array_key_exists($k, $value)) {
            return $default;
        }
        $value = $value[$k];
    }

    return $value;
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
