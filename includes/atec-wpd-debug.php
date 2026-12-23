<?php
defined('ABSPATH') || exit;

use ATEC\CPANEL;
use ATEC\CHECK;
use ATEC\FS;
use ATEC\INIT;
use ATEC\TOOLS;

function atec_debug_mark_seen(?string $path = null): void
{
	$path = $path ?? FS::debug_path();
	$mtime = FS::mtime($path);
	update_option('atec_wpd_log_seen', $mtime !== false ? $mtime : time());
	// legacy, can be deleted in 3 month; 260529
	delete_option('atec_wpd_new_error');
	TOOLS::reg_inline_script('wpd_admin_bar_seen',
		'(s=document.querySelector("#wp-admin-bar-atec_wpd_admin_bar span"))&&(s.removeAttribute("style"),s.textContent="Debug");'
	);
}

return function($una, $status, $debug_WP_, $custom_log, $debug_path, $license_ok)
{
	atec_debug_mark_seen($debug_path);

	$settings = INIT::get_settings('wpd');
	switch ($una->action)
	{
		case 'beautify':
			$settings['beautify'] = TOOLS::clean_request_bool('set');
			INIT::update_settings('wpd', $settings);
			break;
	}

	$option = INIT::bool($settings['beautify'] ?? 0);

	CPANEL::cpanel_header($una, 'Log file', ['update' => '#update Reload', 'delete'  => '#trash Delete']);

	TOOLS::div('border-g');

		TOOLS::div('btn');

			foreach ($debug_WP_ as $key)
			{
				$disabled = $key === 'WP_DEBUG_LOG' && $custom_log;
				CHECK::checkbox_button_div($una, $key.'&set='.(int)!$status[$key], '', str_replace('WP_', '', $key), $status[$key], $disabled);
			}

			if ((WP_DEBUG_LOG || $status['WP_DEBUG_LOG'] || $custom_log) && $una->action !== 'editLog') {
				TOOLS::button($una, 'editLog', '', '#edit');
			}
			TOOLS::button($una, 'default', '', 'Reset to default');
			if ($license_ok) {
				CHECK::checkbox_button_div($una, 'beautify&set='.(int)!$option, '', 'Beautify log', $option, !$license_ok, $license_ok);
			}

			$desc =
				[ 'WP_DEBUG'=>'WP_DEBUG triggers debug mode. With atec Debug, notices and deprecations are filtered from the log (warnings and errors remain).',
				'WP_DEBUG_DISPLAY'=>'WP_DEBUG_DISPLAY controls whether debug messages are shown inside the HTML of pages.',
				'WP_DEBUG_LOG'=>'WP_DEBUG_LOG saves remaining messages to an unguessable file in wp-content (atec-debug-….log, derived from AUTH_KEY).'];
			$temp = '';
			foreach ($debug_WP_ as $key) $temp.= '<li class="small atec-m-0">'.$desc[$key].'</li>';

			TOOLS::help('Options',
				'All of these options are constants defined in the wp-config.php file.
				<ul>'. $temp . '</ul>
				The default log path is not debug.log — it uses a filename only your site can derive from AUTH_KEY.');

			if ($status['WP_DEBUG_LOG'] && $debug_path !== '' && $una->action !== 'editLog')
			{
				$log_help = ($custom_log ? '<strong>Custom log file</strong>' : '<strong>Secure log file</strong> (derived from AUTH_KEY)')
					. '<br><code style="word-break:break-all;">' . esc_html($debug_path) . '</code>';
				TOOLS::help('Log path', $log_help);
			}

		TOOLS::div(-1);

		if ($una->action === 'editLog')
		{
			echo
			'<br>
			<div>';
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
			echo '</div>';
		}

		if ($una->action_msg !== '') TOOLS::msg('info', $una->action_msg);

		if ($lastMod = FS::mtime($debug_path))
		{
			$date = new DateTime();
			$date->setTimestamp($lastMod);
			echo '<h4 class="atec-fs-14">Last modified: ', esc_attr($date->format('Y-m-d H:i:s')), '</h4>';
		}

		TOOLS::lazy_require(__DIR__, 'atec-parse-debug.php', $debug_path, $option);

	TOOLS::div(-1);
};
