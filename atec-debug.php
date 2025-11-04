<?php
/**
* Plugin Name:  atec Debug
* Plugin URI: https://atecplugins.com/
* Description: Essential toolbox to debug a WordPress installation.
* Version: 1.2.26
* Requires at least: 4.9
* Tested up to: 6.8
* Tested up to PHP: 8.4.12
* Requires PHP: 7.4
* Requires CP: 1.7
* Premium URI: https://atecplugins.com
* Author: Chris Ahrweiler ℅ atecplugins.com
* Author URI: https://atec-systems.com/
* License: GPL2
* License URI:  https://www.gnu.org/licenses/gpl-2.0.html
*/

defined('ABSPATH') || exit;
if (!defined('ATEC_LOADER')) require __DIR__ . '/includes/ATEC/LOADER.php';

use ATEC\INIT;

INIT::set_version('wpd', '1.2.26');

if (INIT::is_real_admin()) 
{
	INIT::register_activation_deactivation_hook(__FILE__, -1);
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
					$is_new = get_option('atec_wpd_new_error',false);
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
		
		if (WP_DEBUG && WP_DEBUG_LOG) 
		{ add_action('wp_error_added', function() { update_option('atec_wpd_new_error', true); }, 10, 2); };
		
		if (strpos(INIT::query(), 'atec_wpd&action=admin_bar') !== false) INIT::set_admin_bar_option('wpd');

	});
}

// Silence the "Translation loading ... triggered too early" noise.
add_filter('doing_it_wrong_trigger_error',
	function ( $trigger, $function, $message, $version ) {
		// Only silence this specific translation warning.
		if ( false !== strpos( $message, 'Translation loading for the' ) ) return false; // don't trigger PHP notice
		return $trigger;
	}, 10, 4);
?>