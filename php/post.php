<?php
require_once __DIR__ . '/includes/helpers.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM posts WHERE slug = ? AND published = 1 LIMIT 1');
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) { http_response_code(404); }
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $post ? e($post['title']) : 'Post não encontrado' ?> — <?= e(SITE_NAME) ?></title>
<meta name="description" content="<?= e($post['excerpt'] ?? 'Post') ?>">
<?php if ($post && $post['cover_image_url']): ?>
  <meta property="og:image" content="<?= e($post['cover_image_url']) ?>">
<?php endif; ?>
<link rel="stylesheet" href="assets/style.css?v=8">
</head>
<body>
<?php include __DIR__ . '/_header.php'; ?>
<main class="container">
  <?php if (!$post): ?>
    <p>Post não encontrado. <a href="index.php">Voltar</a>.</p>
  <?php else: ?>
    <article class="post">
      <a href="index.php" class="back">&larr; Todas as novidades</a>
      <h1><?= e($post['title']) ?></h1>
      <p class="muted"><?= e(fmt_date($post['created_at'])) ?></p>
      <?php if ($post['cover_image_url']): ?>
        <img class="cover" src="<?= e($post['cover_image_url']) ?>" alt="">
      <?php endif; ?>
      <div class="post-content"><?= $post['content'] // HTML já sanitizado no editor ?></div>
    </article>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/_footer.php'; ?>
</body>
</html>
