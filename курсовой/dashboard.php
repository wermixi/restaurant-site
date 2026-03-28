<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/auth.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php');
    exit;
}

$menu = loadData('menu.json');
$bookings = loadData('bookings.json');
$wines = loadData('wine.json');

require_once 'includes/header.php';
?>

<main>
    <section class="dashboard-header">
        <div class="container">
            <h1>Панель администратора</h1>
            <p>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_login']); ?>!</p>
            <a href="logout.php" class="btn-logout">Выйти</a>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-tabs">
                <button class="tab-btn active" data-tab="menu">Управление меню</button>
                <button class="tab-btn" data-tab="bookings">Бронирования</button>
                <button class="tab-btn" data-tab="wines">Винная карта</button>
            </div>

            <!-- ==================== ВКЛАДКА МЕНЮ ==================== -->
            <div id="tab-menu" class="tab-content active">
                <div class="add-item-form">
                    <h3>Добавить новое блюдо</h3>
                    <form id="addItemForm" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Название блюда</label>
                                <input type="text" id="itemName" required>
                            </div>
                            <div class="form-group">
                                <label>Цена (₽)</label>
                                <input type="number" id="itemPrice" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Описание</label>
                            <textarea id="itemDescription" rows="2" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Категория</label>
                                <select id="itemCategory">
                                    <option value="starters">Закуски</option>
                                    <option value="salads">Салаты</option>
                                    <option value="soups">Супы</option>
                                    <option value="main">Основные блюда</option>
                                    <option value="desserts">Десерты</option>
                                    <option value="drinks">Напитки</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Изображение</label>
                                <input type="file" id="itemImage" accept="image/*">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Добавить блюдо</button>
                        <div id="addMessage" class="message"></div>
                    </form>
                </div>

                <div class="menu-list">
                    <h3>Список блюд</h3>
                    <div id="menuItemsList" class="menu-items-grid">
                        <?php foreach ($menu as $item): ?>
                            <div class="menu-item-card" data-id="<?php echo $item['id']; ?>">
                                <div class="item-image">
                                    <img src="uploads/<?php echo htmlspecialchars($item['image'] ?? 'placeholder.jpg'); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="item-info">
                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="item-price"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</div>
                                    <div class="item-actions">
                                        <button class="btn-edit" data-id="<?php echo $item['id']; ?>" data-type="menu">✏️ Редактировать</button>
                                        <button class="btn-delete" data-id="<?php echo $item['id']; ?>" data-type="menu">🗑️ Удалить</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ==================== ВКЛАДКА БРОНИРОВАНИЯ ==================== -->
            <div id="tab-bookings" class="tab-content">
                <div class="bookings-list">
                    <h3>Заявки на бронирование</h3>
                    <table class="bookings-table">
                        <thead>
                            <tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Дата</th><th>Время</th><th>Гостей</th><th>Статус</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr data-id="<?php echo $booking['id']; ?>">
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                                <td><?php echo htmlspecialchars($booking['date']); ?></td>
                                <td><?php echo htmlspecialchars($booking['time']); ?></td>
                                <td><?php echo $booking['guests']; ?></td>
                                <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo $booking['status'] == 'new' ? 'Новая' : ($booking['status'] == 'confirmed' ? 'Подтверждена' : 'Отменена'); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==================== ВКЛАДКА ВИННАЯ КАРТА ==================== -->
            <div id="tab-wines" class="tab-content">
                <div class="add-item-form">
                    <h3>Добавить новое вино</h3>
                    <form id="addWineForm" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Название вина</label>
                                <input type="text" id="wineName" required>
                            </div>
                            <div class="form-group">
                                <label>Цена (₽)</label>
                                <input type="number" id="winePrice" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Тип вина</label>
                                <select id="wineType">
                                    <option value="Красное сухое">Красное сухое</option>
                                    <option value="Белое сухое">Белое сухое</option>
                                    <option value="Белое полусухое">Белое полусухое</option>
                                    <option value="Игристое">Игристое</option>
                                    <option value="Шампанское брют">Шампанское брют</option>
                                    <option value="Белое десертное">Белое десертное</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Регион</label>
                                <input type="text" id="wineRegion" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Год урожая</label>
                                <input type="number" id="wineVintage" required>
                            </div>
                            <div class="form-group">
                                <label>Сорт винограда</label>
                                <input type="text" id="wineGrape" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Крепость (%)</label>
                                <input type="number" step="0.1" id="wineAlcohol" required>
                            </div>
                            <div class="form-group">
                                <label>Изображение</label>
                                <input type="file" id="wineImage" accept="image/*">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Описание</label>
                            <textarea id="wineDescription" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Гастрономические сочетания</label>
                            <input type="text" id="winePairing" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Добавить вино</button>
                        <div id="addWineMessage" class="message"></div>
                    </form>
                </div>

                <div class="wine-list">
                    <h3>Список вин</h3>
                    <div id="wineItemsList" class="wine-items-grid">
                        <?php foreach ($wines as $wine): ?>
                            <div class="wine-admin-card" data-id="<?php echo $wine['id']; ?>">
                                <div class="wine-image">
                                    <img src="uploads/<?php echo htmlspecialchars($wine['image'] ?? 'wine_placeholder.jpg'); ?>" 
                                         alt="<?php echo htmlspecialchars($wine['name']); ?>">
                                </div>
                                <div class="wine-info">
                                    <h4><?php echo htmlspecialchars($wine['name']); ?></h4>
                                    <p class="wine-type"><?php echo htmlspecialchars($wine['type']); ?> | <?php echo htmlspecialchars($wine['region']); ?> | <?php echo $wine['vintage']; ?> г</p>
                                    <p class="wine-description"><?php echo htmlspecialchars($wine['description']); ?></p>
                                    <div class="wine-price"><?php echo number_format($wine['price'], 0, '', ' '); ?> ₽</div>
                                    <div class="item-actions">
                                        <button class="btn-edit-wine" data-id="<?php echo $wine['id']; ?>">✏️ Редактировать</button>
                                        <button class="btn-delete-wine" data-id="<?php echo $wine['id']; ?>">🗑️ Удалить</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Модальное окно редактирования блюда -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <h3>Редактировать блюдо</h3>
        <form id="editItemForm" enctype="multipart/form-data">
            <input type="hidden" id="editId" name="id">
            <div class="form-group">
                <label>Название блюда</label>
                <input type="text" id="editName" required>
            </div>
            <div class="form-group">
                <label>Цена (₽)</label>
                <input type="number" id="editPrice" required>
            </div>
            <div class="form-group">
                <label>Описание</label>
                <textarea id="editDescription" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Категория</label>
                <select id="editCategory">
                    <option value="starters">Закуски</option>
                    <option value="salads">Салаты</option>
                    <option value="soups">Супы</option>
                    <option value="main">Основные блюда</option>
                    <option value="desserts">Десерты</option>
                    <option value="drinks">Напитки</option>
                </select>
            </div>
            <div class="form-group">
                <label>Новое изображение (оставьте пустым, если не менять)</label>
                <input type="file" id="editImage" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <div id="editMessage" class="message"></div>
        </form>
    </div>
