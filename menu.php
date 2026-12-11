<?php
require 'config.php';
$pageTitle='Menu'; $active='menu';
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
  $stmt=$pdo->prepare('SELECT * FROM products WHERE is_available=1 AND (name LIKE ? OR category LIKE ?) ORDER BY name');
  $like="%$search%"; $stmt->execute([$like,$like]); $products=$stmt->fetchAll();
} else $products=$pdo->query('SELECT * FROM products WHERE is_available=1 ORDER BY category,name')->fetchAll();
require 'partials/header.php';
?>
<section class="page-intro"><span class="eyebrow">DIBUAT UNTUK MOOD BAIK ♡</span><h1>Menu <span>lezat</span> hari ini</h1><p>Pilih yang kamu suka, kami siapkan dengan senang hati.</p></section>
<form class="search-form" method="get"><input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari makanan atau minuman..."><button class="btn btn-primary">Cari ♡</button></form>
<section class="product-grid">
<?php foreach($products as $p): ?>
<article class="product-card"><div class="product-photo"><?= e($p['emoji']) ?></div><div class="product-info"><span class="category-pill"><?= e($p['category']) ?></span><h3><?= e($p['name']) ?></h3><p><?= e($p['description'] ?? '') ?></p><div class="product-bottom"><strong><?= rupiah((int)$p['price']) ?></strong><form method="post" action="cart.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button class="add-btn">+</button></form></div></div></article>
<?php endforeach; ?>
<?php if(!$products): ?><div class="empty-state">Menu tidak ditemukan. Coba kata kunci lain ya. ♡</div><?php endif; ?>
</section>
<?php require 'partials/footer.php'; ?>
