<?php
if (!defined( 'ABSPATH' )) { exit; }
if (!defined('ATEC_TOOLS_INC')) @require_once(__DIR__.'/atec-tools.php');	

add_action( 'admin_enqueue_scripts', function() 
{ 
	atec_reg_style('atec',__DIR__,'atec-style.min.css','1.0.004');

	global $atec_active_slug;
	if ($atec_active_slug!=='atec_group')
	{
		atec_reg_style('atec_check',__DIR__,'atec-check.min.css','1.0.002');
		atec_reg_script('atec_check',__DIR__,'atec-check.min.js','1.0.002');
		atec_reg_script('atec_debug',__DIR__,'atec-debug.min.js','1.0.1'); 	
	}
});

if ($atec_active_slug!=='atec_group') { 	function atec_wpd(): void { if (!function_exists('atec_check_admin_bar') || !atec_check_admin_bar()) @require_once(__DIR__.'/atec-wpd-dashboard.php'); } }
?>
