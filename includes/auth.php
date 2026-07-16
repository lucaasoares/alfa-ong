<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
  session_name(SESSION_NAME);
  session_start();
}

function current_admin() {
  return $_SESSION['admin'] ?? null;
}

function require_admin() {
  if (!current_admin()) {
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
  }
}

function admin_login($email, $password) {
  global $pdo;
  $email = strtolower(trim($email));

  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    return false;
  }

  // Busca todos os registros com esse e-mail porque alguns servidores podem ter
  // ficado com cadastros duplicados de testes anteriores. O login deve aceitar
  // o cadastro correto/mais recente, não travar no primeiro registro antigo.
  $stmt = $pdo->prepare('SELECT * FROM admins WHERE LOWER(email) = ? ORDER BY id DESC');
  $stmt->execute([$email]);

  while ($row = $stmt->fetch()) {
    if (!empty($row['password_hash']) && password_verify($password, $row['password_hash'])) {
      $_SESSION['admin'] = ['id' => $row['id'], 'email' => $row['email']];
      session_regenerate_id(true);
      return true;
    }
  }

  return false;
}

function admin_logout() {
  $_SESSION = [];
  session_destroy();
}

function csrf_token() {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}

function csrf_check() {
  $t = $_POST['_csrf'] ?? '';
  if (!hash_equals($_SESSION['csrf'] ?? '', $t)) {
    http_response_code(400);
    die('Requisição inválida (CSRF).');
  }
}
