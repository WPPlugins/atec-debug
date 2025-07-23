<?php
namespace ATEC_WPD;
defined('ABSPATH') || exit;

use ATEC\ALIAS;
use ATEC\CHECK;
use ATEC\TOOLS;

final class Queries {

public static function init($una, $status)
{

	$key = 'SAVEQUERIES';
	TOOLS::little_block_multi($una, 'DB Queries', ['update' => '#update'], 'Queries');

	echo
	'<div class="atec-btn-div">';
		CHECK::checkbox_button_div($una, $key.'&set='.(int)!$status[$key], 'Queries', $key, $status[$key]);
		TOOLS::p_info('Queries will only be recorded if SAVEQUERIES is turned on', 'atec-m-0 atec-ml-5 atec-dilb'); 
	echo
	'</div>';

	TOOLS::table_header(['#', 'Time', 'Query']);

		global $wpdb; $c=0; $total=0;
		$queries= $wpdb->queries;

		if (!empty($queries))
		{
			usort($queries, fn($a, $b) => $b[1] <=> $a[1]);

			foreach($queries as $query)
			{
				$sql=preg_replace('/([\n|\t|\s]+)/', ' ', $query[0]);
				$str=preg_replace('/require(_once)?\(.*\),/', '', $query[2]);
				$str=trim(str_replace(['WP_Hook->apply_filters, ', 'WP_Hook->do_action, '], '', $str));
				$c++;
				$total+= $query[1];
				ALIAS::tr([$c, round($query[1]*1000,2).' <small>ms</small>', $sql.'<hr class="atec-mt-5 atec-mb-5">'.$str]);
			}
		}
		ALIAS::tr([$c, round($total*1000,2).' <small>ms</small>'], '', 'bold');

	TOOLS::table_footer();

}

}
?>