<?php
require 'config.php';
$pageTitle = 'Beranda'; $active = 'home';
$products = $pdo->query('SELECT * FROM products WHERE is_available=1 ORDER BY created_at DESC LIMIT 6')->fetchAll();
require 'partials/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">♡ HALO, PECINTA KULINER KAMPUS!</span>
    <h1>Lapar di kampus?<br><span>Pesan aja di sini.</span> ✿</h1>
    <p>Nikmati makanan favorit tanpa perlu antre lama. Pilih menu, pesan, lalu ambil saat siap!</p>
    <a class="btn btn-primary" href="menu.php">Lihat Menu <span>→</span></a>
    <div class="hero-note">♡ Praktis · Cepat · Mengenyangkan</div>
  </div>
  <div class="hero-art">
    <div class="hero-blob"></div>
    <div class="food-emoji">🍓</div>
    <div class="floating-tag tag-one">fresh & yummy ♡</div>
    <div class="floating-tag tag-two">made with love ✿</div>
    <div class="sparkle s1">✦</div><div class="sparkle s2">♡</div>
  </div>
</section>

<section class="section-heading">
  <div><span class="eyebrow">MENU PILIHAN</span><h2>Favorit hari ini <span>♡</span></h2><p>Temukan camilan dan makanan yang bikin mood jadi happy.</p></div>
  <a class="text-link" href="menu.php">Lihat semua menu →</a>
</section>
<section class="product-grid">
<?php if (!$products): ?>
  <div class="empty-state">Menu belum tersedia. Admin bisa menambahkan menu melalui dashboard. ♡</div>
<?php endif; ?>
<?php foreach ($products as $p): ?>
  <article class="product-card">
    <div class="product-photo"><?= e($p['emoji']) ?></div>
    <div class="product-info">
      <span class="category-pill"><?= e($p['category']) ?></span>
      <h3><?= e($p['name']) ?></h3>
      <p><?= e($p['description'] ?? '') ?></p>
      <div class="product-bottom"><strong><?= rupiah((int)$p['price']) ?></strong><form method="post" action="cart.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button class="add-btn" aria-label="Tambah ke keranjang">+</button></form></div>
    </div>
  </article>
<?php endforeach; ?>
</section>
<section class="promo-strip"><span>🎀</span><div><strong>Good food, good mood!</strong><p>Pesan sekarang dan nikmati waktu istirahatmu.</p></div><a href="menu.php" class="btn btn-light">Pesan sekarang</a></section>
<?php require 'partials/footer.php'; ?>
