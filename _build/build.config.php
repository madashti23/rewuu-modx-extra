<?php
/**
 * Build configuration for Rewuu Feedback Forms.
 *
 * For the standard MODX builder, point MODX_BASE_PATH at a MODX installation
 * (the directory that contains core/, manager/, and assets/).
 */

define('PKG_NAME', 'rewuu');
define('PKG_NAME_LOWER', strtolower(PKG_NAME));
define('PKG_VERSION', '1.0.0');
define('PKG_RELEASE', 'pl');
define('PKG_CATEGORY', 'Rewuu');

if (!defined('MODX_BASE_PATH')) {
    $basePath = getenv('MODX_BASE_PATH');
    if (!$basePath) {
        $basePath = dirname(dirname(__DIR__)) . '/';
    }
    define('MODX_BASE_PATH', rtrim($basePath, '/') . '/');
}

define('MODX_CORE_PATH', MODX_BASE_PATH . 'core/');
define('MODX_MANAGER_PATH', MODX_BASE_PATH . 'manager/');
define('MODX_CONNECTORS_PATH', MODX_BASE_PATH . 'connectors/');
define('MODX_ASSETS_PATH', MODX_BASE_PATH . 'assets/');
define('MODX_CONFIG_KEY', 'config');