</div>

<!-- Модальное окно редактирования вина -->
<div id="editWineModal" class="modal">
    <div class="modal-content">
        <span class="modal-close-wine">&times;</span>
        <h3>Редактировать вино</h3>
        <form id="editWineForm" enctype="multipart/form-data">
            <input type="hidden" id="editWineId" name="id">
            <div class="form-row">
                <div class="form-group">
                    <label>Название вина</label>
                    <input type="text" id="editWineName" required>
                </div>
                <div class="form-group">
                    <label>Цена (₽)</label>
                    <input type="number" id="editWinePrice" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Тип вина</label>
                    <select id="editWineType">
                        <option value="Красное сухое">Красное сухое</option>
                        <option value="Белое сухое">Белое сухое</option>
                        <option value="Белое полусухое">Белое полусухое</option>
                        <option value="Игристое">Игристое</option>
                        <option value="Шампанское брют">Шампанское брют</option>
                        <option value="Белое десертное">Белое десертное</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Регион</label>
                    <input type="text" id="editWineRegion" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Год урожая</label>
                    <input type="number" id="editWineVintage" required>
                </div>
                <div class="form-group">
                    <label>Сорт винограда</label>
                    <input type="text" id="editWineGrape" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Крепость (%)</label>
                    <input type="number" step="0.1" id="editWineAlcohol" required>
                </div>
                <div class="form-group">
                    <label>Новое изображение</label>
                    <input type="file" id="editWineImage" accept="image/*">
                </div>
            </div>
            <div class="form-group">
                <label>Описание</label>
                <textarea id="editWineDescription" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Гастрономические сочетания</label>
                <input type="text" id="editWinePairing" required>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <div id="editWineMessage" class="message"></div>
        </form>
    </div>
