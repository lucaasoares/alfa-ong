<?php
// Rode 1x no navegador para inserir os posts iniciais no banco (caso o
// install.sql já tenha sido importado antes desta atualização).
// Depois de rodar, APAGUE este arquivo.
require_once __DIR__ . '/includes/db.php';

$posts = [
  ['Criando Memórias', 'criando-memorias',
   'A Associação Alfa promoveu mais uma tarde de alegria com nossos atendidos, fortalecendo vínculos e criando lembranças.',
   '<p>A Associação Alfa promoveu mais uma tarde de alegria com nossos atendidos, fortalecendo vínculos e criando lembranças que ficarão para sempre no coração das crianças, adolescentes e famílias que participam de nossos projetos.</p>',
   'uploads/news-1.jpg'],
  ['Tecnologia que liberta', 'tecnologia-que-liberta',
   'O impacto do curso de Informática Básica na vida de crianças, adolescentes e jovens.',
   '<p>O curso de Informática Básica da Associação Alfa transforma vidas ao oferecer a jovens e crianças o acesso a ferramentas fundamentais para o mundo atual, ampliando oportunidades de estudo e trabalho.</p>',
   'uploads/news-2.jpg'],
  ['Juntos, semeamos o futuro', 'juntos-semeamos-o-futuro',
   'Conheça a missão da Associação Alfa.',
   '<p>Conheça a missão da Associação Alfa e faça parte dessa rede de afeto, transformando realidades com educação, cultura e cuidado.</p>',
   'uploads/news-3.jpg'],
];

$ins = $pdo->prepare('INSERT IGNORE INTO posts (title,slug,excerpt,content,cover_image_url,published) VALUES (?,?,?,?,?,1)');
$n = 0;
foreach ($posts as $p) { $ins->execute($p); $n += $ins->rowCount(); }

echo "<h1>Posts inseridos: $n</h1>";
echo '<p><a href="admin/posts.php">Ir para o painel</a></p>';
echo '<p><strong>Agora apague este arquivo (seed-news.php) do servidor.</strong></p>';
