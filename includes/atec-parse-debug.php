<?php
defined('ABSPATH') || exit;

use ATEC\FS;
use ATEC\TOOLS;

return function($debug_path=null)
{
	if (!$debug_path) $debug_path = FS::debug_path();

	$size = FS::size($debug_path);
	if ($size!==false && $size>0)
	{
		if (FS::size($debug_path)>50000000) TOOLS::msg(false, 'The debug.log file exceeds 5MB - skipped. Please delete the log');
		else
		{
			$home		= preg_replace('/\//', '\/',get_home_path());
			$lines 		= FS::get_array($debug_path);

			$entries = [];
			foreach ($lines as $line)
			{
				if (str_contains($line,'brizy')) continue;
				if (str_contains($line,'_load_textdomain_just_in_time')) continue;
				$clean 	= preg_replace('/^\[[^\]]+\]\s*/', '', $line); // Strip timestamp
				$clean 	= str_replace(['PHP Parse error:', 'PHP Fatal error:', 'PHP Warning:'],['Parse:', 'Fatal:', 'Warning:'], $clean);
				$clean = preg_replace('/email_sent_already\s*\|\s*A recovery link was already sent .*? Please wait .*? before requesting a new email\./i', 'email_sent_already | Recovery link already sent.', $clean);
				if (str_contains($clean, 'support/forums')) $clean = 'WPD: internal_server_error | Critical error. Check admin email or wordpress.org support.';
				$clean	= preg_replace('/'.$home.'/', './', $clean);
				$clean = preg_replace('/\s+/', ' ', $clean);
				$clean = trim($clean);

				$hash = md5($clean);
				if (!isset($entries[$hash])) { $entries[$hash] = ['count' => 1, 'example' => $clean]; }
				else { $entries[$hash]['count']++; }
			}

			$output = [];
			foreach ($entries as $entry)
			{
				$prefix = $entry['count'] > 1 ? "[{$entry['count']}×] " : '';
				$output[] = $prefix . $entry['example'];
			}

			echo
			'<div class="atec-code" id="debug">';
			
				foreach ($output as $line)
				{
					$class = match (true) {
						TOOLS::stri_contains($line, 'Fatal'), 
						TOOLS::stri_contains($line, 'Exeception') => 'wpd-error',
						TOOLS::stri_contains($line, 'Critical') => 'wpd-error',
						TOOLS::stri_contains($line, 'Warning') => 'wpd-warning',
						TOOLS::stri_contains($line, 'Deprecated') => 'wpd-deprecated',
						default => ''
					};
					echo '<div'.($class ? ' class="'.esc_attr($class).'"' : '').'>'.esc_html($line).'</div>';
				}
				
				if (empty($output)) TOOLS::p('Log file is empty');

			echo
			'</div>';
			
			TOOLS::reg_inline_style('wpd_parseDebug','
				.wpd-error { color: rgb(220, 0, 0); }
				.wpd-warning { color: rgb(200, 80, 0); }
				.wpd-deprecated { color: darkgrey; }
			');
		}
	}
	else TOOLS::msg('info', 'No debug data');

}
?>