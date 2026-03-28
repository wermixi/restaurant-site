<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/header.php';

$wines = loadData('wine.json');

$wineTypes = [
    'red' => ['name' => 'Красные вина', 'items' => []],
    'white' => ['name' => 'Белые вина', 'items' => []],
    'sparkling' => ['name' => 'Игристые вина и шампанское', 'items' => []],
    'dessert' => ['name' => 'Десертные вина', 'items' => []]
];

foreach ($wines as $wine) {
    $type = $wine['type'];
    if (strpos($type, 'Красное') !== false) $wineTypes['red']['items'][] = $wine;
    elseif (strpos($type, 'Белое') !== false) $wineTypes['white']['items'][] = $wine;
    elseif (strpos($type, 'Игристое') !== false || strpos($type, 'Шампанское') !== false) $wineTypes['sparkling']['items'][] = $wine;
    elseif (strpos($type, 'Десертное') !== false) $wineTypes['dessert']['items'][] = $wine;
}
?>

<main>
    <section class="page-header wine-header">
        <div class="container">
            <h1>Винная карта</h1>
            <p>Коллекция изысканных вин со всего мира для истинных ценителей</p>
        </div>
    </section>

    <section class="wine-section">
        <div class="container">
            <?php foreach ($wineTypes as $typeKey => $type): ?>
                <?php if (!empty($type['items'])): ?>
                    <div class="wine-category">
                        <h2><?php echo htmlspecialchars($type['name']); ?></h2>
                        <div class="wine-grid">
                            <?php foreach ($type['items'] as $wine): ?>
                                <div class="wine-card">
                                    <div class="wine-card-image">
                                        <img src="uploads/<?php echo htmlspecialchars($wine['image'] ?? 'wine_placeholder.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($wine['name']); ?>"
                                             onerror="this.src='https://via.placeholder.com/300x400?text=Вино'">
                                    </div>
                                    <div class="wine-card-content">
                                        <div class="wine-type-badge"><?php echo htmlspecialchars($wine['type']); ?></div>
                                        <h3><?php echo htmlspecialchars($wine['name']); ?></h3>
                                        <div class="wine-details">
                                            <span>🌍 <?php echo htmlspecialchars($wine['region']); ?></span>
                                            <span>📅 <?php echo $wine['vintage']; ?> г</span>
                                            <span>🍇 <?php echo htmlspecialchars($wine['grape']); ?></span>
                                            <span>🍷 <?php echo $wine['alcohol']; ?>%</span>
                                        </div>
                                        <p class="description"><?php echo htmlspecialchars($wine['description']); ?></p>
                                        <div class="pairing"><strong>Сочетание:</strong> <?php echo htmlspecialchars($wine['pairing']); ?></div>
                                        <div class="price"><?php echo number_format($wine['price'], 0, '', ' '); ?> ₽</div>
                                        <button class="btn-order-wine" data-name="<?php echo htmlspecialchars($wine['name']); ?>">Заказать</button>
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
.wine-header { background: linear-gradient(135deg, #4a2c2c 0%, #2c1818 100%); }
.wine-section { padding: 3rem 0; }
.wine-category { margin-bottom: 4rem; }
.wine-category h2 { font-size: 1.8rem; border-bottom: 3px solid #b8860b; display: inline-block; color: #4a2c2c; }
.wine-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem; }
.wine-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
.wine-card:hover { transform: translateY(-5px); }
.wine-card-image { height: 280px; overflow: hidden; }
.wine-card-image img { width: 100%; height: 100%; object-fit: cover; }
.wine-card-content { padding: 1.5rem; }
.wine-type-badge { display: inline-block; padding: 0.25rem 0.75rem; background: #b8860b; color: #fff; border-radius: 20px; font-size: 0.75rem; margin-bottom: 0.75rem; }
.wine-card-content h3 { font-size: 1.4rem; margin-bottom: 1rem; color: #2c1818; }
.wine-details { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem; font-size: 0.8rem; color: #666; }
.wine-details span { background: #f5f5f5; padding: 0.25rem 0.5rem; border-radius: 4px; }
.description { color: #555; font-size: 0.9rem; margin-bottom: 1rem; }
.pairing { background: #f9f5f0; padding: 0.75rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem; }
.price { font-size: 1.5rem; font-weight: bold; color: #b8860b; margin-bottom: 1rem; }
.btn-order-wine { background: #4a2c2c; color: #fff; border: none; padding: 0.75rem; border-radius: 8px; cursor: pointer; width: 100%; }
.btn-order-wine:hover { background: #b8860b; }
</style>

<script>
document.querySelectorAll('.btn-order-wine').forEach(button => {
    button.addEventListener('click', function() {
        alert(`Вино "${this.dataset.name}" добавлено в корзину!`);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>