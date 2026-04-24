<?php
// includes/footer.php
// Нижняя часть сайта (подвал) - подключается на всех страницах

// Проверяем, не был ли файл уже подключен
if (!defined('FOOTER_LOADED')) {
    define('FOOTER_LOADED', true);
?>
    </main> <!-- Конец основной части -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Компьютерный магазин. Все права защищены.</p>
        </div>
    </footer>
    
    <!-- Подключение JavaScript файла с функциями корзины -->
    <script src="/js/cart.js"></script>
</body>
</html>
<?php
}
?>