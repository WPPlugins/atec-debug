<?php
defined('ABSPATH') || exit;

use ATEC\MEMORY;
use ATEC\TOOLS;

(function() {
	
	$una = TOOLS::una(__DIR__, 'Debug');
	TOOLS::add_nav($una, true, ['#bug Debug', '#database Queries', '#hourglass Cron', '#scroll Includes', '#admin-settings wp-config']);
	TOOLS::add_nav($una, extension_loaded('xdebug'), '#bug Xdebug');

	if (is_null( $license_ok = TOOLS::page_header($una,1) )) return;

		MEMORY::memory_usage();

		require __DIR__.'/atec-edit-WP-config.php';
		\ATEC_WP_CONFIG\Edit::init($una, $status, $memlimit, $debug_WP_, $custom_log, $debug_path);
		
		switch ($una->nav)
		{
			case 'Debug': 
				TOOLS::lazy_require(__DIR__, '/atec-wpd-debug.php', $una, $status, $debug_WP_, $custom_log, $debug_path); 
				break;
				
			case 'Queries':
				if (TOOLS::pro_feature($una, '„Queries“ enables SAVEQUERIES to capture and display all database queries on the last page called', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-queries-pro.php', 'ATEC_WPD\\Queries', $una, $status);
					break;
					
			case 'Cron':
				if (TOOLS::pro_feature($una, '”Cron“ lists all cron jobs with the option to selective delete', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-cron-pro.php', 'ATEC_WPD\\Cron', $una);
					break;
					
			case 'Includes':
				if (TOOLS::pro_feature($una, '„Included“ lists all php scripts included on current page', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-includes-pro.php', 'ATEC_WPD\\Includes');
				break;
				
			case 'Xdebug':
				if (TOOLS::pro_feature($una, '„Xdebug“ shows all information about the Xdebug extension', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-wpd-Xdebug-pro.php', 'ATEC_WPD\\Xdebug');
				break;
				
			case 'wp_config':
				if (TOOLS::pro_feature($una, '„WP-Config“ shows the content of the wordpress wp-config.php file', false, $license_ok))
					TOOLS::lazy_require_class(__DIR__, 'atec-parse-WP-config-pro.php', '\ATEC_WP_CONFIG\\Render', true);
				break;
		}

	TOOLS::page_footer();

})();
?>