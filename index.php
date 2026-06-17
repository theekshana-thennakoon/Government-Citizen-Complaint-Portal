<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Front Controller & Bootstrapper Entry Point
 */

// 1. Load Application Configurations
require_once __DIR__ . '/app/config/config.php';

// 2. Autoload / Manually Load Core Library Classes
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/App.php';

// 3. Instantiate Router to dispatch matching controller
$app = new App();
