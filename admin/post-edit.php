<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$post = ['id'=>0,'title'=>'','slug'=>'','excerpt'=>'','content'=>'','cover_image_url'=>'','published'=>0];
if ($id) {
  $s = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
  $s->execute([$id]);
  $post = $s->fetch() ?: $post;
}

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') throw new Exception('Título é obrigatório.');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    $slug = unique_slug(slugify($slug), $post['id'] ?: null);
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $cover   = trim($_POST['cover_image_url'] ?? '');
    $published = isset($_POST['published']) ? 1 : 0;

    // Upload de capa (se enviado)
    if (!empty($_FILES['cover_file']['tmp_name'])) {
      $cover = upload_image_file($_FILES['cover_file']);
    }

    if ($post['id']) {
      $q = $pdo->prepare('UPDATE posts SET title=?,slug=?,excerpt=?,content=?,cover_image_url=?,published=? WHERE id=?');
      $q->execute([$title,$slug,$excerpt,$content,$cover,$published,$post['id']]);
    } else {
      $q = $pdo->prepare('INSERT INTO posts (title,slug,excerpt,content,cover_image_url,published) VALUES (?,?,?,?,?,?)');
      $q->execute([$title,$slug,$excerpt,$content,$cover,$published]);
    }
    header('Location: posts.php'); exit;
  } catch (Exception $e) { $err = $e->getMessage(); }
}

function upload_image_file($file) {
  if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Falha no upload.');
  if ($file['size'] > 5 * 1024 * 1024) throw new Exception('Imagem maior que 5MB.');
  $mime = mime_content_type($file['tmp_name']);
  $exts = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  if (!isset($exts[$mime])) throw new Exception('Formato não suportado.');
  $name = 'covers/' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $exts[$mime];
  $dest = __DIR__ . '/../uploads/' . $name;
  if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
  if (!move_uploaded_file($file['tmp_name'], $dest)) throw new Exception('Não foi possível salvar o arquivo.');
  return SITE_URL . '/uploads/' . $name;
}
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $post['id'] ? 'Editar' : 'Novo' ?> post</title>
<link rel="stylesheet" href="../assets/style.css?v=9">
<style>
  #editor{width:100%;min-height:420px;font-family:inherit;font-size:1rem;padding:1rem;border:1px solid #ddd;border-radius:.5rem;line-height:1.5}
  .editor-toolbar{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.4rem}
  .editor-toolbar button{padding:.35rem .7rem;border:1px solid #ccc;background:#fff;border-radius:.35rem;cursor:pointer;font-size:.9rem}
  .editor-toolbar button:hover{background:#f4f4f4}
  .editor-help{color:#666;font-size:.85rem;margin-top:.3rem}
</style>
</head>
<body>
<?php include __DIR__ . '/_nav.php'; ?>
<main class="container">
  <h1><?= $post['id'] ? 'Editar' : 'Novo' ?> post</h1>
  <?php if ($err): ?><p class="error"><?= e($err) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

    <label>Título<input name="title" required value="<?= e($post['title']) ?>"></label>
    <label>Slug (URL) — opcional<input name="slug" value="<?= e($post['slug']) ?>" placeholder="gerado automaticamente"></label>

    <label>Imagem de capa (URL)
      <input name="cover_image_url" value="<?= e($post['cover_image_url']) ?>" placeholder="https://... ou envie um arquivo abaixo">
    </label>
    <label>Ou enviar arquivo de capa
      <input type="file" name="cover_file" accept="image/*">
    </label>
    <?php if ($post['cover_image_url']): ?>
      <img src="<?= e($post['cover_image_url']) ?>" style="max-width:220px;border-radius:.5rem" alt="">
    <?php endif; ?>

    <label>Resumo<textarea name="excerpt" rows="2"><?= e($post['excerpt']) ?></textarea></label>

    <label>Conteúdo</label>
    <div class="editor-toolbar">
      <button type="button" data-wrap="**">Negrito</button>
      <button type="button" data-wrap="*">Itálico</button>
      <button type="button" data-prefix="## ">Título</button>
      <button type="button" data-prefix="### ">Subtítulo</button>
      <button type="button" data-prefix="- ">Lista</button>
      <button type="button" data-link="1">Link</button>
    </div>
    <textarea name="content" id="editor" placeholder="Escreva o conteúdo do post aqui..."><?= e($post['content']) ?></textarea>
    <p class="editor-help">Você pode usar HTML simples (&lt;p&gt;, &lt;strong&gt;, &lt;a href&gt;, &lt;img src&gt;) ou marcação simples: **negrito**, *itálico*, ## Título, - item de lista.</p>

    <label class="row"><input type="checkbox" name="published" <?= $post['published']?'checked':'' ?>> Publicar (visível no site)</label>

    <div>
      <button class="btn btn-primary" type="submit">Salvar</button>
      <a class="btn" href="posts.php">Cancelar</a>
    </div>
  </form>
</main>
<script>
(function(){
  var ta = document.getElementById('editor');
  document.querySelectorAll('.editor-toolbar button').forEach(function(btn){
    btn.addEventListener('click', function(){
      var start = ta.selectionStart, end = ta.selectionEnd;
      var sel = ta.value.substring(start, end);
      var before = ta.value.substring(0, start), after = ta.value.substring(end);
      var ins = sel;
      if (btn.dataset.wrap) { ins = btn.dataset.wrap + (sel||'texto') + btn.dataset.wrap; }
      else if (btn.dataset.prefix) { ins = btn.dataset.prefix + (sel||'texto'); }
      else if (btn.dataset.link) {
        var url = prompt('URL do link:', 'https://');
        if (!url) return;
        ins = '<a href="' + url + '">' + (sel||url) + '</a>';
      }
      ta.value = before + ins + after;
      ta.focus();
      ta.selectionStart = start; ta.selectionEnd = start + ins.length;
    });
  });
})();
</script>
</body></html>
