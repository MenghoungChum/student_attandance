<?php

declare(strict_types=1);

use App\Controllers\AttendanceController;
use App\Controllers\DashboardController;
use App\Controllers\ReportController;
use App\Controllers\ScheduleController;
use App\Controllers\StudentController;
use App\Controllers\SubjectController;
use App\Middleware\CsrfMiddleware;

require_once __DIR__ . '/../bootstrap/app.php';

$csrf = new CsrfMiddleware();

$routes = [
    'GET' => [
        '/' => [DashboardController::class, 'index'],
        '/dashboard' => [DashboardController::class, 'index'],

        '/students' => [StudentController::class, 'index'],
        '/students/create' => [StudentController::class, 'create'],
        '/students/{id}/edit' => [StudentController::class, 'edit'],

        '/subjects' => [SubjectController::class, 'index'],
        '/subjects/create' => [SubjectController::class, 'create'],
        '/subjects/{id}/edit' => [SubjectController::class, 'edit'],

        '/schedules' => [ScheduleController::class, 'index'],
        '/schedules/create' => [ScheduleController::class, 'create'],
        '/schedules/{id}/edit' => [ScheduleController::class, 'edit'],

        '/attendance' => [AttendanceController::class, 'index'],
        '/attendance/track' => [AttendanceController::class, 'track'],
        '/attendance/history' => [AttendanceController::class, 'history'],

        '/reports' => [ReportController::class, 'index'],
        '/reports/student' => [ReportController::class, 'studentReport'],
        '/reports/subject' => [ReportController::class, 'subjectReport'],
        '/reports/export' => [ReportController::class, 'exportCsv'],
    ],
    'POST' => [
        '/students/import' => [StudentController::class, 'import'],
        '/students' => [StudentController::class, 'store'],
        '/students/{id}' => [StudentController::class, 'update'],
        '/students/{id}/delete' => [StudentController::class, 'destroy'],

        '/subjects' => [SubjectController::class, 'store'],
        '/subjects/{id}' => [SubjectController::class, 'update'],
        '/subjects/{id}/delete' => [SubjectController::class, 'destroy'],

        '/schedules' => [ScheduleController::class, 'store'],
        '/schedules/{id}' => [ScheduleController::class, 'update'],
        '/schedules/{id}/delete' => [ScheduleController::class, 'destroy'],

        '/attendance/track' => [AttendanceController::class, 'store'],
    ],
];

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($requestUri, $scriptDir)) {
    $requestUri = substr($requestUri, strlen($scriptDir));
}

$requestUri = rtrim($requestUri, '/') ?: '/';

$matchedRoute = null;
$routeParams = [];

foreach ($routes[$requestMethod] ?? [] as $pattern => $handler) {
    $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
    $regex = '#^' . $regex . '$#';

    if (preg_match($regex, $requestUri, $matches) === 1) {
        $matchedRoute = $handler;
        $routeParams = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        break;
    }
}

if ($matchedRoute === null) {
    abort(404, 'Page not found');
}

try {
    if ($requestMethod === 'POST') {
        $csrf->verify();
    }

    [$controllerClass, $method] = $matchedRoute;
    $controller = app($controllerClass);

    $arguments = array_map(
        static fn (string $value): int|string => ctype_digit($value) ? (int)$value : $value,
        array_values($routeParams)
    );

    call_user_func_array([$controller, $method], $arguments);
} catch (\Throwable $e) {
    $logDir = dirname(__DIR__) . '/storage/logs';
    if (is_dir($logDir)) {
        error_log(
            sprintf("[%s] %s: %s\n", date('Y-m-d H:i:s'), $e::class, $e->getMessage()),
            3,
            $logDir . '/app.log'
        );
    }

    if ((bool) config('app.debug', false)) {
        http_response_code(500);
        echo '<pre>' . htmlspecialchars($e::class . ': ' . $e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
        exit;
    }

    abort(500, 'Internal server error');
}
