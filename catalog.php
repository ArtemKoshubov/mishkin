<?php
// catalog.php - Обновленная версия с изображениями

require_once 'config/database.php';
require_once 'includes/header.php';

try {
    // Получаем все товары из БД
    $stmt = $pdo->query("SELECT * FROM products ORDER BY category, name");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Ошибка загрузки товаров: " . $e->getMessage();
    $products = [];
}
?>

<div class="container">
    <h1>Каталог товаров</h1>
    
    <!-- Фильтр по категориям -->
    <div class="catalog-filters">
        <select id="category-filter">
            <option value="all">Все категории</option>
            <option value="Игровые">Игровые</option>
            <option value="Офисные">Офисные</option>
            <option value="Ноутбуки">Ноутбуки</option>
            <option value="Моноблоки">Моноблоки</option>
            <option value="Профессиональные">Профессиональные</option>
        </select>
    </div>

    <!-- Сетка товаров -->
    <div class="products-grid">
        <?php foreach($products as $product): ?>
            <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                
                <!-- Блок с изображением товара -->
                <div class="product-image">
                    <?php 
                    // Проверяем, существует ли файл изображения
                    $imagePath = 'uploads/' . $product['image'];
                    if(file_exists($imagePath) && !empty($product['image']) && $product['image'] != 'default.jpg'): 
                    ?>
                        <!-- Если изображение есть - показываем его -->
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='uploads/default.jpg'">
                    <?php else: ?>
                        <!-- Если изображения нет - показываем заглушку -->
                        <div class="image-placeholder">
                            <span>📷</span>
                            <small><?php echo htmlspecialchars($product['name']); ?></small>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Информация о товаре -->
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="category"><?php echo htmlspecialchars($product['category']); ?></p>
                    <p class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</p>
                    <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                    <p class="specs"><?php echo htmlspecialchars($product['specs']); ?></p>
                    
                    <!-- Кнопка добавления в корзину -->
                    <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn-add-to-cart">
                        Добавить в корзину
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- JavaScript для фильтрации -->
<script>
document.getElementById('category-filter').addEventListener('change', function() {
    const category = this.value;
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        if(category === 'all' || product.dataset.category === category) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>