<?php
require_once __DIR__ . '/includes/helpers.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Faça sua doação — <?= e(SITE_NAME) ?></title>
<meta name="description" content="Contribua com a Associação ALFA por transferência ou PIX. Sua doação transforma vidas em Cotia/SP.">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css?v=9">
</head>
<body>
<?php include __DIR__ . '/_header.php'; ?>

<main class="container donate-page">
  <div class="center">
    <span class="pill-pink">💖 Seja um apoiador</span>
    <h1 class="display">Faça sua doação</h1>
    <p class="muted">Sua contribuição transforma vidas em Cotia/SP. Toda ajuda é bem-vinda.</p>
  </div>

  <div class="grid grid-2" style="margin-top:2rem">
    <div class="donate-card small-card">
      <h2>🏦 Transferência bancária</h2>
      <p><strong>Banco:</strong> 290 — PagSeguro Internet Instituição de Pagamento S.A.</p>
      <p><strong>Agência:</strong> 0001</p>
      <p><strong>Conta:</strong> 77479420-0</p>
      <p><strong>Tipo:</strong> Conta de pagamento</p>
      <p><strong>CNPJ:</strong> 40.733.455/0001-30</p>
      <p><strong>Titular:</strong> Associação Aliança da Família</p>
    </div>
    <div class="donate-card small-card">
      <h2>🟢 PIX</h2>
      <p><strong>Chave (Telefone):</strong> <code>11 97493-1199</code></p>
      <p><strong>Beneficiário:</strong> Associação Aliança da Família</p>
      <p><strong>Instituição:</strong> PagSeguro (290)</p>
      <p class="muted small">Use a chave acima no app do seu banco para transferir via PIX.</p>
    </div>
  </div>

  <p class="center muted" style="margin-top:2rem">Após a doação, se desejar recibo, envie o comprovante para o e-mail de contato disponível no rodapé.</p>
</main>

<?php include __DIR__ . '/_footer.php'; ?>
</body>
</html>
