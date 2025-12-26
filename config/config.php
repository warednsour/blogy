<?php

// Base path constant
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// Public path
if (!defined('PUBLIC_PATH')) {
    define('PUBLIC_PATH', BASE_PATH . '/public');
}

// Application paths
if (!defined('TEMPLATES_PATH')) {
    define('TEMPLATES_PATH', BASE_PATH . '/templates');
}

if (!defined('UPLOADS_PATH')) {
    define('UPLOADS_PATH', PUBLIC_PATH . '/assets/images');
}

// Smarty configuration
if (!defined('SMARTY_COMPILE_DIR')) {
    define('SMARTY_COMPILE_DIR', BASE_PATH . '/templates_c');
}

if (!defined('SMARTY_CACHE_DIR')) {
    define('SMARTY_CACHE_DIR', BASE_PATH . '/cache');
}

