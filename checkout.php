<?php
require 'config.php';
$cart=$_SESSION['cart'] ?? [];
if(!$cart) redirect('cart.php');
$items=[]; $total=0;
foreach($cart as $id=>$qty) {
  $stmt=$pdo->prepare('SELECT * FROM products WHERE id=? AND is_available=1'); $stmt->execute([(int)$id]);
  if($p=$stmt->fetch()) { $p['qty']=$qty; $p['subtotal']=$p['price']*$qty; $total+=$p['subtotal']; $items[]=$p; }
}
if(!$items) redirect('cart.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $name=trim($_POST['customer_name'] ?? ''); $phone=trim($_POST['phone'] ?? '');
  $note=trim($_POST['note'] ?? ''); $payment=$_POST['payment'] ?? 'cash';
  if($name==='' || $phone==='') $error='Nama dan nomor WhatsApp wajib diisi.';
  elseif(!in_array($payment,['cash','transfer'],true)) $error='Metode pembayaran tidak valid.';
  else {
    try {
      $pdo->beginTransaction();
      $code='SC'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
      $stmt=$pdo->prepare('INSERT INTO orders (order_code,customer_name,phone,note,payment_method,total,status) VALUES (?,?,?,?,?,?,?)');
      $stmt->execute([$code,$name,$phone,$note,$payment,$total,'pending']); $orderId=(int)$pdo->lastInsertId();
      $detail=$pdo->prepare('INSERT INTO order_items (order_id,product_id,product_name,price,quantity,subtotal) VALUES (?,?,?,?,?,?)');
      foreach($items as $p) $detail->execute([$orderId,$p['id'],$p['name'],$p['price'],$p['qty'],$p['subtotal']]);
      $pdo->commit(); unset($_SESSION['cart']); $_SESSION['last_order']=$code; redirect('orders.php?code='.urlencode($code));
    } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); $error='Pesanan belum berhasil disimpan. Coba lagi.'; }
  }
}
$pageTitle='Checkout'; require 'partials/header.php';
?>
<section class="page-intro"><span class="eyebrow">HAMPIR SELESAI ♡</span><h1>Checkout <span>pesanan</span></h1><p>Isi detail di bawah agar pesananmu bisa kami siapkan.</p></section>
<div class="checkout-layout"><form method="post" class="form-card"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><h2>Detail pemesan</h2>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<label>Nama lengkap<input required name="customer_name" value="<?= e($_POST['customer_name'] ?? '') ?>" placeholder="Nama kamu"></label>
<label>Nomor WhatsApp<input required name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx"></label>
<label>Catatan pesanan <small>(opsional)</small><textarea name="note" rows="3" placeholder="Contoh: tidak pedas, saus dipisah..."><?= e($_POST['note'] ?? '') ?></textarea></label>
<label>Metode pembayaran<select name="payment"><option value="cash">Bayar tunai saat mengambil</option><option value="transfer">Transfer (konfirmasi ke penjual)</option></select></label>
<button class="btn btn-primary full-width">Buat pesanan ♡</button></form>
<aside class="summary-card"><h2>Ringkasan</h2><?php foreach($items as $p): ?><div class="summary-line"><span><?= e($p['name']) ?> × <?= (int)$p['qty'] ?></span><strong><?= rupiah((int)$p['subtotal']) ?></strong></div><?php endforeach; ?><div class="summary-total"><span>Total pembayaran</span><strong><?= rupiah($total) ?></strong></div><small>Pesanan akan diproses setelah dikonfirmasi admin.</small></aside></div>
<?php require 'partials/footer.php'; ?>
