<?php

$dictionary = array(
	'WEBVARS_DELETE_HTML' => 'Удалять HTML теги',
	'WEBVARS_ZERO_DEFAULT' => '(0 — использовать значение по умолчанию)',
	'WEBVARS_LOG_RUNNING' => 'запущен %s',
	'WEBVARS_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
	'WEBVARS_LOG_CHECKING' => 'Проверка веб-переменной: %s',
	'WEBVARS_LOG_CODE_ERROR' => 'Ошибка в коде веб-переменной: %s',
	'WEBVARS_LOG_EXCEPTION' => 'Ошибка: исключение %s, %s.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
