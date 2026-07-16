<?php require_once __DIR__ . '/includes/helpers.php'; ?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(SITE_NAME) ?> — Com amor, acolhimento e oportunidade</title>
<meta name="description" content="A Associação Alfa atua em Cotia/SP promovendo cultura, educação, saúde mental e inclusão digital para famílias em situação de vulnerabilidade.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css?v=8">
</head>
<body>
<?php include __DIR__ . '/_header.php'; ?>

<section class="hero" id="inicio" style="background-image:linear-gradient(rgba(0,0,0,.35),rgba(0,0,0,.55)),url('uploads/hero.jpg')">
  <div class="container hero-content">
    <h1>com amor, acolhimento<br>e oportunidade</h1>
    <p>Junte-se a nós e leve esperança a quem mais precisa.</p>
    <div class="hero-ctas">
      <a href="apoiar.php" class="btn btn-primary btn-lg">SEJA UM APOIADOR</a>
      <a href="#contato" class="btn btn-outline-light btn-lg">CONTATO</a>
    </div>
  </div>
</section>

<section class="section-about" id="sobre">
  <div class="container about-grid">
    <div>
      <h2 class="display">Associação<br>ALFA</h2>
      <p class="lead">A <strong>Associação Alfa</strong> é uma organização da sociedade civil <strong>localizada em Cotia/SP</strong>, que atua com foco na redução das desigualdades sociais, fortalecendo os vínculos familiares e promovendo o acesso à cultura, educação, saúde mental e tecnologia.</p>
      <p class="muted-p">Com ações voltadas ao atendimento de famílias em situação de vulnerabilidade, oferecemos oficinas, palestras, eventos comunitários e projetos de inclusão digital com impacto direto nas comunidades da região.</p>
      <a href="#atividades" class="link-cyan">Saiba Mais!</a>
    </div>
    <div class="about-logo">
      <div class="logo-frame">
        <img src="uploads/logo.png?v=8" alt="Logo Associação Alfa">
      </div>
    </div>
  </div>
</section>

<section class="section-atividades" id="atividades">
  <div class="container">
    <h2 class="display">Nossas Atividades</h2>
    <p class="subtitle">criamos caminhos de esperança e oportunidades reais para quem mais precisa</p>
    <p class="lead-cyan">Na Associação Alfa, acreditamos que a transformação social começa com ações concretas e contínuas. Nossos projetos são pensados para <strong>acolher, educar e empoderar</strong> crianças, adolescentes e famílias em situação de vulnerabilidade.</p>
    <div class="grid grid-3 atividades-grid">
      <div class="atividade-card">
        <img src="uploads/atividade-brinquedoteca.jpg" alt="Brinquedoteca">
        <div class="atividade-label">Brinquedoteca</div>
      </div>
      <div class="atividade-card">
        <img src="uploads/atividade-artes.jpg" alt="Artes e Artesanato">
        <div class="atividade-label">Artes e Artesanato</div>
      </div>
      <div class="atividade-card">
        <img src="uploads/atividade-informatica.jpg" alt="Informática Básica">
        <div class="atividade-label dark">Informática Básica</div>
      </div>
    </div>
  </div>
</section>

<section class="section-valores">
  <div class="container grid grid-3">
    <div class="valor-card">
      <h3>Nossa Missão</h3>
      <p>Promover assistência socioeducativa a pessoas em situação de vulnerabilidade, reafirmando sua cidadania e fortalecendo os vínculos familiares por meio de ações que geram dignidade, inclusão e transformação social.</p>
    </div>
    <div class="valor-card">
      <h3>Nossa Visão</h3>
      <p>Ser referência em assistência social por meio da construção de parcerias sólidas com os setores público, privado e sociedade civil, ampliando o impacto e a transformação nas comunidades atendidas.</p>
    </div>
    <div class="valor-card">
      <h3>Nossos valores</h3>
      <p><strong>1. ACOLHIMENTO</strong><br>Acolher todos com alegria e dar valor.</p>
      <p><strong>2. COLABORAÇÃO</strong><br>Todos nós juntos, responsáveis para achar soluções e alternativas e construir o novo.</p>
      <p><strong>3. TRANSPARÊNCIA</strong><br>Comunicar tudo de forma clara para construir e confiança.</p>
    </div>
  </div>
</section>

<section class="section-cta-pink">
  <div class="container cta-inner">
    <div>
      <h2>Seja o elo que transforma vidas.<br>Apadrinhe a Associação Alfa!</h2>
      <p>Sua contribuição mensal sustenta nossas oficinas, eventos e projetos de inclusão.<br>Faça parte dessa rede de afeto e oportunidade.</p>
    </div>
    <a href="apoiar.php" class="btn btn-cyan btn-lg">APADRINHAR</a>
  </div>
</section>

