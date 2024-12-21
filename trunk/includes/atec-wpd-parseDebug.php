<?php
if (!defined( 'ABSPATH' )) { exit; }

class ATEC_wpd_parseDebug { function __construct($customLog, $debugPath, $url, $nonce) {		

global $wp_filesystem; WP_Filesystem();
atec_little_block_with_info('Log file',[],'',array('update','delete'),$url,$nonce);

if ($lastMod=($wp_filesystem->exists($debugPath))?$wp_filesystem->mtime($debugPath):false)
{
	$date = new DateTime(); $date->setTimestamp($lastMod);
	echo '<h4>Last modified: ',esc_attr($date->format('Y-m-d h:m:s')),'</h4>';
}

if ($wp_filesystem->exists($debugPath)) 
{
	if ($wp_filesystem->size($debugPath)>50000000) atec_error_msg('The debug.log file exceeds 5MB - skipped. Please delete the log');
	else
	{ 
		$debug 	= $wp_filesystem->get_contents($debugPath);
		$debug		= strtr($debug,['PHP Parse error:  '=>'', 'PHP Fatal error:  '=>'', 'PHP Warning:  '=>'Error: ']);
		$home		= preg_replace('/\//','\/',get_home_path());
		$debug		= preg_replace('/'.$home.'/', './', $debug);
		
		echo '<div class="atec-code" id="debug" style="display:none; font-size: 1em; line-height: 1.6em;">',esc_html($debug),'</div>';
		atec_reg_inline_script('wpd_parseDebug', 'parseDebug();', true);
	}
}
else atec_info_msg('No debug file');

}}
?>