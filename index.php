<?php
// index.php - Главная страница сайта

// Подключаем файл с настройками базы данных
// require_once гарантирует однократное подключение файла
require_once 'config/database.php';

// Подключаем шапку сайта
require_once 'includes/header.php';
?>

<div class="container">
    <!-- Секция с приветствием и основным предложением -->
    <section class="hero">
        <h1>Добро пожаловать в компьютерный магазин</h1>
        <p>Лучшие компьютеры по лучшим ценам</p>
        <!-- Кнопка призыва к действию -->
        <a href="/catalog.php" class="btn">Перейти в каталог</a>
    </section>

    <!-- Секция с преимуществами компании -->
    <section class="features">
        <h2>Почему выбирают нас</h2>
        <!-- Сетка преимуществ -->
        <div class="features-grid">
            <div class="feature">
                <h3>Качество</h3>
                <p>Только проверенные комплектующие</p>
            </div>
            <div class="feature">
                <h3>Цены</h3>
                <p>Лучшие цены на рынке</p>
            </div>
            <div class="feature">
                <h3>Гарантия</h3>
                <p>Гарантия до 3 лет</p>
            </div>
            <div class="feature">
                <h3>Поддержка</h3>
                <p>Круглосуточная техподдержка</p>
            </div>
        </div>
    </section>
</div>

<?php 
// Подключаем подвал сайта
require_once 'includes/footer.php'; 
?>