<?php

$dictionary = array(
	'WEBVARS_DELETE_HTML' => 'Strip HTML tags',
	'WEBVARS_ZERO_DEFAULT' => '(0 to use default)',
	'WEBVARS_LOG_RUNNING' => 'running %s',
	'WEBVARS_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
	'WEBVARS_LOG_CHECKING' => 'Checking webvar: %s',
	'WEBVARS_LOG_CODE_ERROR' => 'Error in webvar code: %s',
	'WEBVARS_LOG_EXCEPTION' => 'Error: exception %s, %s.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
