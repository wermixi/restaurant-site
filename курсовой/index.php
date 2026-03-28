<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Добро пожаловать в La Belle Époque</h1>
                <p>Изысканная французская кухня в сердце города</p>
                <a href="menu.php" class="btn btn-primary">Смотреть меню</a>
                <a href="booking.php" class="btn btn-secondary">Забронировать столик</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>Почему выбирают нас</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🍽️</div>
                    <h3>Авторская кухня</h3>
                    <p>Блюда от шеф-повара с многолетним опытом</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🍷</div>
                    <h3>Винная карта</h3>
                    <p>Более 100 наименований вин со всего мира</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎵</div>
                    <h3>Живая музыка</h3>
                    <p>Еженедельные выступления джазовых коллективов</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Онлайн-бронирование</h3>
                    <p>Забронируйте столик в несколько кликов</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>О нашем ресторане</h2>
                    <p>La Belle Époque — это место, где классическая французская кухня встречается с современными гастрономическими тенденциями. Наш ресторан расположен в историческом здании, атмосфера которого переносит гостей в эпоху belle époque — время расцвета искусства и гастрономии.</p>
                    <p>Мы используем только свежие продукты от проверенных фермеров, а наше меню обновляется каждый сезон.</p>
                    <div class="info-block">
                        <p><strong>📍 Адрес:</strong> г. Красноярск, ул. Мира, 88</p>
                        <p><strong>⏰ Режим работы:</strong> ежедневно с 12:00 до 23:00</p>
                        <p><strong>📞 Телефон:</strong> +7 (391) 123-45-67</p>
                    </div>
                </div>
                <div class="about-image">
                    <img src="uploads/restaurant.jpg" alt="Интерьер ресторана" onerror="this.src='https://via.placeholder.com/500x400?text=Интерьер+ресторана'">
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>