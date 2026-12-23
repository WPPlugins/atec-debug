<?php
defined('ABSPATH') || exit;

use ATEC\TOOLS;

/** Tab-keyed Instructions renderers — keys must match $una->nav. */
return [
	'Debug' => static function () {

		TOOLS::div('box',
			'Toggle <code>wp-config.php</code> debug constants, view the log in admin, and reload or clear it — without editing files by hand.'
		);

		TOOLS::ul('Debug constants', [
			'<strong>DEBUG</strong> — enables debug mode; atec Debug filters notices and deprecations from the log (warnings and errors remain).',
			'<strong>DISPLAY</strong> — shows debug messages in page HTML (avoid on production).',
			'<strong>LOG</strong> — writes to a secure file in <code>wp-content</code> (<code>atec-debug-….log</code>, derived from <code>AUTH_KEY</code>), not <code>debug.log</code>.',
		]);

		TOOLS::ul('Log file', [
			'<strong>Reload</strong> refreshes the viewer; <strong>Delete</strong> empties the log file.',
			'<strong>Reset to default</strong> turns all debug flags off.',
			'Use the edit button to set a custom absolute log path (disables the secure default toggle).',
			'<strong>Beautify log</strong> (Pro) deduplicates lines and hides noisy plugin paths.',
		]);

		TOOLS::ul('Tips', [
			'The admin bar badge reflects new log activity since you last opened this tab.',
			'Other tabs: <strong>Queries</strong>, <strong>Includes</strong>, <strong>wp-config</strong>, and <strong>Xdebug</strong> (Pro).',
		]);

		TOOLS::div(-1);
	},

	'Queries' => static function () {

		TOOLS::div('box',
			'Lists every database query from the <strong>last page load</strong> in this admin session — enable <code>SAVEQUERIES</code> first.'
		);

		TOOLS::ul('How to use', [
			'Toggle <strong>SAVEQUERIES</strong> — WordPress writes queries to <code>$wpdb->queries</code> for the next request.',
			'Load any front-end or admin page, then return here and click <strong>Reload</strong>.',
			'Rows are sorted slowest first; the footer shows total query time.',
		]);

		TOOLS::ul('Tips', [
			'Leave SAVEQUERIES off on production — it adds memory overhead on every request.',
			'Stack trace column shows which hooks ran the query (trimmed for readability).',
		]);

		TOOLS::div(-1);
	},

	'Includes' => static function () {

		TOOLS::div('box',
			'Every PHP file loaded to render <strong>this admin page</strong> — useful for tracing unexpected includes.'
		);

		TOOLS::ul('About this view', [
			'Paths are shown relative to the WordPress root (<code>ABSPATH</code>).',
			'File sizes help spot heavy autoloaded libraries.',
		]);

		TOOLS::ul('Tips', [
			'Reload after visiting a front-end URL to compare theme vs. admin includes.',
			'Large plugin stacks often show duplicate bootstrap files — check load order if debugging conflicts.',
		]);

		TOOLS::div(-1);
	},

	'Xdebug' => static function () {

		TOOLS::div('box',
			'Native <code>xdebug_info()</code> output — mode, develop settings, and loaded configuration.'
		);

		TOOLS::ul('About this view', [
			'Tab appears only when the Xdebug PHP extension is loaded.',
			'Green/red highlights show enabled vs. disabled modes.',
		]);

		TOOLS::ul('Tips', [
			'Use with step debugging or profiling configured in <code>php.ini</code> — this tab does not change Xdebug settings.',
			'Docs column is hidden for a cleaner layout.',
		]);

		TOOLS::div(-1);
	},

	'wp_config' => static function () {

		TOOLS::div('box',
			'Read-only view of your <code>wp-config.php</code> — parsed for readability. Toggle common constants on the <strong>Debug</strong> tab.'
		);

		TOOLS::ul('About this view', [
			'Long docblocks are collapsed to a single comment line.',
			'Database credentials and salts are visible here — treat this screen as sensitive.',
		]);

		TOOLS::ul('Tips', [
			'If the file cannot be read, check file permissions on the server.',
			'Use the <strong>Debug</strong> tab to toggle <code>WP_DEBUG</code>, logging, and related constants safely.',
			'Manual FTP edits still apply — reload this tab to see them.',
		]);

		TOOLS::div(-1);
	},
];
