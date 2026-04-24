<?php
// profile.php - Личный кабинет пользователя

require_once 'config/database.php';

// Проверка авторизации
if(!isset($_SESSION['user_id'])) {
    // Если не авторизован, отправляем на страницу входа
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Получение данных пользователя из БД
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Если пользователь не найден (странная ситуация)
    if(!$user) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
} catch(PDOException $e) {
    error_log("Profile error: " . $e->getMessage());
    $error = 'Ошибка загрузки профиля';
}

$success = '';
$error = '';

// Обработка обновления профиля
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Получаем данные из формы
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    try {
        // Обновляем данные в БД
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$full_name, $phone, $address, $user_id]);
        $success = 'Профиль успешно обновлен';
        
        // Обновляем локальные данные для отображения
        $user['full_name'] = $full_name;
        $user['phone'] = $phone;
        $user['address'] = $address;
    } catch(PDOException $e) {
        error_log("Profile update error: " . $e->getMessage());
        $error = 'Ошибка обновления профиля';
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <h1>Личный кабинет</h1>
    
    <div class="profile">
        <!-- Вывод сообщений -->
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Информация о пользователе -->
        <div class="profile-info">
            <h2>Информация о пользователе</h2>
            <p><strong>Имя пользователя:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Дата регистрации:</strong> 
                <?php echo date('d.m.Y', strtotime($user['created_at'])); ?>
            </p>
        </div>
        
        <!-- Форма редактирования профиля -->
        <div class="profile-edit">
            <h2>Редактировать профиль</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Полное имя</label>
                    <input type="text" id="full_name" name="full_name" 
                           value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Адрес доставки</label>
                    <textarea id="address" name="address" rows="3"><?php 
                        echo htmlspecialchars($user['address'] ?? ''); 
                    ?></textarea>
                </div>
                
                <button type="submit" name="update_profile" class="btn btn-primary">
                    Сохранить изменения
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>