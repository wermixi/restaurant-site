<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/auth.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $users = loadData('users.json');
        $user = null;
        foreach ($users as $u) {
            if ($u['login'] === $login && password_verify($password, $u['password_hash'])) {
                $user = $u; break;
            }
        }
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}

require_once 'includes/header.php';
?>

<main>
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <h2>Вход в личный кабинет</h2>
                <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
                <form method="POST" class="auth-form">
                    <div class="form-group"><label for="login">Логин</label><input type="text" id="login" name="login" required></div>
                    <div class="form-group"><label for="password">Пароль</label><input type="password" id="password" name="password" required></div>
                    <button type="submit" class="btn btn-primary btn-block">Войти</button>
                </form>
                <p class="auth-link">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>