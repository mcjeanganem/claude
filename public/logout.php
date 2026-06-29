<?php
/**
 * Logout and session termination
 */

require_once __DIR__ . '/../src/bootstrap.php';

Auth::logout();

// Redirect to login page
header('Location: /login.php?logged_out=1');
exit;
