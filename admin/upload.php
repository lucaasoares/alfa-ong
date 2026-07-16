<?php
// Endpoint de upload de imagem do editor (TinyMCE envia como multipart "file")
require_once __DIR__ . '/../includes/auth.php';
require_admin();
header('Content-Type: application/json');

if (empty($_FILES['file'])) { http_response_code(400); echo json_encode(['error'=>'sem arquivo']); exit; }
$f = $_FILES['file'];
if ($f['error'] !== UPLOAD_ERR_OK) { http_response_code(400); echo json_encode(['error'=>'erro upload']); exit; }
if ($f['size'] > 5*1024*1024) { http_response_code(400); echo json_encode(['error'=>'maior que 5MB']); exit; }
$mime = mime_content_type($f['tmp_name']);
$map = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
if (!isset($map[$mime])) { http_response_code(400); echo json_encode(['error'=>'formato inválido']); exit; }
$rel = 'content/' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $map[$mime];
$dest = __DIR__ . '/../uploads/' . $rel;
if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
if (!move_uploaded_file($f['tmp_name'], $dest)) { http_response_code(500); echo json_encode(['error'=>'não salvou']); exit; }
echo json_encode(['location' => SITE_URL . '/uploads/' . $rel]);
