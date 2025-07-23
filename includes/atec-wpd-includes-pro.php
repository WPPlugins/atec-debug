<?php
namespace ATEC_WPD;
defined('ABSPATH') || exit;

use ATEC\ALIAS;
use ATEC\TOOLS;

final class Includes {

public static function init()
{

	TOOLS::little_block('All included .php files');
	TOOLS::reg_inline_style('', '.right { text-align: right !important; white-space: nowrap !important; }');

	$included_files = get_included_files();
	$abspath= ABSPATH;
	if (!(DIRECTORY_SEPARATOR== '/')) $abspath= str_replace('/', '\\', $abspath);

	TOOLS::table_header(['#', 'Filename', 'Size']);
		foreach ($included_files as $index => $filename)
			ALIAS::tr([$index+1, str_replace($abspath, '', $filename), TOOLS::size_format(@filesize($filename))]);
	TOOLS::table_footer();

}

}
?>