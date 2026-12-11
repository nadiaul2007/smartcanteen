<?php
require 'config.php';
$pageTitle='Pesanan'; require 'partials/header.php';
$code=trim($_GET['code'] ?? ''); $orders=[];
if($code!=='') { $stmt=$pdo->prepare('SELECT * FROM orders WHERE order_code=?'); $stmt->execute([$code]); $orders=$stmt->fetchAll(); }
?>
<section class="page-intro"><span class="eyebrow">PANTAU PESANANMU ♡</span><h1>Status <span>pesanan</span></h1><p>Masukkan kode pesanan untuk melihat perkembangannya.</p></section>
<form class="search-form" method="get"><input name="code" required value="<?= e($code) ?>" placeholder="Contoh: SC260101ABC123"><button class="btn btn-primary">Cek pesanan</button></form>
<?php foreach($orders as $o): ?>
<div class="order-card"><div class="order-top"><div><small>KODE PESANAN</small><h2><?= e($o['order_code']) ?></h2></div><span class="status status-<?= e($o['status']) ?>"><?= e(ucfirst(str_replace('_',' ',$o['status']))) ?></span></div><p>Nama: <strong><?= e($o['customer_name']) ?></strong></p><p>Waktu: <?= e($o['created_at']) ?></p><div class="summary-total"><span>Total</span><strong><?= rupiah((int)$o['total']) ?></strong></div><h3>Detail item</h3><?php $st=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?'); $st->execute([$o['id']]); foreach($st as $it): ?><div class="summary-line"><span><?= e($it['product_name']) ?> × <?= (int)$it['quantity'] ?></span><strong><?= rupiah((int)$it['subtotal']) ?></strong></div><?php endforeach; ?></div>
<?php endforeach; ?>
<?php if($code!=='' && !$orders): ?><div class="alert">Kode pesanan tidak ditemukan. Periksa kembali kode yang kamu masukkan.</div><?php elseif($code===''): ?><div class="empty-state">Simpan kode pesanan setelah checkout untuk mengecek statusnya kapan saja. ♡</div><?php endif; ?>
<?php require 'partials/footer.php'; ?>
