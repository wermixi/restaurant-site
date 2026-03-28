<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

$menu = loadData('menu.json');

$categories = [
    'starters' => ['name' => 'Закуски', 'items' => []],
    'salads' => ['name' => 'Салаты', 'items' => []],
    'soups' => ['name' => 'Супы', 'items' => []],
    'main' => ['name' => 'Основные блюда', 'items' => []],
    'desserts' => ['name' => 'Десерты', 'items' => []],
    'drinks' => ['name' => 'Напитки', 'items' => []]
];

foreach ($menu as $item) {
    $category = $item['category'];
    if (isset($categories[$category])) {
        $categories[$category]['items'][] = $item;
    }
}
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Наше меню</h1>
            <p>Выберите блюда, которые подарят вам гастрономическое наслаждение</p>
        </div>
    </section>

    <section class="menu-section">
        <div class="container">
            <?php foreach ($categories as $catKey => $cat): ?>
                <?php if (!empty($cat['items'])): ?>
                    <div class="menu-category">
                        <h2><?php echo htmlspecialchars($cat['name']); ?></h2>
                        <div class="menu-grid">
                            <?php foreach ($cat['items'] as $item): ?>
                                <div class="menu-card" data-id="<?php echo $item['id']; ?>">
                                    <div class="menu-card-image">
                                        <img src="uploads/<?php echo htmlspecialchars($item['image'] ?? 'placeholder.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             onerror="this.src='https://via.placeholder.com/300x200?text=Блюдо'">
                                    </div>
                                    <div class="menu-card-content">
                                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <p class="description"><?php echo htmlspecialchars($item['description']); ?></p>
                                        <?php if (isset($item['ingredients'])): ?>
                                            <div class="ingredients"><strong>Состав:</strong> <?php echo htmlspecialchars($item['ingredients']); ?></div>
                                        <?php endif; ?>
                                        <div class="nutrition">
                                            <?php if (isset($item['weight'])): ?>
                                                <span class="weight">⚖️ <?php echo $item['weight']; ?> г</span>
                                            <?php endif; ?>
                                            <?php if (isset($item['volume'])): ?>
                                                <span class="volume">🥤 <?php echo $item['volume']; ?> мл</span>
                                            <?php endif; ?>
                                            <?php if (isset($item['calories'])): ?>
                                                <span class="calories">🔥 <?php echo $item['calories']; ?> ккал</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="price"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</div>
                                        <button class="btn-order" data-name="<?php echo htmlspecialchars($item['name']); ?>">Заказать</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<style>
.menu-card .ingredients { font-size: 0.8rem; color: #666; margin: 0.5rem 0; }
.menu-card .nutrition { display: flex; gap: 1rem; margin: 0.5rem 0; font-size: 0.75rem; color: #888; }
.menu-card .weight, .menu-card .volume, .menu-card .calories { display: inline-flex; align-items: center; gap: 0.25rem; }
</style>

<script>
document.querySelectorAll('.btn-order').forEach(button => {
    button.addEventListener('click', function() {
        alert(`Блюдо "${this.dataset.name}" добавлено в корзину! (демо-режим)`);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>