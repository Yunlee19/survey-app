<?php

// Получаем значения из переменных окружения
$db_host = getenv('DB_HOST');
$db_name = getenv('DB_NAME');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');

// Проверка наличия всех переменных
if (!$db_host || !$db_name || !$db_user || !$db_pass) {
    die("Ошибка конфигурации: Не все переменные окружения заданы");
}

define('DB_HOST', $db_host);
define('DB_NAME', $db_name);
define('DB_USER', $db_user);
define('DB_PASS', $db_pass);
?>