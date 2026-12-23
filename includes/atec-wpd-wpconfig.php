<?php
defined('ABSPATH') || exit;

use ATEC\CPANEL;
use ATEC\CONFIG;
use ATEC\TOOLS;

return function($una) {

	CPANEL::cpanel_header($una, 'wp-config.php');

	TOOLS::div('border-g');

		$path = CONFIG::path();
		if ($path) {
			echo '<p class="atec-fs-14 atec-mb-10"><strong>Path:</strong> ', esc_html($path), '</p>';
		}

		CONFIG::render(false);

	TOOLS::div(-1);
};
