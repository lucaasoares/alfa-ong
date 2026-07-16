<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="../assets/style.css?v=8"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<main class="container">
  <h1>Painel administrativo</h1>
  <div class="grid grid-2">
    <a class="card static" href="posts.php"><div class="card-body"><h3>📝 Gerenciar posts</h3><p>Editar as novidades do site.</p></div></a>
    <a class="card static" href="post-edit.php"><div class="card-body"><h3>➕ Novo post</h3><p>Publicar uma nova novidade.</p></div></a>
  </div>
</main>
</body></html>
