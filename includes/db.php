<?php
// Se config.php não existir, mostra mensagem clara em vez de tela branca.
if (!file_exists(__DIR__ . '/../config.php')) {
  http_response_code(500);
  echo '<!doctype html><meta charset="utf-8"><title>Configuração pendente</title>';
  echo '<div style="font-family:system-ui;max-width:640px;margin:60px auto;padding:24px;border:1px solid #ddd;border-radius:8px;background:#fff8f0">';
  echo '<h1 style="color:#c92a2a;margin-top:0">Configuração pendente</h1>';
  echo '<p>O arquivo <code>config.php</code> ainda não existe no servidor.</p>';
  echo '<p><strong>Como resolver:</strong></p><ol>';
  echo '<li>No cPanel &rarr; File Manager, copie <code>config.example.php</code> como <code>config.php</code>.</li>';
  echo '<li>Edite o novo <code>config.php</code> e preencha os dados do banco MySQL (DB_HOST, DB_NAME, DB_USER, DB_PASS).</li>';
  echo '<li>No cPanel &rarr; phpMyAdmin, importe o arquivo <code>install.sql</code> no banco criado.</li>';
  echo '<li>Recarregue esta página.</li></ol>';
  echo '</div>';
  exit;
}

require_once __DIR__ . '/../config.php';

try {
  $pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ]
  );
} catch (Throwable $e) {
  http_response_code(500);
  echo '<!doctype html><meta charset="utf-8"><title>Erro de banco</title>';
  echo '<div style="font-family:system-ui;max-width:640px;margin:60px auto;padding:24px;border:1px solid #ddd;border-radius:8px;background:#fff5f5">';
  echo '<h1 style="color:#c92a2a;margin-top:0">Não foi possível conectar ao banco</h1>';
  echo '<p>Verifique <code>config.php</code>: <code>DB_HOST</code>, <code>DB_NAME</code>, <code>DB_USER</code>, <code>DB_PASS</code>.</p>';
  echo '<p>Confirme também que já importou o <code>install.sql</code> no phpMyAdmin.</p>';
  if (defined('DEBUG') && DEBUG) {
    echo '<pre style="background:#111;color:#eee;padding:12px;border-radius:6px;overflow:auto">' .
         htmlspecialchars($e->getMessage()) . '</pre>';
  }
  echo '</div>';
  exit;
}
