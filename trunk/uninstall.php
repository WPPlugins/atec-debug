<?php
defined('ABSPATH') || exit;
if (!defined('ATEC_LOADER')) require __DIR__ . '/includes/ATEC/LOADER.php';

delete_option('atec_wpd_new_error');

\ATEC\INIT::set_admin_bar_option('wpd');	// this will delete the setting
\ATEC\FS::unlink(ABSPATH.'/wp-config.atec-debug-bck.php');
?>