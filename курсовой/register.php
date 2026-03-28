<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/auth.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    if (strlen($login) < 3) $errors[] = 'Логин должен содержать минимум 3 символа';
    if (strlen($password) < 6) $errors[] = 'Пароль должен содержать минимум 6 символов';
    if ($password !== $confirm) $errors[] = 'Пароли не совпадают';
    
    $users = loadData('users.json');
    foreach ($users as $u) {
        if ($u['login'] === $login) { $errors[] = 'Пользователь с таким логином уже существует'; break; }
    }
    
    if (empty($errors)) {
        $newUser = [
            'id' => count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1,
            'login' => $login,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ];
        $users[] = $newUser;
        saveData('users.json', $users);
        $success = 'Регистрация успешна! Теперь вы можете войти.';
    } else {
        $error = implode('<br>', $errors);
    }
}

require_once 'includes/header.php';
?>

<main>
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <h2>Регистрация</h2>
                <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                <form method="POST" class="auth-form">
                    <div class="form-group"><label for="login">Логин (мин. 3 символа)</label><input type="text" id="login" name="login" required></div>
                    <div class="form-group"><label for="password">Пароль (мин. 6 символов)</label><input type="password" id="password" name="password" required></div>
                    <div class="form-group"><label for="confirm_password">Подтверждение пароля</label><input type="password" id="confirm_password" name="confirm_password" required></div>
                    <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
                </form>
                <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войдите</a></p>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>