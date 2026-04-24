<?php
// contact.php - Страница обратной связи

require_once 'config/database.php';

$success = ''; // Сообщение об успехе
$error = '';   // Сообщение об ошибке

// Обработка отправки формы
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Валидация
    $errors = [];
    
    if(empty($name)) $errors[] = 'Укажите ваше имя';
    if(empty($email)) $errors[] = 'Укажите email';
    if(empty($message)) $errors[] = 'Напишите сообщение';
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    if(empty($errors)) {
        try {
            // Сохраняем обращение в БД
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $message]);
            
            $success = 'Сообщение отправлено! Мы свяжемся с вами в ближайшее время.';
            
            // Очищаем POST данные для формы
            $_POST = [];
        } catch(PDOException $e) {
            error_log("Contact error: " . $e->getMessage());
            $error = 'Ошибка отправки сообщения. Пожалуйста, попробуйте позже.';
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <h1>Обратная связь</h1>
    
    <div class="contact-container">
        <!-- Контактная информация -->
        <div class="contact-info">
            <h2>Наши контакты</h2>
            <p><strong>Адрес:</strong> г. Москва, ул. Компьютерная, д. 1</p>
            <p><strong>Телефон:</strong> +7 (999) 123-45-67</p>
            <p><strong>Email:</strong> info@pc-shop.ru</p>
            <p><strong>Часы работы:</strong> Пн-Пт 10:00-20:00, Сб-Вс 11:00-18:00</p>
        </div>
        
        <!-- Форма обратной связи -->
        <div class="contact-form">
            <h2>Напишите нам</h2>
            
            <!-- Вывод сообщений -->
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Имя *</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="message">Сообщение *</label>
                    <textarea id="message" name="message" rows="5" required><?php 
                        echo htmlspecialchars($_POST['message'] ?? ''); 
                    ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>