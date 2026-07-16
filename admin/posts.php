<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
  header('Location: posts.php'); exit;
}
$rows = $pdo->query('SELECT * FROM posts ORDER BY updated_at DESC')->fetchAll();
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Posts — Admin</title>
<link rel="stylesheet" href="../assets/style.css?v=9"></head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<main class="container">
  <div class="row-between">
    <h1>Posts</h1>
    <a class="btn btn-primary" href="post-edit.php">+ Novo</a>
  </div>
  <table class="table">
    <thead><tr><th>Título</th><th>Status</th><th>Atualizado</th><th></th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="4" class="muted center">Nenhum post ainda.</td></tr>
    <?php else: foreach ($rows as $p): ?>
      <tr>
        <td><strong><?= e($p['title']) ?></strong></td>
        <td><span class="badge <?= $p['published']?'ok':'draft' ?>"><?= $p['published']?'Publicado':'Rascunho' ?></span></td>
        <td class="muted"><?= e(date('d/m/Y H:i', strtotime($p['updated_at']))) ?></td>
        <td class="right">
          <a class="btn" href="post-edit.php?id=<?= $p['id'] ?>">Editar</a>
          <form method="post" style="display:inline" onsubmit="return confirm('Excluir este post?')">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button class="btn btn-danger">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</main>
</body></html>