</div>

<style>
/* Общие стили */
.dashboard-header {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #fff;
    padding: 2rem 0;
}
.dashboard-header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.dashboard-tabs {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid #ddd;
}
.tab-btn {
    padding: 0.75rem 1.5rem;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 500;
    color: #666;
}
.tab-btn.active {
    color: #e94560;
    border-bottom: 2px solid #e94560;
    margin-bottom: -2px;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}

/* Формы */
.add-item-form {
    background: #f9f9f9;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.25rem;
    font-weight: 500;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
}
.btn-primary {
    background: #e94560;
    color: #fff;
}
.btn-primary:hover {
    background: #d43f58;
}
.btn-logout {
    background: #e94560;
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    text-decoration: none;
}

/* Карточки блюд и вин */
.menu-items-grid,
.wine-items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1rem;
}
.menu-item-card,
.wine-admin-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
}
.menu-item-card .item-image,
.wine-admin-card .wine-image {
    width: 100px;
    height: 100px;
    flex-shrink: 0;
}
.menu-item-card .item-image img,
.wine-admin-card .wine-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.menu-item-card .item-info,
.wine-admin-card .wine-info {
    flex: 1;
    padding: 0.75rem;
}
.menu-item-card .item-info h4,
.wine-admin-card .wine-info h4 {
    margin-bottom: 0.25rem;
    font-size: 1rem;
}
.menu-item-card .item-info p,
.wine-admin-card .wine-info .wine-description {
    font-size: 0.75rem;
    color: #666;
    margin-bottom: 0.5rem;
}
.wine-admin-card .wine-type {
    font-size: 0.7rem;
    color: #b8860b;
    margin-bottom: 0.5rem;
}
.item-price,
.wine-price {
    font-weight: bold;
    color: #e94560;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}
.item-actions {
    display: flex;
    gap: 0.5rem;
}
.btn-edit,
.btn-edit-wine {
    background: #ffc107;
    color: #333;
    border: none;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.75rem;
}
.btn-delete,
.btn-delete-wine {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.75rem;
}
.btn-edit:hover { background: #e0a800; }
.btn-delete:hover { background: #c82333; }

/* Таблица бронирований */
.bookings-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
}
.bookings-table th,
.bookings-table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid #eee;
}
.bookings-table th {
    background: #1a1a2e;
    color: #fff;
}
.status-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 20px;
    font-size: 0.7rem;
}
.status-new { background: #ffc107; color: #000; }
.status-confirmed { background: #28a745; color: #fff; }
.status-cancelled { background: #dc3545; color: #fff; }

/* Модальное окно */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 2rem;
    width: 90%;
    max-width: 550px;
    border-radius: 12px;
    position: relative;
}
.modal-close,
.modal-close-wine {
    position: absolute;
    right: 1rem;
    top: 0.5rem;
    font-size: 1.8rem;
    cursor: pointer;
    color: #666;
}
.message {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.85rem;
}

/* Адаптивность */
@media (max-width: 768px) {
    .dashboard-header .container {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    .menu-item-card,
    .wine-admin-card {
        flex-direction: column;
    }
    .menu-item-card .item-image,
    .wine-admin-card .wine-image {
        width: 100%;
        height: 150px;
    }
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// ==================== ПЕРЕКЛЮЧЕНИЕ ВКЛАДОК ====================
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const tabId = btn.dataset.tab;
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(`tab-${tabId}`).classList.add('active');
    });
});

