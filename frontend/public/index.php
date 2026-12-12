<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Cold PHP built-in dev server boots on Windows without OPcache can exceed
// the default 30s ceiling while Composer loads hundreds of framework files.
if (PHP_SAPI === 'cli-server') {
    $limit = (int) ini_get('max_execution_time');
    if ($limit > 0 && $limit < 120) {
        @set_time_limit(120);
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
