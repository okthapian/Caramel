<?php

/**
 * Caramel Framework - Entry Point
 *
 * All requests are routed through this file via .htaccess
 */

// Define base path constant
define('BASE_PATH', __DIR__);

// Load core system files
require_once BASE_PATH . '/system/Lang.php';
require_once BASE_PATH . '/system/View.php';
require_once BASE_PATH . '/system/Route.php';

// Load route definitions
require_once BASE_PATH . '/routers/web.php';

// Dispatch the current request
route::dispatch();