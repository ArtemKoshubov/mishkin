<?php
// config/database.php
// Файл конфигурации подключения к базе данных

// Параметры подключения к MySQL
$host = 'localhost';      // Хост базы данных (обычно localhost)
$dbname = 'computer_shop'; // Имя базы данных
$username = 'root';        // Имя пользователя MySQL
$password = '';            // Пароль MySQL (по умолчанию пустой для XAMPP/WAMP)

try {
    // Создание подключения к БД с использованием PDO
    // PDO (PHP Data Objects) - безопасный способ работы с БД
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Установка режима ошибок для отладки
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // В случае ошибки подключения - завершаем скрипт и выводим сообщение
    die("Connection failed: " . $e->getMessage());
}

// Запуск сессии для работы с пользовательскими данными
// Сессия позволяет сохранять данные между страницами (авторизация, корзина)
session_start();
?>