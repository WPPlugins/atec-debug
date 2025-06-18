<?php
namespace ATEC_WP_CONFIG;
defined('ABSPATH') || exit;

use ATEC\FS;
use ATEC\TOOLS;

final class Edit {

/**
 * Adjust, add, or remove a define() or error_reporting() line in wp-config.php content.
 *
 * @param string $name Define name (e.g., WP_DEBUG, WP_MEMORY_LIMIT, WP_ERROR for error_reporting)
 * @param mixed  $value Boolean true/false, or string for custom path/memory limit
 * @return void (modifies self::$wp_config_content directly)
 */
private static function adjust_wp_config(string $name, $value): void
{
	$lines = preg_split('/\R/', self::$wp_config_content);
	$newLines = [];
	$modified = false;

	if (is_string($value))
	{
		if (strtolower($value) === 'true') { $value = true; }
		elseif (strtolower($value) === 'false') { $value = false; }
	}

	$isErrorReporting = ($name === 'WP_ERROR');
	$defineName = $isErrorReporting ? null : $name;
	$definePattern = $isErrorReporting
		? '/^\s*error_reporting\(/i'
		: '/^\s*define\(\s*[\'"]' . preg_quote($defineName, '/') . '[\'"]\s*,.*?\);.*$/';

	$atecLines = [];
	$insertAt = null;
	$skipNext = false;

	foreach ($lines as $i => $line)
	{
		$trimmed = trim($line);

		// Remove old-style 2-line format
		if (preg_match('/\/\* Added by atec-debug \*\//i', $trimmed))
		{
			if (isset($lines[$i + 1]) && preg_match($definePattern, trim($lines[$i + 1])))
			{
				$modified = true;
				$skipNext = true;
				continue;
			}
		}

		if ($skipNext) { $skipNext = false; continue; }

		// Remove exact match for current define
		if (preg_match($definePattern, $trimmed)) { $modified = true; continue; }

		// Track insertion point
		if (preg_match('/^\s*\/\*\s*Add any custom values between.*stop editing.*\*\//i', $trimmed)) 
		{ $insertAt = count($newLines) + 1; }
		elseif (
			$insertAt === null && (
				preg_match('/^\s*\/\*\s*That\'s all,\s*stop editing!/i', $trimmed) ||
				preg_match('/^\s*\/\*\*\s*Absolute path/i', $trimmed) ||
				preg_match('/^\s*if\s*\(!?\s*defined\s*\(\s*[\'"]ABSPATH[\'"]\s*\)/i', $trimmed)
			)
		) 
		{ $insertAt = count($newLines); }

		$newLines[] = $line;
	}

	$shouldInsertDefine = ($value !== false && $value !== null && $value !== '');
	if ($name === 'WP_DEBUG_DISPLAY' && $value === false) { $shouldInsertDefine = true; }	// force define( WP_DEBUG_DISPLAY, false );

	if ($shouldInsertDefine)
	{
		$defineLine = $isErrorReporting
			? 'error_reporting(E_ALL & ~E_DEPRECATED); // added by atec-Plugins'
			: "define( '" . $defineName . "', " . (is_bool($value) ? ($value ? 'true' : 'false') : "'{$value}'") . " ); // added by atec-Plugins";

		$atecLines[] = $defineLine;
	}

	if (!empty($atecLines))
	{
		sort($atecLines, SORT_STRING | SORT_FLAG_CASE);
		if ($insertAt !== null) array_splice($newLines, $insertAt, 0, $atecLines);
		else array_unshift($newLines, ...$atecLines);
		$modified = true;
	}

	self::$wp_config_content = $modified ? implode(PHP_EOL, $newLines) : self::$wp_config_content;

	if ($name === 'WP_DEBUG') { self::adjust_wp_config('WP_ERROR', $value); }
}

private static $regBase, $wp_config_content;

public static function init(&$una, &$status, &$memlimit, &$debug_WP_, &$custom_log, &$debug_path)
{
	$una->action_msg = '';

	self::$regBase = '[\/_\-\.\w\d]';
	$memlimit=TOOLS::clean_request('memlimit');
	
	$wp_config_path 							= get_home_path().'/wp-config.php';
	self::$wp_config_content 		= FS::get($wp_config_path, '');
	$custom_log 							= false;
	$default_debug_path 				= trailingslashit(WP_CONTENT_DIR).'debug.log';
	$debug_path 							= $default_debug_path;

	$debug_WP_ 		= ['WP_DEBUG', 'WP_DEBUG_DISPLAY', 'WP_DEBUG_LOG'];
	$other_WP_ 		= ['SCRIPT_DEBUG', 'WP_ALLOW_REPAIR', 'SAVEQUERIES', 'WP_AUTO_UPDATE_CORE'];
	$all_WP_				= array_merge($debug_WP_, $other_WP_,['WP_MEMORY_LIMIT']);

	// Set default $status array
	$status			= [];
	foreach ($all_WP_ as $wp_) { $status[$wp_] = ($wp_ === 'WP_MEMORY_LIMIT') ? '40M' : false; }

	preg_match_all('/define\(\s?[\'"]([\w]+)[\'"]\s*,\s*[\'"]?('.self::$regBase.'*)[\'"]?\s*\);\s*(\/\/.*)?/', self::$wp_config_content, $m1);
	foreach($m1[0] as $m)
	{
		preg_match('/define\(\s?\'([\w]+)\',\s?[\']?('.self::$regBase.'*)[\']?\s?\);/', $m, $m2);
		if (isset($m2[1], $m2[2]) && in_array($m2[1], $all_WP_))
		{
			$status[$m2[1]] = (bool) (strtolower($m2[2])== 'true');
			if ($m2[1]=== 'WP_DEBUG_LOG')
			{
				if (!in_array(strtolower($m2[2]),['true', 'false'])) { $status[$m2[1]]=true; $custom_log=true; $debug_path= $m2[2]!== ''?$m2[2]:WP_DEBUG_LOG; }
			}
		}
	}

	$debug_status_before = $status['WP_DEBUG'];
	if (in_array($una->nav,['Debug', 'Memory', 'Queries', 'Repair', 'Updates', 'Script']) || $una->slug=== 'wpco') // All tabs with WP_ checkbox
	{
		if ($una->action== 'delete') { FS::unlink($debug_path); }
		else
		if (in_array($una->action, $debug_WP_) || in_array($una->action, $other_WP_) || in_array($una->action,['memlimit', 'default', 'saveLog']))
		{
			$set = TOOLS::clean_request_bool('set');
			$backup_path= str_replace('.php', '.atec-debug-bck.php', $wp_config_path);
			FS::put($backup_path, self::$wp_config_content);
			if ($una->action== 'saveLog')
			{
				$newLog = TOOLS::clean_request('custom_log');
				$key= 'WP_DEBUG_LOG';
				if ($newLog=== '' || $newLog=== $default_debug_path)
				{
					$una->action_msg= 'Reseted to default';
					$subst= 'true';
					$debug_path= $default_debug_path;
					$custom_log=false;
				}
				else
				{
					if (!preg_match('/'.self::$regBase.'+/', $newLog) || !str_starts_with($newLog, '/'))
					{
						$una->action_msg= 'Invalid path – reseted to default';
						$subst= 'true';
						$debug_path= $default_debug_path;
						$custom_log=false;
					}
					else
					{
						$subst= $newLog;
						$debug_path= $newLog;
						$custom_log=true;
					}
				}
				$status[$key]=true;
			}
			elseif ($una->action== 'memlimit')
			{
				if ($memlimit== '') { $memlimit= '40M'; $una->action_msg= 'WP_MEMORY_LIMIT set to default value: 40M'; }
				$key= 'WP_MEMORY_LIMIT';
				$subst= $memlimit;
			}
			elseif ($una->action!= 'default')
			{
				$key= $una->action;
				$status[$una->action]= $set;
				$subst= $status[$una->action]?'true' : 'false';
			}

			if ($una->action== 'default')
			{
				foreach ($debug_WP_ as $key)
				if ($key!= 'WP_DEBUG_LOG' || !$custom_log)
				{
					$default= $key== 'WP_DEBUG_DISPLAY'?'true' : 'false';
					$subst= $default;
					$status[$key]= $value;
					self::adjust_wp_config($key, $subst);
				}
			}
			else
			{
				self::adjust_wp_config($key, $subst);
			}

			if (self::$wp_config_content!== '') FS::put($wp_config_path, self::$wp_config_content);

			if (in_array($una->action,['default', 'WP_DEBUG']) && $status['WP_DEBUG']==false)
				TOOLS::reg_inline_script('wpd_hide', 'jQuery("#wp-admin-bar-atec_wpd_admin_bar").remove();');
			if (in_array($una->action,['SAVEQUERIES']) && $status['SAVEQUERIES']==false)
				TOOLS::reg_inline_script('wpd_hide_sq', 'jQuery("#wp-admin-bar-atec_wpd_admin_bar_sq").remove();');

			// Protected debug.log file by the use of a rewrite rule
			if ($debug_status_before!== $status['WP_DEBUG'])
			{
				$htaccess_path = FS::trailingslashit(WP_CONTENT_DIR).'.htaccess';
				$htaccess = FS::get($htaccess_path);
				if ($htaccess)
				{
					$reg = '/#{0,4} BEGIN ATEC-DEBUG-LOG[\n|\s|\S]*#{0,4} END ATEC-DEBUG-LOG\n{0,2}([\n|\s|\S]*)/';
					$htaccess = preg_replace($reg, "$1", $htaccess);
				}

				if ($status['WP_DEBUG'])
				{
					$install_dir = plugin_dir_path(__DIR__).'install/';
					$install_path = $install_dir.'htaccess_debug_log.txt';
					$replace = FS::get($install_path);
					if ($replace) $htaccess = $replace."\n\n".$htaccess;
				}

				if ($htaccess=== '') @FS::unlink($htaccess_path);
				else
				{
					$result = @FS::put($htaccess_path, $htaccess);
					if (!is_wp_error($result) && $status['WP_DEBUG'])
						$una->action_msg= 'The debug.log file is now protected through a rewrite rule - if mod_rewrite.c is enabled on your server';
				}
			}
		}
	}

}

}
?>