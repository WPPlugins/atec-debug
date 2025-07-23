<?php
namespace ATEC_WPD;
defined('ABSPATH') || exit;

use ATEC\TOOLS;

final class Xdebug {

public static function init()
{

	TOOLS::little_block('Xdebug version: '.esc_attr(phpversion('xdebug')));
	TOOLS::reg_inline_style('wpd_xdebug', 'TABLE:first-child, TABLE:nth-child(2) TH:nth-child(3), TABLE:nth-child(2) TD:nth-child(3), TABLE:last-child TH:nth-child(4), TABLE:last-child TD:nth-child(4), TD.d { display: none; }');

	if (!function_exists('xdebug_info')) TOOLS::msg(false, 'Xdebug_info is not available');
	else
	{
		ob_start();
			xdebug_info();
		$xdebug = ob_get_clean();
		
		$xdebug = preg_replace('#<style type="text\/css">(.*)</style>#s', '', $xdebug);
		$xdebug = str_replace(['<table>', 'class="e"'], ['<table class="atec-table atec-table-tiny atec-table-td-bold-first atec-mb-20">', 'class="e atec-nowrap"'], $xdebug);
		$xdebug = preg_replace('#(not enabled)#', '<span style="color:#f00">$1</span>', $xdebug);
		$xdebug = preg_replace('#(On|enabled|active)#', '<span style="color:#090">$1</span>', $xdebug);
		$xdebug = preg_replace('#(Off|disabled)#', '<span style="color:#f00">$1</span>', $xdebug);
		$xdebug = preg_replace('#<img([^>.]*)>#s', '', $xdebug);

		echo '<div id="xdebug" style="display:none;">', esc_html($xdebug), '</div>';
		
		TOOLS::reg_inline_script('wpd_xdebug',
			"const xdebug = jQuery('#xdebug');
			let html = xdebug.html();
			const search = [ '&lt;', '&gt;', '&quot;', '&#039;', '&amp;', '<th>Docs</th>' ];
			const replace = [ '<', '>', '\"', \"'\", '&', '' ];
			for (let i = 0; i < search.length; i++) 
			{
				html = html.replaceAll(search[i], replace[i]);
			}
			xdebug.html(html).show();",
			true
		);

	}

}

}
?>