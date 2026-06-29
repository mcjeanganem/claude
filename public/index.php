<?php
/**
 * Main application entry point and router
 * All requests go through this file
 */

// Start output buffering to control headers
ob_start();

// Bootstrap application
require_once __DIR__ . '/../src/bootstrap.php';

// Require authentication for all pages
Auth::requireLogin();

// Get current user
$currentUser = Auth::getCurrentUser();

// Simple routing based on query parameter
$page = $_GET['page'] ?? 'overview';
$action = $_GET['action'] ?? null;

// Whitelist of allowed pages
$allowedPages = ['overview', 'evolution', 'ranking', 'alerts', 'establishments', 'users', 'settings'];
$adminPages = ['establishments', 'users', 'settings'];

// Validate page
if (!in_array($page, $allowedPages)) {
    $page = 'overview';
}

// Check admin access for admin pages
if (in_array($page, $adminPages) && $currentUser['role'] !== 'admin') {
    header('Location: /index.php?page=overview');
    exit;
}

// Load page data
switch ($page) {
    case 'overview':
        require_once __DIR__ . '/../src/controllers/OverviewController.php';
        $controller = new OverviewController();
        $data = $controller->index();
        break;

    case 'evolution':
        require_once __DIR__ . '/../src/controllers/EvolutionController.php';
        $controller = new EvolutionController();
        $data = $controller->index();
        break;

    case 'ranking':
        require_once __DIR__ . '/../src/controllers/RankingController.php';
        $controller = new RankingController();
        $data = $controller->index();
        break;

    case 'alerts':
        require_once __DIR__ . '/../src/controllers/AlertsController.php';
        $controller = new AlertsController();
        $data = $controller->index();
        break;

    case 'establishments':
        Auth::requireAdmin();
        require_once __DIR__ . '/../src/controllers/EstablishmentsController.php';
        $controller = new EstablishmentsController();
        $data = $controller->index();
        break;

    case 'users':
        Auth::requireAdmin();
        require_once __DIR__ . '/../src/controllers/UsersController.php';
        $controller = new UsersController();
        $data = $controller->index();
        break;

    case 'settings':
        Auth::requireAdmin();
        require_once __DIR__ . '/../src/controllers/SettingsController.php';
        $controller = new SettingsController();
        $data = $controller->index();
        break;

    default:
        $data = [];
}

// Render layout
require_once __DIR__ . '/../src/templates/layout.php';
