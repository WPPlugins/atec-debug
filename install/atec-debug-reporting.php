<?php
/**
 * Plugin Name: atec Debug Reporting
 * Description: Applies ATEC_WP_DEBUG_REPORTING after wp_debug_mode(). Managed by atec Debug.
 * Version: 1.2.36
 */

defined('ABSPATH') || exit;

if (!defined('WP_DEBUG') || !WP_DEBUG) {
	return;
}

$level = defined('ATEC_WP_DEBUG_REPORTING')
	? (int) constant('ATEC_WP_DEBUG_REPORTING')
	: (E_ALL & ~E_NOTICE & ~E_USER_NOTICE & ~E_DEPRECATED & ~E_USER_DEPRECATED);

error_reporting($level);
