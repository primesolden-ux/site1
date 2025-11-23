<?php
// Включение вывода всех ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
// Включаем буферизацию вывода в САМОМ начале
ob_start();

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/core/Router.php';

// Старт сессии ТОЛЬКО ОДИН РАЗ
session_start();

$router = new Router();
$router->dispatch($_SERVER['REQUEST_URI']);

// Очищаем буфер
ob_end_flush();
?>