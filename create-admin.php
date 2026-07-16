<?php
// Rode UMA vez pelo navegador para criar o primeiro admin, depois APAGUE este arquivo.
require_once __DIR__ . '/includes/db.php';

$done = false; $err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    // Garante que a tabela de administradores exista e que o campo do hash
    // tenha tamanho suficiente mesmo se o banco foi criado com uma versão antiga.
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
      id INT AUTO_INCREMENT PRIMARY KEY,
      email VARCHAR(190) NOT NULL,
      password_hash VARCHAR(255) NOT NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    try {
      $pdo->exec('ALTER TABLE admins MODIFY password_hash VARCHAR(255) NOT NULL');
    } catch (Throwable $ignored) {}

    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
      throw new Exception('E-mail inválido ou senha com menos de 6 caracteres.');
    }

    $hash = password_hash($pass, PASSWORD_BCRYPT);

    // Remove cadastros duplicados/antigos do mesmo e-mail antes de recriar.
    // Isso corrige o caso em que o login pega uma senha antiga cadastrada antes.
    $delete = $pdo->prepare('DELETE FROM admins WHERE LOWER(email) = ?');
    $delete->execute([$email]);

    $stmt = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
    $stmt->execute([$email, $hash]);

    $check = $pdo->prepare('SELECT password_hash FROM admins WHERE LOWER(email) = ? ORDER BY id DESC LIMIT 1');
    $check->execute([$email]);
    $saved = $check->fetch();

    if (!$saved || !password_verify($pass, $saved['password_hash'])) {
      throw new Exception('O admin foi salvo, mas a senha não validou. Confira se a coluna password_hash está como VARCHAR(255).');
    }

    $done = true;
  } catch (Exception $e) { $err = $e->getMessage(); }
}
?>
<!doctype html><meta charset="utf-8">
<title>Criar admin</title>
<style>body{font-family:system-ui;max-width:480px;margin:4rem auto;padding:1rem}
input{width:100%;padding:.6rem;margin:.3rem 0 1rem;border:1px solid #ccc;border-radius:.4rem}
button{padding:.6rem 1rem;background:#0a58ff;color:#fff;border:0;border-radius:.4rem;cursor:pointer}
.ok{background:#e6ffe6;padding:1rem;border-radius:.5rem}
.err{background:#ffe6e6;padding:1rem;border-radius:.5rem}</style>
<h1>Criar conta admin</h1>
<?php if ($done): ?>
  <div class="ok">✅ Admin criado/atualizado. <strong>APAGUE este arquivo (create-admin.php) do servidor agora!</strong><br>
  <a href="admin/login.php">Ir para o login</a></div>
<?php else: ?>
  <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <form method="post">
    <label>E-mail<input name="email" type="email" required></label>
    <label>Senha (mín. 6 caracteres)<input name="password" type="password" required minlength="6"></label>
    <button>Criar admin</button>
  </form>
  <p style="color:#a00"><strong>Atenção:</strong> apague este arquivo após criar o admin.</p>
<?php endif; ?>
