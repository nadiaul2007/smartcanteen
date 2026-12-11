<?php
require 'config.php';
if(is_admin()) redirect('admin/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $stmt=$pdo->prepare('SELECT id,username,password_hash FROM admins WHERE username=?'); $stmt->execute([trim($_POST['username'] ?? '')]); $admin=$stmt->fetch();
  if($admin && password_verify($_POST['password'] ?? '',$admin['password_hash'])) {
    session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username']; redirect('admin/index.php');
  } else $error='Username atau password salah.';
}
$pageTitle='Login Admin'; require 'partials/header.php';
?>
<div class="login-wrap"><form method="post" class="form-card login-card"><div class="login-icon">🎀</div><span class="eyebrow">AREA PENGELOLA</span><h1>Welcome, Admin!</h1><p>Masuk untuk mengelola SmartCanteen.</p><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required placeholder="Username admin"></label><label>Password<input type="password" name="password" required placeholder="Password"></label><button class="btn btn-primary full-width">Login ♡</button><small class="muted">Akses admin hanya untuk pengelola kantin.</small></form></div>
<?php require 'partials/footer.php'; ?>
