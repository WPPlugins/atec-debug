<?php
/**
* Plugin Name:  atec Debug
* Plugin URI: https://atecplugins.com/
* Description: Essential toolbox to debug a WordPress installation.
* Version: 1.2.41
* Requires at least: 4.9
* Tested up to: 7.2
* Requires CP: 1.7
* Requires PHP: 7.4
* Tested up to PHP: 8.5
* Premium URI:  https://atecplugins.com
* Author: Chris Ahrweiler ℅ atecplugins.com
* Author URI: https://atec-systems.com/
* License: GPL2
* License URI:  https://www.gnu.org/licenses/gpl-2.0.html
*/

defined('ABSPATH') || exit;
defined('ATEC_LOADER') || require __DIR__ . '/includes/ATEC/LOADER.php';

use ATEC\INIT;

INIT::set_version('wpd', '1.2.41');

if (INIT::is_real_admin()) 
{
	INIT::register_activation_deactivation_hook(__FILE__, 1, 1, 'wpd');
	add_action('admin_menu', fn() => INIT::menu(__DIR__, 'wpd', 'Debug'));
	add_action('admin_init', function () 
	{
		if (!INIT::current_user_can('admin')) return;
		
		if (INIT::admin_bar_option('wpd')) 
		{
			add_action('admin_bar_menu', function($wp_admin_bar) 
			{
				\ATEC\MEMORY::admin_bar_memory($wp_admin_bar); 
			
				if (WP_DEBUG) 
				{
					$is_new = false;
					if (defined('WP_DEBUG_LOG') && WP_DEBUG_LOG)
					{
						$mtime = \ATEC\FS::mtime(\ATEC\FS::debug_path());
						if ($mtime !== false) $is_new = $mtime > (int) get_option('atec_wpd_log_seen', 0);
					}
					$title = '<span '.($is_new ? 'style="color:lightcoral;"' : '').'>' . esc_attr($is_new ? 'Errors' : 'Debug'). '</span>';
					INIT::admin_bar($wp_admin_bar, 'wpd', '', '', '', $title, true);
				}
			
				if (defined('SAVEQUERIES') && SAVEQUERIES) 
				{
					$title = '<span style="color:lightcoral;">QUERIES</span>#SAVEQUERIES is enabled!';
					INIT::admin_bar($wp_admin_bar, 'wpd', '', 'Queries', 'queries', $title, true);
				}
				
			}, 999);
		}
		
		if (strpos(INIT::query(), 'atec_wpd&action=admin_bar') !== false) INIT::set_admin_bar_option('wpd');

	});
}
?>