<?php
require_once __DIR__ . '/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function slugify($str) {
  $str = mb_strtolower(trim($str), 'UTF-8');
  $str = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
  $str = preg_replace('/[^a-z0-9]+/', '-', $str);
  $str = trim($str, '-');
  return $str ?: 'post-' . time();
}

function unique_slug($base, $ignore_id = null) {
  global $pdo;
  $slug = $base; $i = 2;
  while (true) {
    $q = $pdo->prepare('SELECT id FROM posts WHERE slug = ? AND (id <> ? OR ? IS NULL) LIMIT 1');
    $q->execute([$slug, $ignore_id ?? 0, $ignore_id]);
    if (!$q->fetch()) return $slug;
    $slug = $base . '-' . $i++;
  }
}

function get_setting($key, $default = '') {
  global $pdo;
  $s = $pdo->prepare('SELECT v FROM settings WHERE k = ?');
  $s->execute([$key]);
  $r = $s->fetch();
  return $r ? $r['v'] : $default;
}

function set_setting($key, $value) {
  global $pdo;
  $s = $pdo->prepare('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)');
  $s->execute([$key, $value]);
}

function all_settings() {
  global $pdo;
  $out = [];
  foreach ($pdo->query('SELECT k, v FROM settings') as $r) $out[$r['k']] = $r['v'];
  return $out;
}

// Formatação de data em pt-BR
function fmt_date($iso) {
  $ts = strtotime($iso);
  $meses = ['jan','fev','mar','abr','mai','jun','jul','ago','set','out','nov','dez'];
  return date('d', $ts) . ' de ' . $meses[(int)date('n', $ts)-1] . ' de ' . date('Y', $ts);
}
