<?php
if (!defined('ABSPATH')) { exit(); }

(function() {
	if (!function_exists('atec_header')) @require(__DIR__.'/atec-tools.php');
	atec_integrity_check(__DIR__);
})();
?>