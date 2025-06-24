<?php
defined('ABSPATH') || exit;

use ATEC\INIT;
use ATEC\TOOLS;

if (str_contains(INIT::query(), 'wp_config'))
{
	add_action( 'admin_enqueue_scripts', function()
	{
		TOOLS::reg_style('prism',__DIR__, 'prism.min.css', '1.30.0');
		TOOLS::reg_script('prism',__DIR__, 'prism.min.js', '1.30.0');
	});

}
?>