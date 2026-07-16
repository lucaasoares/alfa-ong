<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (admin_login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
    header('Location: index.php'); exit;
  }
  $err = 'E-mail ou senha incorretos.';
}
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin — <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="../assets/style.css?v=9"></head>
<body class="auth-page">
<form method="post" class="auth-card">
  <h1>Painel Admin</h1>
  <?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
  <label>E-mail<input name="email" type="email" required autofocus></label>
  <label>Senha<input name="password" type="password" required></label>
  <button class="btn btn-primary" type="submit">Entrar</button>
  <p><a href="../index.php">← Voltar ao site</a></p>
</form>
</body></html>
