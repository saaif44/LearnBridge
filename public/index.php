<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Newer PHP versions (8.5+) warn about constants Laravel still uses while loading config.
// Hide those notices so they never appear on the page; real errors are still shown.
error_reporting(E_ALL & ~E_DEPRECATED);

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
