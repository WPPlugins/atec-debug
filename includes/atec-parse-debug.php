<?php
defined('ABSPATH') || exit;

use ATEC\FS;
use ATEC\TOOLS;

return function($debug_path=null, $beautify=false)
{
	if (!$debug_path) $debug_path = FS::debug_path();

	$size = FS::size($debug_path);
	if ($size!==false && $size>0)
	{
		if (FS::size($debug_path)>50000000) TOOLS::msg(false, 'The debug.log file exceeds 5MB - skipped. Please delete the log');
		else
		{
			
			echo
			'<div class="atec-code" id="debug">';
			
				if ($beautify)
				{
					$home		= preg_replace('/\//', '\/',get_home_path());
					$lines 		= FS::get_array($debug_path);
					$entries = [];
					$skipped = false;
					foreach ($lines as $line)
					{
						if (str_contains($line,'brizy')) { $skipped=true; continue; }
						if (str_contains($line,'_load_textdomain_just_in_time')) { $skipped=true; continue; };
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
					
					foreach ($output as $line)
					{					
						$class = '';
						if (TOOLS::stri_contains($line, 'Fatal') || TOOLS::stri_contains($line, 'Exception')) { $class = 'wpd-error'; } 
						elseif (TOOLS::stri_contains($line, 'Critical')) { $class = 'wpd-error'; } 
						elseif (TOOLS::stri_contains($line, 'Warning')) { $class = 'wpd-warning'; } 
						elseif (TOOLS::stri_contains($line, 'Deprecated')) { $class = 'wpd-deprecated'; }

						echo '<div'.($class ? ' class="'.esc_attr($class).'"' : '').'>'.esc_html($line).'</div>';
					}
					
					if (empty($output)) 
					{
						if ($skipped) TOOLS::p('Some log entries where filtered; nothing left');
						else TOOLS::p('Log file is empty');
					}
					else
					{
						TOOLS::reg_inline_style('wpd_parseDebug','
							.wpd-error { color: rgb(220, 0, 0); }
							.wpd-warning { color: rgb(200, 80, 0); }
							.wpd-deprecated { color: darkgrey; }
						');
					}
				}
				else echo esc_html(FS::get($debug_path));
	
			TOOLS::div(-1);	

		}
	}
	else TOOLS::msg('info', 'No debug data');

}
?>