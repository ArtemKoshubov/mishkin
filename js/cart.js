// js/cart.js - Обновленная версия с поддержкой изображений

let cart = JSON.parse(localStorage.getItem('cart')) || [];

/**
 * Обновление счетчика товаров
 */
function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}

/**
 * Добавление товара в корзину с сохранением информации об изображении
 */
async function addToCart(productId) {
    try {
        // Находим кнопку и показываем загрузку
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Добавление...';
        button.disabled = true;

        const response = await fetch('/api/add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ product_id: productId })
        });

        const result = await response.json();

        if (result.success) {
            // Проверяем, есть ли товар уже в корзине
            const existingItemIndex = cart.findIndex(item => item.id === productId);

            if (existingItemIndex !== -1) {
                // Если товар есть - увеличиваем количество
                cart[existingItemIndex].quantity++;
            } else {
                // Если товара нет - добавляем новый с полной информацией, включая изображение
                cart.push({
                    id: result.product.id,
                    name: result.product.name,
                    price: parseFloat(result.product.price),
                    category: result.product.category,
                    description: result.product.description,
                    specs: result.product.specs,
                    image: result.product.image, // Сохраняем имя файла изображения
                    quantity: 1
                });
            }

            // Сохраняем в localStorage
            localStorage.setItem('cart', JSON.stringify(cart));

            // Обновляем счетчик
            updateCartCount();

            // Показываем уведомление
            showNotification('Товар добавлен в корзину!', 'success');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Ошибка при добавлении в корзину', 'error');
    } finally {
        // Возвращаем кнопку в исходное состояние
        const button = event.target;
        button.textContent = originalText;
        button.disabled = false;
    }
}

/**
 * Обновление количества товара
 */
function updateCartItem(productId, quantity) {
    const itemIndex = cart.findIndex(item => item.id === productId);

    if (itemIndex !== -1) {
        if (quantity <= 0) {
            // Удаляем товар
            cart.splice(itemIndex, 1);
            showNotification('Товар удален из корзины', 'info');
        } else {
            // Обновляем количество
            cart[itemIndex].quantity = quantity;
        }

        // Сохраняем изменения
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();

        // Если мы на странице корзины - обновляем отображение
        if (window.location.pathname.includes('cart.php')) {
            displayCartItems();
        }
    }
}

/**
 * Удаление товара из корзины
 */
function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    showNotification('Товар удален из корзины', 'info');

    if (window.location.pathname.includes('cart.php')) {
        displayCartItems();
    }
}

/**
 * Отображение товаров в корзине с изображениями
 */
function displayCartItems() {
    const cartItems = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    const emptyCartMessage = document.getElementById('empty-cart-message');
    const cartSummary = document.getElementById('cart-summary');

    if (!cartItems) return; // Если не на странице корзины

    if (cart.length === 0) {
        if (emptyCartMessage) {
            emptyCartMessage.style.display = 'block';
        }
        if (cartSummary) {
            cartSummary.style.display = 'none';
        }
        cartItems.innerHTML = '';
        if (cartTotal) cartTotal.textContent = '0 ₽';
        return;
    }

    if (emptyCartMessage) {
        emptyCartMessage.style.display = 'none';
    }
    if (cartSummary) {
        cartSummary.style.display = 'block';
    }

    let html = '';
    let total = 0;

    cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;

                // Формируем путь к изображению
                const imagePath = item.image ? `/uploads/${item.image}` : null;

                html += `
            <div class="cart-item" data-id="${item.id}">
                <!-- Блок с изображением товара -->
                <div class="cart-item-image">
                    ${imagePath ? `
                        <img src="${imagePath}" 
                             alt="${item.name}"
                             class="cart-item-img"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="image-placeholder-small" style="display: none;">
                            <span>📷</span>
                        </div>
                    ` : `
                        <div class="image-placeholder-small">
                            <span>📷</span>
                        </div>
                    `}
                </div>
                
                <!-- Информация о товаре -->
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p class="cart-item-category">${item.category || 'Категория'}</p>
                    <p class="cart-item-price">${item.price.toLocaleString()} ₽</p>
                    ${item.specs ? `<p class="cart-item-specs">${item.specs}</p>` : ''}
                </div>
                
                <!-- Управление количеством -->
                <div class="cart-item-actions">
                    <button onclick="updateCartItem(${item.id}, ${item.quantity - 1})" class="btn-quantity">-</button>
                    <span class="item-quantity">${item.quantity}</span>
                    <button onclick="updateCartItem(${item.id}, ${item.quantity + 1})" class="btn-quantity">+</button>
                    <button onclick="removeFromCart(${item.id})" class="btn-remove" title="Удалить товар">
                        🗑️
                    </button>
                </div>
                
                <!-- Стоимость позиции -->
                <div class="cart-item-total">
                    <strong>${itemTotal.toLocaleString()} ₽</strong>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    if(cartTotal) cartTotal.textContent = total.toLocaleString() + ' ₽';
}

/**
 * Показ уведомлений
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'};
        color: white;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Добавляем стили для анимации
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    if(window.location.pathname.includes('cart.php')) {
        displayCartItems();
    }
});