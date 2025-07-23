<?php
namespace ATEC_WPD;
defined('ABSPATH') || exit;

use ATEC\ALIAS;
use ATEC\TOOLS;

final class Cron {

private static function offset2Str($tzOffset): string { return ($tzOffset>0?'+' : '').$tzOffset; }

private static function format_seconds_to_duration($seconds)
{
	if ($seconds >= 86400) return floor($seconds / 86400) . ' d';
	elseif ($seconds >= 3600) return floor($seconds / 3600) . ' h';
	elseif ($seconds >= 60) return floor($seconds / 60) . ' m';
	else return $seconds . ' s';
}

public static function init($una)
{

	TOOLS::div('g-70-30');
	
			TOOLS::div('border', 'Cron - scheduled events');

				if ($una->id!=='')
				{
					switch ($una->action)
					{
						case 'delete':
							\ATEC\CRON::clear($una->id);
							break;
							
						case 'run':
							$result = \ATEC\CRON::run($una->id);
							TOOLS::badge(!is_wp_error($result), 'Running hook ‘'.$una->id.'’#succeeded', 'failed');
							break;
					}
				}

				$tzOffset			= intval(get_option('gmt_offset',0));
				$now				= new \DateTime('', new \DateTimeZone('UTC'));
				$now				= $now->modify(self::offset2Str($tzOffset).' hour');
				$nowUTC			= new \DateTime('', new \DateTimeZone('UTC'));
				$tz_offset_sec	= $tzOffset*3600;
				
				$c = 0;
				$crons = _get_cron_array();
				
				TOOLS::table_header(['#', 'Hook', 'Date', 'Time', 'Countdown', 'Schedule', 'Interval&nbsp;(s)', '2@Actions']);
				
					foreach ( $crons as $cron )
					{
						foreach ( array_keys($cron) as $job )
						{
							if ($job !== 'action_scheduler_run_queue')
							{
								$c++;
								$key		= array_keys($cron[$job])[0];
								$event	= \ATEC\CRON::get($job);
								if (isset($event->timestamp))
								{
									$nextUTC	= date_create();
									date_timestamp_set($nextUTC, $event->timestamp);
									$next	= date_create();
									date_timestamp_set($next, ($event->timestamp) + $tz_offset_sec);
						
									$seconds_diff	= $event->timestamp - time();
									$is_missed		= ($seconds_diff < 0);
						
									$display_diff = self::format_seconds_to_duration($seconds_diff);
									if ($is_missed) $display_diff = '-'.$display_diff;		
								}
								else
								{
									$next				= '';
									$display_diff		= '';
									$is_missed		= false;
								}
						
								echo 
								'<tr>';
									ALIAS::td($c);
									ALIAS::td($event->hook ?? '', 'atec-anywrap ' . (str_contains($event->hook ?? '', 'atec_') ? 'atec-blue' : ''));
									ALIAS::td($next !== '' ? date_format($next, "Y-m-d") : '', 'atec-right');
									ALIAS::td($next !== '' ? esc_attr(date_format($next, "H:i")) : '', 'atec-right');
									
									$class = 'atec-right' . ($is_missed ? ' atec-red' : '');
									ALIAS::td($display_diff, $class);
									
									ALIAS::td($event->schedule ?? '');
									ALIAS::td($event->interval ?? '', 'atec-right');
									
									if (($event->hook ?? '') !== '' && ($event->schedule ?? '') !== '') 
									{
										TOOLS::dash_button_td($una, 'run', 'Cron', 'controls-play', true, $event->hook);
									}
									else
									{
										ALIAS::td();
									}
									
									TOOLS::dash_button_td($una, 'delete', 'Cron', 'trash', true, $event->hook ?? '');
								echo '</tr>';
							}
						}
					}
				
				TOOLS::table_footer();
					
				TOOLS::p_bold('Current time', date_format($now,"Y-m-d H:i"));
					
			TOOLS::div(-1);
		
		TOOLS::div(0);
			
			TOOLS::div('border', 'Cron - schedules');

				TOOLS::table_header(['#', 'Schedule', 'Interval', 'Display']);
				$c = 0;
				$scheds = wp_get_schedules();
				foreach ( $scheds as $key => $value )
				{
					$tr = array_merge([++$c, $key], $value);
					ALIAS::tr($tr);
				}
				TOOLS::table_footer();
	
	TOOLS::div(-4);
		
}

}
?>