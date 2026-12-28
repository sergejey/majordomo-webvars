<?php

$dictionary = array(
	'WEBVARS_DELETE_HTML' => 'Вилучати HTML-теги',
	'WEBVARS_ZERO_DEFAULT' => '(0 — використати значення за замовчуванням)',
	'WEBVARS_LOG_RUNNING' => 'запущено %s',
	'WEBVARS_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
	'WEBVARS_LOG_CHECKING' => 'Перевірка веб-змінної: %s',
	'WEBVARS_LOG_CODE_ERROR' => 'Помилка в коді веб-змінної: %s',
	'WEBVARS_LOG_EXCEPTION' => 'Помилка: виняток %s, %s.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
