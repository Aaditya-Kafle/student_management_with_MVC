<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/controllers/StudentController.php';

use Jenssegers\Blade\Blade;

$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';

$blade = new Blade($views, $cache);
$controller = new StudentController($blade);

$page = $_GET['page'] ?? 'students';

switch ($page) {
    case 'students': $controller->index(); break;
    case 'create': $controller->create(); break;
    case 'store': $controller->store(); break;
    case 'edit': $controller->edit($_GET['id']); break;
    case 'update': $controller->update($_GET['id']); break;
    case 'delete': $controller->delete($_GET['id']); break;
    default: echo "404 Page Not Found";
}
