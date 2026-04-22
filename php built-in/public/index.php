<?php

require_once __DIR__ . '/../core/Autoload.php';

$router = new core\Router('');

// ── Home ─────────────────────────────────────────────────
$router->get('/', [\controllers\HomeController::class, 'index']);

// ── Auth ─────────────────────────────────────────────────
$router->get('/auth/register',  [\controllers\AuthController::class, 'showRegister']);
$router->post('/auth/register', [\controllers\AuthController::class, 'register']);
$router->get('/auth/login',     [\controllers\AuthController::class, 'showLogin']);
$router->post('/auth/login',    [\controllers\AuthController::class, 'login']);
$router->get('/auth/logout',    [\controllers\AuthController::class, 'logout']);

// ── Report ────────────────────────────────────────────────
$router->get('/report/create',        [\controllers\ReportController::class, 'create']);
$router->post('/report/create',       [\controllers\ReportController::class, 'store']);
$router->get('/report/search',        [\controllers\ReportController::class, 'search']);
$router->get('/report/:reportNumber', [\controllers\ReportController::class, 'show']);

// ── Claim ─────────────────────────────────────────────────
$router->get('/claim/:reportNumber',    [\controllers\ClaimController::class, 'create']);
$router->post('/claim/:reportNumber',   [\controllers\ClaimController::class, 'store']);
$router->post('/claim/:id/approve',     [\controllers\ClaimController::class, 'approve']);
$router->post('/claim/:id/reject',      [\controllers\ClaimController::class, 'reject']);

// ── User ─────────────────────────────────────────────────
$router->get('/user/profile',              [\controllers\UserController::class, 'profile']);
$router->get('/user/reports',              [\controllers\UserController::class, 'reports']);
$router->post('/user/reports/:id/delete',  [\controllers\UserController::class, 'delete']);
$router->post('/user/reports/:id/close',   [\controllers\UserController::class, 'close']);

// ── Dashboard ─────────────────────────────────────────────────
$router->get('/dashboard',                    [\controllers\DashboardController::class, 'showDashboard']);
$router->get('/dashboard/items/lost',         [\controllers\DashboardController::class, 'showLostItems']);
$router->get('/dashboard/items/claims',        [\controllers\DashboardController::class, 'showClaims']); // replaced']);
$router->get('/dashboard/users',              [\controllers\DashboardController::class, 'showUsers']);


$router->run();