// ==================== ДОБАВЛЕНИЕ БЛЮДА ====================
document.getElementById('addItemForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('name', document.getElementById('itemName').value);
    formData.append('price', document.getElementById('itemPrice').value);
    formData.append('description', document.getElementById('itemDescription').value);
    formData.append('category', document.getElementById('itemCategory').value);
    const img = document.getElementById('itemImage');
    if (img.files[0]) formData.append('image', img.files[0]);
    
    const msg = document.getElementById('addMessage');
    msg.innerHTML = 'Отправка...';
    try {
        const resp = await fetch('api/add_menu_item.php', { method: 'POST', body: formData });
        const result = await resp.json();
        if (result.success) { msg.innerHTML = '<span style="color:green">✓ Блюдо добавлено!</span>'; location.reload(); }
        else { msg.innerHTML = '<span style="color:red">✗ ' + result.error + '</span>'; }
    } catch(e) { msg.innerHTML = '<span style="color:red">✗ Ошибка</span>'; }
    setTimeout(() => msg.innerHTML = '', 3000);
});

// ==================== УДАЛЕНИЕ БЛЮДА ====================
async function deleteItem(id, type) {
    if (!confirm('Удалить?')) return;
    const endpoint = type === 'menu' ? 'api/delete_menu_item.php' : 'api/delete_wine_item.php';
    try {
        const resp = await fetch(endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: parseInt(id) }) });
        const result = await resp.json();
        if (result.success) {
            const card = document.querySelector(`.${type === 'menu' ? 'menu-item-card' : 'wine-admin-card'}[data-id="${id}"]`);
            if (card) card.remove();
        } else { alert(result.error); }
    } catch(e) { alert('Ошибка'); }
}

// ==================== РЕДАКТИРОВАНИЕ БЛЮДА ====================
const editModal = document.getElementById('editModal');
const editModalClose = document.querySelector('.modal-close');

async function openEditModal(id) {
    try {
        const resp = await fetch(`api/get_menu_item.php?id=${id}`);
        const result = await resp.json();
        if (result.success) {
            const item = result.item;
            document.getElementById('editId').value = item.id;
            document.getElementById('editName').value = item.name;
            document.getElementById('editPrice').value = item.price;
            document.getElementById('editDescription').value = item.description;
            document.getElementById('editCategory').value = item.category;
            editModal.style.display = 'block';
        } else { alert('Ошибка загрузки'); }
    } catch(e) { alert('Ошибка'); }
}

editModalClose?.addEventListener('click', () => editModal.style.display = 'none');
window.addEventListener('click', (e) => { if (e.target === editModal) editModal.style.display = 'none'; });

document.getElementById('editItemForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('id', document.getElementById('editId').value);
    formData.append('name', document.getElementById('editName').value);
    formData.append('price', document.getElementById('editPrice').value);
    formData.append('description', document.getElementById('editDescription').value);
    formData.append('category', document.getElementById('editCategory').value);
    const img = document.getElementById('editImage');
    if (img.files[0]) formData.append('image', img.files[0]);
    
    const msg = document.getElementById('editMessage');
    msg.innerHTML = 'Сохранение...';
    try {
        const resp = await fetch('api/update_menu_item.php', { method: 'POST', body: formData });
        const result = await resp.json();
        if (result.success) {
            msg.innerHTML = '<span style="color:green">✓ Сохранено!</span>';
            setTimeout(() => { editModal.style.display = 'none'; location.reload(); }, 1000);
        } else { msg.innerHTML = '<span style="color:red">✗ ' + result.error + '</span>'; }
    } catch(e) { msg.innerHTML = '<span style="color:red">✗ Ошибка</span>'; }
    setTimeout(() => msg.innerHTML = '', 3000);
});

