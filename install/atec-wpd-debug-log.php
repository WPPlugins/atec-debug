<?php
if (! defined('ABSPATH') ) { die('Forbidden'); }

/**
* Plugin Name: atec Debug Log
* Plugin URI: https://atecplugins.com/
* Description: Customize logging.
* Author: Chris Ahrweiler ℅ atecplugins.com
* Author URI: https://atec-systems.com/
* License: GPL2
* License URI:  https://www.gnu.org/licenses/gpl-2.0.html
* Text Domain:  atec-debug-log
*/

// @codingStandardsIgnoreStart
// Speed up things without WP_Filesystem
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_USER_DEPRECATED);
// @codingStandardsIgnoreEnd
?>

