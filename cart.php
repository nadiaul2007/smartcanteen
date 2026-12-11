<?php
require 'config.php';
if (isset($_GET['remove'])) { unset($_SESSION['cart'][(int)$_GET['remove']]); redirect('cart.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $action=$_POST['action'] ?? '';
  $id=(int)($_POST['product_id'] ?? 0);
  if ($action==='add' && $id>0) {
    $stmt=$pdo->prepare('SELECT id FROM products WHERE id=? AND is_available=1'); $stmt->execute([$id]);
    if($stmt->fetch()) $_SESSION['cart'][$id]=min(20,($_SESSION['cart'][$id] ?? 0)+1);
  } elseif($action==='update') {
    foreach(($_POST['qty'] ?? []) as $pid=>$qty) {
      $pid=(int)$pid; $qty=(int)$qty;
      if($qty<=0) unset($_SESSION['cart'][$pid]); else $_SESSION['cart'][$pid]=min(20,$qty);
    }
  } elseif($action==='remove' && $id>0) unset($_SESSION['cart'][$id]);
  redirect('cart.php');
}
$pageTitle='Keranjang'; require 'partials/header.php';
$items=[];
foreach(($_SESSION['cart'] ?? []) as $id=>$qty) {
  $stmt=$pdo->prepare('SELECT * FROM products WHERE id=? AND is_available=1'); $stmt->execute([(int)$id]);
  if($p=$stmt->fetch()) { $p['qty']=$qty; $items[]=$p; } else unset($_SESSION['cart'][$id]);
}
?>
<section class="page-intro"><span class="eyebrow">TINGGAL SELANGKAH LAGI ♡</span><h1>Keranjang <span>belanja</span></h1><p>Periksa lagi pesanan favoritmu sebelum checkout.</p></section>
<?php if(!$items): ?><div class="empty-state large"><div>🛍️</div><h2>Keranjangmu masih kosong</h2><p>Yuk, cari makanan enak untuk menemani harimu.</p><a class="btn btn-primary" href="menu.php">Jelajahi menu</a></div>
<?php else: ?>
<form method="post" class="cart-panel"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update">
<?php $total=0; foreach($items as $p): $line=$p['price']*$p['qty']; $total+=$line; ?>
<div class="cart-row"><div class="cart-emoji"><?= e($p['emoji']) ?></div><div class="cart-details"><strong><?= e($p['name']) ?></strong><small><?= rupiah((int)$p['price']) ?> / item</small></div><input class="qty-input" type="number" min="0" max="20" name="qty[<?= (int)$p['id'] ?>]" value="<?= (int)$p['qty'] ?>"><strong><?= rupiah((int)$line) ?></strong><a class="remove-link" href="cart.php?remove=<?= (int)$p['id'] ?>" onclick="return confirm('Hapus item ini?')">×</a></div>
<?php endforeach; ?>
<div class="cart-actions"><button class="btn btn-outline">Perbarui keranjang</button><div class="cart-total"><span>Total</span><strong><?= rupiah((int)$total) ?></strong></div></div>
<a class="btn btn-primary checkout-btn" href="checkout.php">Lanjut checkout →</a></form>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>
