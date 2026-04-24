<?php
// login.php - Страница входа пользователя

require_once 'config/database.php';

// Если пользователь уже авторизован, перенаправляем в профиль
if(isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = ''; // Сообщение об ошибке

// Обработка формы входа
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Валидация
    if(empty($username) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        try {
            // Ищем пользователя по имени или email
            // Используем подготовленный запрос для безопасности
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Проверяем пароль
            if($user && password_verify($password, $user['password'])) {
                // Успешная авторизация
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Перенаправляем в профиль
                header('Location: profile.php');
                exit;
            } else {
                $error = 'Неверное имя пользователя или пароль';
            }
        } catch(PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'Ошибка базы данных';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="auth-form">
        <h1>Вход в систему</h1>
        
        <!-- Вывод ошибки -->
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Форма входа -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Имя пользователя или Email</label>
                <input type="text" id="username" name="username" required 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Войти</button>
        </form>
        
        <!-- Ссылка на регистрацию -->
        <p class="auth-link">
            Нет аккаунта? <a href="/register.php">Зарегистрируйтесь</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>