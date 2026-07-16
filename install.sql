-- Rode este SQL uma única vez no phpMyAdmin do HostGator
-- (Bancos de dados MySQL > phpMyAdmin > aba SQL)

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  excerpt TEXT NULL,
  content MEDIUMTEXT NULL,
  cover_image_url VARCHAR(500) NULL,
  published TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(64) PRIMARY KEY,
  v TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings (k, v) VALUES
  ('pix_tipo', 'Telefone'),
  ('pix_chave', ''),
  ('pix_beneficiario', 'Associação ALFA'),
  ('banco_nome', ''),
  ('banco_agencia', ''),
  ('banco_conta', ''),
  ('banco_titular', 'Associação ALFA'),
  ('mensagem_apoio', 'Sua doação transforma vidas. Obrigado por apoiar a ALFA!')
ON DUPLICATE KEY UPDATE v = v;


-- Posts iniciais (exemplos que aparecem em "Últimas Novidades").
-- Você pode editar ou apagar depois pelo painel /admin/posts.php
INSERT INTO posts (title, slug, excerpt, content, cover_image_url, published) VALUES
  ('Criando Memórias', 'criando-memorias',
   'A Associação Alfa promoveu mais uma tarde de alegria com nossos atendidos, fortalecendo vínculos e criando lembranças.',
   '<p>A Associação Alfa promoveu mais uma tarde de alegria com nossos atendidos, fortalecendo vínculos e criando lembranças que ficarão para sempre no coração das crianças, adolescentes e familias que participam de nossos projetos.</p>',
   'uploads/news-1.jpg', 1),
  ('Tecnologia que liberta', 'tecnologia-que-liberta',
   'O impacto do curso de Informática Básica na vida de crianças, adolescentes e jovens.',
   '<p>O curso de Informática Básica da Associação Alfa transforma vidas ao oferecer a jovens e crianças o acesso a ferramentas fundamentais para o mundo atual, ampliando oportunidades de estudo e trabalho.</p>',
   'uploads/news-2.jpg', 1),
  ('Juntos, semeamos o futuro', 'juntos-semeamos-o-futuro',
   'Conheça a missão da Associação Alfa.',
   '<p>Conheça a missão da Associação Alfa e faça parte dessa rede de afeto, transformando realidades com educação, cultura e cuidado.</p>',
   'uploads/news-3.jpg', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- O primeiro admin é criado pelo arquivo create-admin.php (rode 1x no navegador).
