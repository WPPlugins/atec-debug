<?php
	if (!defined('ABSPATH')) { exit(); }
	wp_cache_delete('atec_wpd_version');
	wp_cache_delete('atec_wpd_debug_size');

	global $wp_filesystem; WP_Filesystem();
	if (WP_DEBUG)
	{
		$atec_wpd_log_filename='atec-wpd-debug-log.php';
		$MU_wpd_log_path=WPMU_PLUGIN_DIR.'/@'.$atec_wpd_log_filename;
		@$wp_filesystem->delete($MU_wpd_log_path);
	}
	$wp_filesystem->delete(ABSPATH.'/wp-config.atec-debug-bck.php');
?>