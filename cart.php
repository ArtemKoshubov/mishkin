<?php
// cart.php - Обновленная версия с поддержкой изображений

require_once 'config/database.php';
require_once 'includes/header.php';
?>

<div class="container">
    <h1>Корзина</h1>
    
    <!-- Сообщение о пустой корзине -->
    <div id="empty-cart-message" class="empty-cart-message" style="display: none;">
        <div class="empty-cart-content">
            <span class="empty-cart-icon">🛒</span>
            <p>Ваша корзина пуста</p>
            <a href="/catalog.php" class="btn">Перейти в каталог</a>
        </div>
    </div>
    
    <!-- Контейнер для товаров -->
    <div id="cart-container">
        <div class="cart-items" id="cart-items">
            <!-- Товары будут загружаться через JavaScript -->
        </div>
        
        <!-- Блок с итоговой суммой -->
        <div class="cart-summary" id="cart-summary" style="display: none;">
            <div class="cart-summary-content">
                <div class="cart-summary-left">
                    <h3>Итого:</h3>
                    <p id="cart-total">0 ₽</p>
                </div>
                
                <div class="cart-summary-right">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button onclick="checkout()" class="btn-checkout">
                            Оформить заказ
                        </button>
                    <?php else: ?>
                        <p class="login-message">
                            <a href="/login.php">Войдите</a>, чтобы оформить заказ
                        </p>
                    <?php endif; ?>
                    
                    <button onclick="clearCart()" class="btn-clear-cart">
                        Очистить корзину
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Функция оформления заказа
 */
function checkout() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if(cart.length === 0) {
        showNotification('Корзина пуста', 'error');
        return;
    }
    
    // Здесь будет логика оформления заказа
    alert('Функция оформления заказа в разработке');
}

/**
 * Очистка всей корзины
 */
function clearCart() {
    if(confirm('Вы уверены, что хотите очистить корзину?')) {
        cart = [];
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        displayCartItems();
        showNotification('Корзина очищена', 'info');
    }
}

// Добавляем функцию clearCart в глобальную область видимости
window.clearCart = clearCart;
</script>

<?php require_once 'includes/footer.php'; ?>