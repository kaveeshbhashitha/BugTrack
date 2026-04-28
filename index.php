<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$route = $_GET['route'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'];

$publicRoutes = ['login', 'do-login', 'logout'];
if (!in_array($route, $publicRoutes, true) && empty($_SESSION['user'])) {
    header('Location: index.php?route=login');
    exit;
}

switch ($route) {
    case 'login':
        (new AuthController())->showLogin();
        break;
    case 'do-login':
        (new AuthController())->login($method);
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'dashboard':
        (new DashboardController())->index();
        break;
    case 'projects':
        (new ProjectController())->index();
        break;
    case 'project-save':
        (new ProjectController())->save($method);
        break;
    case 'project-delete':
        (new ProjectController())->delete();
        break;
    case 'test-cases':
        (new TestCaseController())->index();
        break;
    case 'test-case-save':
        (new TestCaseController())->save($method);
        break;
    case 'test-case-delete':
        (new TestCaseController())->delete();
        break;
    case 'test-case-detail':
        (new TestCaseController())->detail();
        break;
    case 'test-case-bulk-status':
        (new TestCaseController())->bulkStatus($method);
        break;
    case 'test-case-import-csv':
        (new TestCaseController())->importCsv($method);
        break;
    case 'bugs':
        (new BugController())->index();
        break;
    case 'bug-save':
        (new BugController())->save($method);
        break;
    case 'bug-detail':
        (new BugController())->detail();
        break;
    case 'bug-delete':
        (new BugController())->delete();
        break;
    case 'exports':
        (new ExportController())->index();
        break;
    case 'export-run':
        (new ExportController())->run();
        break;
    default:
        http_response_code(404);
        echo 'Route not found';
}
