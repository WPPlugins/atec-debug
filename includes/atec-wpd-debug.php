<?php
defined('ABSPATH') || exit;

use ATEC\CHECK;
use ATEC\FS;
use ATEC\TOOLS;

return function($una, $status, $debug_WP_, $custom_log, $debug_path)
{
	delete_option('atec_wpd_new_error');
	
	TOOLS::reg_inline_style('wpd_admin_bar', '#atec_wpd_admin_span { color: white !important; }');
	TOOLS::little_block_multi($una, 'Log file', ['update' => '#update Reload', 'delete'  => '#trash Delete'], 'Debug');

	echo
	'<div class="atec-btn-div">';
	
		foreach ($debug_WP_ as $key)
		{
			$disabled= $key== 'WP_DEBUG_LOG' && $custom_log;
			CHECK::checkbox_button_div($una, $key.'&set= '.(int)!$status[$key], '', str_replace('WP_', '', $key), $status[$key], $disabled);
		}

		if ((WP_DEBUG_LOG || $status['WP_DEBUG_LOG'] || $custom_log) && $una->action!== 'editLog') TOOLS::button($una, 'editLog', '', '#edit');
		TOOLS::button($una, 'default', '', 'Reset to default');

		echo
		'<div class="atec-row-right">';

			$desc =
				[ 'WP_DEBUG'=>'WP_DEBUG triggers the „debug” mode. Will show errors, notices, and warnings.',
				'WP_DEBUG_DISPLAY'=>'WP_DEBUG_DISPLAY controls whether debug messages are shown inside the HTML of pages.',
				'WP_DEBUG_LOG'=>'WP_DEBUG_LOG causes all errors to also be saved to a debug.log.'];
			$temp = '';
			foreach ($debug_WP_ as $key) $temp.= '<li class="small atec-m-0">'.$desc[$key].'</li>';
		
			TOOLS::help('Options',
				'All of these options are constants defined in the wp-config.php file.
				<ul>'. $temp . '</ul>
				Make sure to prevent file access to debug.log by adding this to your .htaccess file:<br>
				&lt;FilesMatch "debug.log"&gt;Require all denied&lt;/FilesMatch&gt;');
		
		echo	
		'</div>';

		if ($una->action=== 'editLog')
		{
			echo
			'<br><div>';
			TOOLS::form_header($una, 'saveLog');
			
				echo
				'<table>
				<tr>
					<td class="atec-left"><label for="custom_log">Log absolute path</label></td>
					<td><input size="45" type="text" placeholder="/var/www/html/debug.log" name="custom_log" value="', esc_url($debug_path), '"></td>
					<td>'; TOOLS::submit_button('', true); echo '</td>
				</tr>
				</table>';
				
			TOOLS::form_footer();
			echo
			'</div>';
		}
		else if ($custom_log!= '') echo '<br><div><p style="margin: -2px 0 5px 5px;"><strong>Custom log file:</strong> ',esc_html($debug_path), '</p></div>';
		
	echo
	'</div>';	//atec-btn-div

	if ($una->action_msg!== '') TOOLS::msg('info', $una->action_msg);

	if ($lastMod = FS::mtime($debug_path))
	{
		$date = new DateTime(); $date->setTimestamp($lastMod);
		echo '<h4 class="atec-fs-14">Last modified: ',esc_attr($date->format('Y-m-d H:i:s')), '</h4>';
	}

	TOOLS::lazy_require(__DIR__, 'atec-parse-debug.php', $debug_path);

}
?>