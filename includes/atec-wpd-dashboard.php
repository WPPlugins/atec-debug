<?php
defined('ABSPATH') || exit;

use ATEC\CPANEL;
use ATEC\CONFIG;
use ATEC\MEMORY;
use ATEC\TOOLS;

(function() {

	$una = TOOLS::una(__DIR__, 'Debug');
	CPANEL::instructions_load(__DIR__, $una);
	TOOLS::add_nav($una, true, ['#bug Debug', '#database Queries', '#scroll Includes']);
	TOOLS::add_nav($una, !is_multisite() || is_super_admin(), '#admin-settings wp-config');	// network-wide file
	TOOLS::add_nav($una, extension_loaded('xdebug'), '#bug Xdebug');

	if (is_null( $license_ok = TOOLS::page_header($una,1) )) return;

		MEMORY::memory_usage();

		CONFIG::init($una, $status, $memlimit, $debug_WP_, $custom_log, $debug_path);
		if ($una->nav !== 'Debug' && $una->action_msg !== '') TOOLS::msg('info', $una->action_msg);	// Debug tab shows it inside its panel

		switch ($una->nav)
		{
			case 'Debug':
				TOOLS::lazy_require(__DIR__, '/atec-wpd-debug.php', $una, $status, $debug_WP_, $custom_log, $debug_path, $license_ok);
				break;

			case 'Queries':
				if (TOOLS::pro_feature($una, '‘Queries’ enables SAVEQUERIES to capture and display all database queries on the last page called', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-queries-pro.php', 'ATEC_WPD\\Queries', $una, $status);
					break;

			case 'Includes':
				if (TOOLS::pro_feature($una, '‘Includes’ lists all php scripts included on current page', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-includes-pro.php', 'ATEC_WPD\\Includes', $una);
				break;

			case 'Xdebug':
				if (TOOLS::pro_feature($una, '‘Xdebug’ shows all information about the Xdebug extension', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-Xdebug-pro.php', 'ATEC_WPD\\Xdebug', $una);
				break;

			case 'wp_config':
				if (TOOLS::pro_feature($una, '‘WP-Config’ shows the content of the wordpress wp-config.php file', false, $license_ok))
					TOOLS::lazy_require(__DIR__, 'atec-wpd-wpconfig.php', $una);
				break;
		}

	TOOLS::page_footer();

})();
