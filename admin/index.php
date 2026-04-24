<?php
// admin/index.php - Простая админ-панель для управления изображениями

require_once '../config/database.php';

// Простая проверка администратора (можно усложнить)
// Для демо используем простую проверку
session_start();
if(!isset($_SESSION['is_admin'])) {
    // Для теста можно установить вручную: $_SESSION['is_admin'] = true;
    // Или раскомментировать следующую строку:
    // $_SESSION['is_admin'] = true;
    
    if(!isset($_SESSION['is_admin'])) {
        header('Location: login.php');
        exit;
    }
}

$message = '';
$error = '';

// Обработка загрузки изображения
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_image'])) {
    $product_id = $_POST['product_id'];
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];
    $image_error = $_FILES['image']['error'];
    
    // Разрешенные типы файлов
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
    if(in_array($ext, $allowed)) {
        if($image_error === 0) {
            if($image_size < 5000000) { // 5MB max
                
                // Генерируем уникальное имя файла
                $new_image_name = uniqid() . '_' . $product_id . '.' . $ext;
                $upload_path = '../uploads/' . $new_image_name;
                
                if(move_uploaded_file($image_tmp, $upload_path)) {
                    // Обновляем запись в БД
                    $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
                    if($stmt->execute([$new_image_name, $product_id])) {
                        $message = 'Изображение успешно загружено!';
                    } else {
                        $error = 'Ошибка обновления базы данных';
                    }
                } else {
                    $error = 'Ошибка загрузки файла';
                }
            } else {
                $error = 'Файл слишком большой (макс. 5MB)';
            }
        } else {
            $error = 'Ошибка при загрузке файла';
        }
    } else {
        $error = 'Недопустимый тип файла. Разрешены: jpg, png, gif, webp';
    }
}

// Получаем список товаров
$products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .product-list {
            display: grid;
            gap: 20px;
        }
        
        .product-item {
            display: grid;
            grid-template-columns: 100px 1fr auto;
            gap: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            align-items: center;
        }
        
        .product-thumb {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .product-thumb-placeholder {
            width: 100px;
            height: 100px;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            font-size: 2rem;
        }
        
        .upload-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .upload-form input[type="file"] {
            padding: 5px;
        }
        
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .current-image {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Управление изображениями товаров</h1>
            <a href="../index.php" class="btn">На сайт</a>
        </div>
        
        <?php if($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="product-list">
            <?php foreach($products as $product): ?>
                <div class="product-item">
                    <!-- Текущее изображение -->
                    <div>
                        <?php 
                        $imagePath = '../uploads/' . $product['image'];
                        if(file_exists($imagePath) && !empty($product['image']) && $product['image'] != 'default.jpg'): 
                        ?>
                            <img src="<?php echo $imagePath; ?>" alt="" class="product-thumb">
                        <?php else: ?>
                            <div class="product-thumb-placeholder">📷</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Информация о товаре -->
                    <div>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p>ID: <?php echo $product['id']; ?> | Категория: <?php echo $product['category']; ?></p>
                        <p>Текущее изображение: <?php echo $product['image'] ?: 'не задано'; ?></p>
                    </div>
                    
                    <!-- Форма загрузки -->
                    <div>
                        <form method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="file" name="image" required accept="image/*">
                            <button type="submit" name="update_image" class="btn">Загрузить</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #f0f0f0; border-radius: 5px;">
            <h3>Инструкция:</h3>
            <ol>
                <li>Выберите товар, для которого нужно загрузить изображение</li>
                <li>Нажмите "Выберите файл" и выберите изображение (jpg, png, gif, webp)</li>
                <li>Нажмите "Загрузить"</li>
                <li>Изображение автоматически сохранится в папку uploads/ и привяжется к товару</li>
            </ol>
            <p><strong>Рекомендации:</strong></p>
            <ul>
                <li>Размер изображения: не более 5MB</li>
                <li>Желательное соотношение сторон: 1:1 (квадратные)</li>
                <li>Оптимальный размер: 500x500 пикселей</li>
            </ul>
        </div>
    </div>
</body>
</html>