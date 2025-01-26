<?php
	if (!defined('ABSPATH')) die;
	wp_cache_delete('atec_wpd_version');
	wp_cache_delete('atec_wpd_debug_size');
	
	if (WP_DEBUG)
	{
		$atec_wpd_log_filename='atec-wpd-debug-log.php';
		$MU_wpd_log_path=WPMU_PLUGIN_DIR.'/@'.$atec_wpd_log_filename;
		global $wp_filesystem; 	WP_Filesystem();
		@$wp_filesystem->delete($MU_wpd_log_path);
	}
?>