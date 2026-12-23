<?php
defined('ABSPATH') || exit;

use ATEC\CONFIG;

if (defined('WP_DEBUG') && WP_DEBUG) {
	CONFIG::install_mu_reporting();
}
