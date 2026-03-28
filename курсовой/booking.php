<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $guests = intval($_POST['guests'] ?? 0);
    
    $errors = [];
    if (empty($name)) $errors[] = 'Введите имя';
    if (empty($phone)) $errors[] = 'Введите телефон';
    if (empty($date)) $errors[] = 'Выберите дату';
    if (empty($time)) $errors[] = 'Выберите время';
    if ($guests < 1) $errors[] = 'Укажите количество гостей';
    
    if (empty($errors)) {
        $bookings = loadData('bookings.json');
        $newBooking = [
            'id' => count($bookings) > 0 ? max(array_column($bookings, 'id')) + 1 : 1,
            'user_id' => $_SESSION['user_id'] ?? null,
            'name' => htmlspecialchars($name),
            'phone' => htmlspecialchars($phone),
            'date' => $date,
            'time' => $time,
            'guests' => $guests,
            'status' => 'new',
            'created_at' => date('Y-m-d H:i:s')
        ];
        $bookings[] = $newBooking;
        saveData('bookings.json', $bookings);
        $message = 'Заявка отправлена! Мы свяжемся с вами для подтверждения.';
    } else {
        $error = implode('<br>', $errors);
    }
}
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Бронирование столика</h1>
            <p>Заполните форму, и мы забронируем для вас лучший столик</p>
        </div>
    </section>

    <section class="booking-form-section">
        <div class="container">
            <div class="booking-container">
                <div class="booking-info">
                    <h3>Информация</h3>
                    <p>Мы работаем ежедневно с 12:00 до 23:00</p>
                    <p>Бронирование осуществляется минимум за 2 часа до визита</p>
                    <p>Для компаний от 8 человек свяжитесь с нами по телефону</p>
                    <div class="info-box">
                        <p>📞 +7 (391) 123-45-67</p>
                        <p>📧 info@labelleepoque.ru</p>
                    </div>
                </div>
                <div class="booking-form">
                    <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
                    <form method="POST" action="" id="bookingForm">
                        <div class="form-group">
                            <label for="name">Ваше имя *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Телефон *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date">Дата *</label>
                                <input type="date" id="date" name="date" required>
                            </div>
                            <div class="form-group">
                                <label for="time">Время *</label>
                                <select id="time" name="time" required>
                                    <option value="">Выберите время</option>
                                    <option value="12:00">12:00</option><option value="13:00">13:00</option>
                                    <option value="14:00">14:00</option><option value="15:00">15:00</option>
                                    <option value="17:00">17:00</option><option value="18:00">18:00</option>
                                    <option value="19:00">19:00</option><option value="20:00">20:00</option>
                                    <option value="21:00">21:00</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="guests">Количество гостей *</label>
                                <input type="number" id="guests" name="guests" min="1" max="20" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Забронировать</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    const date = document.getElementById('date').value;
    const today = new Date().toISOString().split('T')[0];
    if (date < today) { e.preventDefault(); alert('Дата не может быть раньше сегодняшнего дня'); return false; }
    const guests = document.getElementById('guests').value;
    if (guests > 20) { e.preventDefault(); alert('Для компаний более 20 человек, свяжитесь с нами по телефону'); return false; }
});
</script>

<?php require_once 'includes/footer.php'; ?>