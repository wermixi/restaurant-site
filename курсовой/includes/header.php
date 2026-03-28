<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Belle Époque - Ресторан французской кухни</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo"><a href="index.php">La Belle Époque</a></div>
            <nav class="nav">
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Главная</a>
                <a href="menu.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>">Меню</a>
                <a href="wine.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'wine.php' ? 'active' : ''; ?>">Винная карта</a>
                <a href="booking.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'booking.php' ? 'active' : ''; ?>">Бронирование</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Личный кабинет</a>
                <?php else: ?>
                    <a href="login.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>">Вход</a>
                <?php endif; ?>
            </nav>
            <?php if (isset($_SESSION['user_login'])): ?>
                <div class="user-info">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_login']); ?></span>
                    <a href="logout.php" class="btn-logout">Выйти</a>
                </div>
            <?php endif; ?>
        </div>
    </header>