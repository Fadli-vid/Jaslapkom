<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;

Session::start();

$router = new Router();
$registerRoutes = require BASE_PATH . '/config/routes.php';
$registerRoutes($router);

$router->dispatch(new Request());
