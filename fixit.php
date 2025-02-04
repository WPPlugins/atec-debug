<?php
if (!defined('ABSPATH')) { exit(); }
/**
* Fixit: 1.1.25 | CRITICAL, wp-config*.txt
* Fixit: 1.1.29 | CRITICAL, delete @atec-wpd-debug-log.php
*/

if (!function_exists('get_file_description')) @require(ABSPATH.'/wp-admin/includes/file.php'); 
global $wp_filesystem; 	WP_Filesystem();
$wp_filesystem->delete(ABSPATH.'/wp-config.php.atec-debug-bck.txt');
$wp_filesystem->delete(WPMU_PLUGIN_DIR.'/@atec-wpd-debug-log.php');
?>