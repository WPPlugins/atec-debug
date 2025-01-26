<?php
if (!defined( 'ABSPATH' )) { exit; }
if (!defined('ATEC_TOOLS_INC')) @require(__DIR__.'/atec-tools.php');	

add_action( 'admin_enqueue_scripts', function() 
{ 
	atec_reg_style('atec',__DIR__,'atec-style.min.css','1.0.007');

	global $atec_active_slug;
	if ($atec_active_slug!=='atec_group')
	{
		atec_reg_style('atec_check',__DIR__,'atec-check.min.css','1.0.003');
		atec_reg_script('atec_check',__DIR__,'atec-check.min.js','1.0.003');
		atec_reg_script('atec_debug',__DIR__,'atec-debug.min.js','1.0.1'); 	
	}
});

if ($atec_active_slug!=='atec_group') 
{ 
	wp_cache_set('atec_wpd_version','1.1.24');
	function atec_wpd(): void { @require(__DIR__.'/atec-wpd-dashboard.php'); } 
}
?>