<section class="section-novidades" id="novidades">
  <div class="container">
    <h2 class="display">Últimas Novidades</h2>
    <div class="grid grid-3">
      <?php
        $stmt = $pdo->query('SELECT * FROM posts WHERE published = 1 ORDER BY created_at DESC LIMIT 6');
        $posts = $stmt->fetchAll();
        // Fallback demo cards when there are no posts yet
        if (!$posts) {
          $posts = [
            ['slug'=>'#','title'=>'Criando Memórias','excerpt'=>'A Associação Alfa promoveu mais uma tarde de alegria com nossos atendidos, fortalecendo vínculos e criando lembranças.','cover_image_url'=>'uploads/news-1.jpg','created_at'=>date('Y-m-d')],
            ['slug'=>'#','title'=>'Tecnologia que liberta','excerpt'=>'O impacto do curso de Informática Básica na vida de crianças, adolescentes e jovens.','cover_image_url'=>'uploads/news-2.jpg','created_at'=>date('Y-m-d'), 'highlight'=>true],
            ['slug'=>'#','title'=>'Juntos, semeamos o futuro','excerpt'=>'Conheça a missão da Associação Alfa.','cover_image_url'=>'uploads/news-3.jpg','created_at'=>date('Y-m-d')],
          ];
        }
        foreach ($posts as $p): ?>
        <a class="news-card" href="<?= $p['slug'] === '#' ? '#' : 'post.php?slug=' . e($p['slug']) ?>">
          <?php if (!empty($p['cover_image_url'])): ?>
            <img src="<?= e($p['cover_image_url']) ?>" alt="">
          <?php endif; ?>
          <h3 class="<?= !empty($p['highlight']) ? 'accent-pink' : '' ?>"><?= e($p['title']) ?></h3>
          <p><?= e($p['excerpt']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section-onde">
  <div class="container onde-grid">
    <div class="onde-map">
      <img src="uploads/mapa.png" alt="Mapa da América do Sul destacando Cotia, São Paulo" style="max-width:100%;height:auto;display:block;margin:0 auto">
    </div>
    <div>
      <h2 class="display">Onde<br>Operamos</h2>
      <div class="pink-underline"></div>
      <p>Nossa atuação se concentra nas regiões periféricas de Cotia – SP, onde famílias enfrentam desafios relacionados à vulnerabilidade social, acesso limitado a serviços essenciais, dificuldades educacionais e a ausência de políticas públicas estruturadas.</p>
      <p>Por meio de nossas ações, buscamos <strong>reduzir desigualdades, fortalecer vínculos familiares e promover o desenvolvimento humano e comunitário</strong>, levando cultura, saúde emocional, educação e tecnologia às comunidades que mais precisam.</p>
      <p>Cotia é nosso ponto de partida, mas nosso propósito é ampliar o alcance e o impacto das nossas iniciativas, <strong>inspirando outras regiões a transformarem realidades com afeto, estratégia e compromisso social</strong>.</p>
    </div>
  </div>
</section>

<section class="section-parceiros">
  <div class="container">
    <h2 class="display center">Empresas Parceiras</h2>
    <div class="grid grid-4 parceiros-grid">
      <?php foreach (['Solidarizando','Line Service','Instituto da Criança','Ultragaz'] as $parceiro): ?>
        <div class="parceiro-card"><?= e($parceiro) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section-contato" id="contato">
  <div class="container contato-grid">
    <div class="contato-logo">
      <div class="logo-frame">
        <img src="uploads/logo.png?v=8" alt="Associação Alfa">
      </div>
    </div>
    <div>
      <h2 class="display">Fale conosco</h2>
      <p>Para nos conhecer e fazer parte da nossa grande família, para ter todas as informações que você quer, para doar e ser protagonista do nosso grande sonho que salva muitas vidas!</p>
      <ul class="contato-list">
        <li><span class="ico">📞</span> 11 94424-8814</li>
        <li><span class="ico">✉️</span> alfaprojeto2020@gmail.com</li>
        <li><span class="ico">📍</span> Rua Alagoinhas, 191 – Jardim Araruama, Cotia – São Paulo – BR</li>
      </ul>
      <div class="social">
        <a href="https://www.instagram.com/associacaoalfa?igsh=MXh4ejJ4aW9vaGRkbw==" target="_blank" rel="noopener" class="social-btn social-ig" aria-label="Instagram">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>
        </a>
        <a href="https://www.facebook.com/share/18wWoNjmZ4/" target="_blank" rel="noopener" class="social-btn social-fb" aria-label="Facebook">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.7c0-.9.3-1.6 1.6-1.6h1.6V4.2C16.4 4.1 15.4 4 14.3 4c-2.3 0-3.8 1.4-3.8 3.9v2.9H8v3.2h2.5V22h3z"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/_footer.php'; ?>
</body>
</html>