// ==================== ДОБАВЛЕНИЕ ВИНА ====================
document.getElementById('addWineForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('name', document.getElementById('wineName').value);
    formData.append('price', document.getElementById('winePrice').value);
    formData.append('type', document.getElementById('wineType').value);
    formData.append('region', document.getElementById('wineRegion').value);
    formData.append('vintage', document.getElementById('wineVintage').value);
    formData.append('grape', document.getElementById('wineGrape').value);
    formData.append('alcohol', document.getElementById('wineAlcohol').value);
    formData.append('description', document.getElementById('wineDescription').value);
    formData.append('pairing', document.getElementById('winePairing').value);
    const img = document.getElementById('wineImage');
    if (img.files[0]) formData.append('image', img.files[0]);
    
    const msg = document.getElementById('addWineMessage');
    msg.innerHTML = 'Отправка...';
    try {
        const resp = await fetch('api/add_wine_item.php', { method: 'POST', body: formData });
        const result = await resp.json();
        if (result.success) { msg.innerHTML = '<span style="color:green">✓ Вино добавлено!</span>'; location.reload(); }
        else { msg.innerHTML = '<span style="color:red">✗ ' + result.error + '</span>'; }
    } catch(e) { msg.innerHTML = '<span style="color:red">✗ Ошибка</span>'; }
    setTimeout(() => msg.innerHTML = '', 3000);
});

// ==================== УДАЛЕНИЕ ВИНА ====================
document.querySelectorAll('.btn-delete-wine').forEach(btn => {
    btn.addEventListener('click', () => deleteItem(btn.dataset.id, 'wine'));
});

// ==================== РЕДАКТИРОВАНИЕ ВИНА ====================
const editWineModal = document.getElementById('editWineModal');
const editWineModalClose = document.querySelector('.modal-close-wine');

async function openEditWineModal(id) {
    try {
        const resp = await fetch(`api/get_wine_item.php?id=${id}`);
        const result = await resp.json();
        if (result.success) {
            const wine = result.item;
            document.getElementById('editWineId').value = wine.id;
            document.getElementById('editWineName').value = wine.name;
            document.getElementById('editWinePrice').value = wine.price;
            document.getElementById('editWineType').value = wine.type;
            document.getElementById('editWineRegion').value = wine.region;
            document.getElementById('editWineVintage').value = wine.vintage;
            document.getElementById('editWineGrape').value = wine.grape;
            document.getElementById('editWineAlcohol').value = wine.alcohol;
            document.getElementById('editWineDescription').value = wine.description;
            document.getElementById('editWinePairing').value = wine.pairing;
            editWineModal.style.display = 'block';
        } else { alert('Ошибка загрузки'); }
    } catch(e) { alert('Ошибка'); }
}

editWineModalClose?.addEventListener('click', () => editWineModal.style.display = 'none');
window.addEventListener('click', (e) => { if (e.target === editWineModal) editWineModal.style.display = 'none'; });

document.getElementById('editWineForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('id', document.getElementById('editWineId').value);
    formData.append('name', document.getElementById('editWineName').value);
    formData.append('price', document.getElementById('editWinePrice').value);
    formData.append('type', document.getElementById('editWineType').value);
    formData.append('region', document.getElementById('editWineRegion').value);
    formData.append('vintage', document.getElementById('editWineVintage').value);
    formData.append('grape', document.getElementById('editWineGrape').value);
    formData.append('alcohol', document.getElementById('editWineAlcohol').value);
    formData.append('description', document.getElementById('editWineDescription').value);
    formData.append('pairing', document.getElementById('editWinePairing').value);
    const img = document.getElementById('editWineImage');
    if (img.files[0]) formData.append('image', img.files[0]);
    
    const msg = document.getElementById('editWineMessage');
    msg.innerHTML = 'Сохранение...';
    try {
        const resp = await fetch('api/update_wine_item.php', { method: 'POST', body: formData });
        const result = await resp.json();
        if (result.success) {
            msg.innerHTML = '<span style="color:green">✓ Сохранено!</span>';
            setTimeout(() => { editWineModal.style.display = 'none'; location.reload(); }, 1000);
        } else { msg.innerHTML = '<span style="color:red">✗ ' + result.error + '</span>'; }
    } catch(e) { msg.innerHTML = '<span style="color:red">✗ Ошибка</span>'; }
    setTimeout(() => msg.innerHTML = '', 3000);
});

// Назначение обработчиков для кнопок
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => openEditModal(btn.dataset.id));
});
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', () => deleteItem(btn.dataset.id, 'menu'));
});
document.querySelectorAll('.btn-edit-wine').forEach(btn => {
    btn.addEventListener('click', () => openEditWineModal(btn.dataset.id));
});
</script>

<?php require_once 'includes/footer.php'; ?>