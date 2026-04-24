<?php
// register.php - Страница регистрации нового пользователя

require_once 'config/database.php';

// Если пользователь уже авторизован, перенаправляем в профиль
if(isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit; // Прерываем выполнение скрипта после редиректа
}

// Инициализация переменных для сообщений
$error = '';   // Сообщение об ошибке
$success = ''; // Сообщение об успехе

// Обработка POST запроса (отправка формы)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные из формы
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // ===== Валидация данных =====
    $errors = [];
    
    // Проверка обязательных полей
    if(empty($username)) $errors[] = 'Имя пользователя обязательно';
    if(empty($email)) $errors[] = 'Email обязателен';
    if(empty($password)) $errors[] = 'Пароль обязателен';
    
    // Проверка совпадения паролей
    if($password !== $confirm_password) {
        $errors[] = 'Пароли не совпадают';
    }
    
    // Проверка длины пароля
    if(strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов';
    }
    
    // Проверка формата email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    // Если есть ошибки, выводим их
    if(!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        try {
            // Проверка существования пользователя
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if($stmt->fetch()) {
                $error = 'Пользователь с таким именем или email уже существует';
            } else {
                // Хеширование пароля (безопасное хранение)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Сохранение пользователя в БД
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, full_name, phone) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$username, $email, $hashed_password, $full_name, $phone]);
                
                $success = 'Регистрация успешна! Теперь вы можете войти.';
            }
        } catch(PDOException $e) {
            // Логируем ошибку для администратора
            error_log("Registration error: " . $e->getMessage());
            $error = 'Ошибка базы данных. Пожалуйста, попробуйте позже.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="auth-form">
        <h1>Регистрация</h1>
        
        <!-- Вывод сообщения об ошибке -->
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Вывод сообщения об успехе -->
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Форма регистрации -->
        <form method="POST" action="">
            <!-- Поле: Имя пользователя -->
            <div class="form-group">
                <label for="username">Имя пользователя *</label>
                <input type="text" id="username" name="username" required 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                <small>Только буквы и цифры</small>
            </div>
            
            <!-- Поле: Email -->
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <!-- Поле: Пароль -->
            <div class="form-group">
                <label for="password">Пароль *</label>
                <input type="password" id="password" name="password" required>
                <small>Минимум 6 символов</small>
            </div>
            
            <!-- Поле: Подтверждение пароля -->
            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля *</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <!-- Поле: Полное имя (необязательное) -->
            <div class="form-group">
                <label for="full_name">Полное имя</label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
            </div>
            
            <!-- Поле: Телефон (необязательное) -->
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                <small>Формат: +7 (999) 123-45-67</small>
            </div>
            
            <!-- Кнопка отправки -->
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
        
        <!-- Ссылка на страницу входа -->
        <p class="auth-link">
            Уже есть аккаунт? <a href="/login.php">Войдите</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>