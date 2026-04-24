<?php
// api/add_to_cart.php - Обновленная версия с изображением

require_once '../config/database.php';

header('Content-Type: application/json');

// Получаем данные из запроса
$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? 0;

if(!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

try {
    // Получаем полную информацию о товаре, включая изображение
    $stmt = $pdo->prepare("SELECT id, name, price, description, category, specs, image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($product) {
        // Возвращаем все данные товара, включая изображение
        echo json_encode([
            'success' => true,
            'product' => [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'category' => $product['category'],
                'description' => $product['description'],
                'specs' => $product['specs'],
                'image' => $product['image'] // Добавляем изображение
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>