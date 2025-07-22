<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {	exit; }
if (!defined('ATEC_LOADER')) require __DIR__ . '/includes/ATEC/LOADER.php';

delete_option('atec_wpd_new_error');

\ATEC\INIT::set_admin_bar_option('wpd', true);	// this will delete the setting
\ATEC\FS::unlink(ABSPATH.'/wp-config.atec-debug-bck.php');
?>