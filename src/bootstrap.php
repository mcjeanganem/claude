<?php
/**
 * Application bootstrap - include in every page
 * Sets up autoloading, config, sessions, error handling
 */

// Error handling
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    Helpers::log('ERROR', "$errstr in $errfile:$errline");
    if (strpos($errfile, 'public/') !== false) {
        // Frontend error
        http_response_code(500);
        die("Erreur serveur");
    }
});

// Autoload classes from lib directory
spl_autoload_register(function($class) {
    $file = __DIR__ . '/lib/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Initialize config
Config::load();

// Initialize session and auth
Auth::init();

// Set default timezone
date_default_timezone_set('Europe/Paris');
