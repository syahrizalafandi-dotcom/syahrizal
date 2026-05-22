<?php

use App\Controllers\Auth\LoginController;
use App\Controllers\DashboardController;

require_once __DIR__ . '/../app/Controllers/Auth/LoginController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

$container['router']->get('/', [new DashboardController(), 'index']);
$container['router']->get('/login', [new LoginController($container['db']), 'show']);
$container['router']->post('/login', [new LoginController($container['db']), 'login']);
$container['router']->post('/logout', [new LoginController($container['db']), 'logout']);
