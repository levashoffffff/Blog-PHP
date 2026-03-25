<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
//Конфигурационный файл с константами
require_once 'config/config.php';
//Маршруты
require_once 'config/routes.php';
//Вспомогательные функции
require_once 'functions/helpers.php';

//Подключение к БД через PDO
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

if(isset($_REQUEST['act']) && !empty($_REQUEST['act'])) {
    require_once $routes[$_REQUEST['act']];
} else {
    require_once 'action/index.php';
}