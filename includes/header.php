<?php
// includes/header.php
// Верхняя часть сайта (шапка) - подключается на всех страницах

// Проверяем, не был ли файл уже подключен
// define проверяет существование константы, чтобы избежать повторного подключения
if (!defined('HEADER_LOADED')) {
    define('HEADER_LOADED', true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"> <!-- Кодировка символов -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Адаптивность для мобильных -->
    <title>Компьютерный магазин</title>
    <link rel="stylesheet" href="/css/style.css"> <!-- Подключение CSS стилей -->
</head>
<body>
    <header>
        <div class="container"> <!-- Контейнер для центрирования контента -->
            <div class="header-content"> <!-- Флекс-контейнер для шапки -->
                <div class="logo">
                    <!-- Ссылка на главную страницу -->
                    <a href="/">PC-Shop</a>
                </div>
                <nav> <!-- Навигационное меню -->
                    <ul>
                        <li><a href="/">Главная</a></li>
                        <li><a href="/catalog.php">Каталог</a></li>
                        <li><a href="/contact.php">Контакты</a></li>
                        <li>
                            <!-- Корзина с счетчиком товаров -->
                            <a href="/cart.php" class="cart-link">
                                Корзина 
                                <!-- Счетчик товаров обновляется через JavaScript -->
                                <span id="cart-count" class="cart-count">0</span>
                            </a>
                        </li>
                        
                        <!-- Проверка авторизации пользователя -->
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <!-- Если пользователь авторизован -->
                            <li><a href="/profile.php"><?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                            <li><a href="/logout.php">Выйти</a></li>
                        <?php else: ?>
                            <!-- Если пользователь не авторизован -->
                            <li><a href="/login.php">Вход</a></li>
                            <li><a href="/register.php">Регистрация</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main> <!-- Начало основной части контента -->
<?php
}
?>