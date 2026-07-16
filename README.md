# Associação ALFA — Site institucional (PHP)

Site institucional da **Associação Aliança da Família (ALFA)** com página inicial, notícias, página de doações (PIX + dados bancários PagSeguro) e um painel administrativo para publicar posts.

Stack: **PHP 7.4+ / 8.x**, **MySQL/MariaDB**, HTML/CSS puros. Não usa Node.js, npm, Composer nem framework — funciona em qualquer hospedagem compartilhada padrão (HostGator, Hostinger, cPanel etc.).

---

## 📂 Estrutura de pastas

```
/ (raiz do site)
├── index.php              Página inicial (hero, sobre, atividades, notícias, mapa, contato)
├── apoiar.php             Página de doação (PIX + dados bancários)
├── post.php               Página de leitura de um post
├── create-admin.php       Script para criar o 1º administrador (APAGAR depois de usar)
├── _header.php            Cabeçalho comum
├── _footer.php            Rodapé comum
├── config.example.php     Modelo de configuração (copiar para config.php)
├── install.sql            Script SQL para criar as tabelas
├── admin/
│   ├── login.php          Tela de login do admin
│   ├── logout.php
│   ├── index.php          Painel (lista de posts)
│   ├── post-new.php       Criar post
│   ├── post-edit.php      Editar post
│   └── post-delete.php    Excluir post
├── includes/
│   ├── db.php             Conexão PDO com o MySQL
│   ├── auth.php           Login / sessão do admin
│   └── helpers.php        Funções utilitárias (escape, slug, etc.)
├── assets/
│   └── style.css          Estilos do site
└── uploads/               Imagens (logo, mapa, fotos das seções, uploads de posts)
```

---

## 🔗 Links importantes

Substitua `seudominio.com.br` pelo seu domínio real (ex.: `alfaong.org.br`).

| O que | URL |
|---|---|
| Site público | `https://seudominio.com.br/` |
| Página de doação | `https://seudominio.com.br/apoiar.php` |
| **Criar 1º admin** (apagar depois!) | `https://seudominio.com.br/create-admin.php` |
| **Login do admin** | `https://seudominio.com.br/admin/login.php` |
| Painel do admin | `https://seudominio.com.br/admin/` (após logar) |

---

## 👤 Como criar / validar um administrador na hospedagem

O acesso ao painel é feito por e-mail + senha gravados na tabela `admins` do banco de dados. Não existe cadastro público — só quem tem acesso ao arquivo `create-admin.php` (ou ao phpMyAdmin) cria admins.

### Criando o primeiro admin (uso normal)

1. Suba o projeto na hospedagem e configure o banco (ver seção *Deploy*).
2. Acesse `https://seudominio.com.br/create-admin.php`.
3. Preencha **e-mail** e **senha** e envie.
   - O script apaga cadastros antigos com o mesmo e-mail e grava o novo com hash seguro (`password_hash`).
4. **APAGUE o arquivo `create-admin.php`** do servidor (File Manager → botão direito → Delete). Isso impede que qualquer pessoa crie admins depois.
5. Acesse `https://seudominio.com.br/admin/login.php` com o e-mail e senha cadastrados.

### Criar mais administradores depois

Como o `create-admin.php` foi apagado, use uma destas opções:

- **Opção A — Recriar o arquivo temporariamente**: suba o `create-admin.php` de novo, cadastre o novo admin e apague o arquivo em seguida.
- **Opção B — Via phpMyAdmin**: no cPanel → phpMyAdmin → banco do site → tabela `admins` → *Inserir*. Gere o hash da senha em qualquer gerador de `password_hash` do PHP (BCRYPT) e cole no campo `password_hash`.

### Resetar senha de um admin

- Reabrir o `create-admin.php` e cadastrar novamente com o mesmo e-mail (o script sobrescreve).
- Ou pelo phpMyAdmin, editar o registro na tabela `admins` e trocar o `password_hash`.

### O que o admin pode fazer no painel

- **Criar posts** com título, imagem de capa e conteúdo.
- **Editar posts** existentes.
- **Excluir posts**.
- Os posts publicados aparecem automaticamente na seção *Últimas Novidades* da home e podem ser abertos individualmente em `post.php?slug=...`.

---

## 💻 Como rodar o projeto na sua máquina

Você precisa de PHP 7.4+ e MySQL/MariaDB. O jeito mais fácil é usar **XAMPP** (Windows/Mac/Linux) ou **Laragon** (Windows).

### Passo a passo com XAMPP

1. Instale o XAMPP: <https://www.apachefriends.org/>.
2. Abra o **XAMPP Control Panel** e inicie **Apache** e **MySQL**.
3. Copie a pasta do projeto para dentro de `C:\xampp\htdocs\alfa` (ou `alfa` dentro de `htdocs`).
4. Abra <http://localhost/phpmyadmin> → *Novo* → crie o banco `alfa` (utf8mb4_unicode_ci).
5. Selecione o banco → aba *Importar* → envie o `install.sql`.
6. Na pasta do projeto, copie `config.example.php` para `config.php` e edite:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'alfa');
   define('DB_USER', 'root');
   define('DB_PASS', '');           // XAMPP padrão: senha vazia
   define('SITE_URL', 'http://localhost/alfa');
   ```
7. Abra <http://localhost/alfa/> → o site deve aparecer.
8. Abra <http://localhost/alfa/create-admin.php> e cadastre seu admin de teste.
9. Faça login em <http://localhost/alfa/admin/login.php>.

> **Laragon**: mesmo processo, mas coloque a pasta em `C:\laragon\www\alfa` e acesse <http://alfa.test/>.

---

## 🚀 Como publicar na HostGator (hospedagem compartilhada)

### 1. Preparar o arquivo do site
Baixe o `php-site.zip` gerado. **Não** suba `node_modules`, `package.json` nem `package-lock.json` — o site é 100% PHP, isso não é necessário.

### 2. Criar o banco de dados no cPanel
1. Entre no **cPanel** da HostGator.
2. Abra **Bancos de dados MySQL**.
3. Crie um banco (ex.: `usuario_alfa`) — a HostGator adiciona o prefixo do usuário automaticamente.
4. Crie um usuário MySQL (ex.: `usuario_alfaadm`) com uma senha forte.
5. Em **Adicionar usuário ao banco**, associe o usuário ao banco marcando **TODOS OS PRIVILÉGIOS**.
6. Anote: **nome do banco**, **usuário** e **senha** completos (com o prefixo do cPanel).

### 3. Importar as tabelas
1. Ainda no cPanel, abra o **phpMyAdmin**.
2. Selecione o banco criado na barra lateral.
3. Aba **Importar** → escolha o arquivo `install.sql` → **Executar**.

### 4. Enviar os arquivos do site
1. cPanel → **Gerenciador de Arquivos** → entre em `public_html/` (ou na pasta do domínio/subdomínio).
2. Clique em **Upload** e envie o `php-site.zip`.
3. Botão direito no zip → **Extract** → confirme a extração na mesma pasta.
4. Apague o `php-site.zip` depois de extraído.

### 5. Configurar o `config.php`
1. Ainda no Gerenciador de Arquivos, renomeie `config.example.php` → `config.php` (ou crie um novo `config.php`).
2. Edite (botão direito → Edit) e preencha:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'usuario_alfa');        // nome exato criado no cPanel
   define('DB_USER', 'usuario_alfaadm');     // usuário criado no cPanel
   define('DB_PASS', 'suaSenhaForte');       // senha do usuário MySQL
   define('SITE_URL', 'https://seudominio.com.br');
   ```
3. Salve.

### 6. Permissões
No Gerenciador de Arquivos, se necessário, ajuste:
- Pasta `uploads/` → **755** (Change Permissions).
- Arquivos dentro → **644**.

### 7. Criar o admin e testar
1. Acesse `https://seudominio.com.br/` — o site deve carregar.
2. Acesse `https://seudominio.com.br/create-admin.php` e cadastre o admin.
3. **APAGUE `create-admin.php` do servidor** logo em seguida.
4. Faça login em `https://seudominio.com.br/admin/login.php` e comece a publicar.

### Se aparecer HTTP 500 ou tela branca

Quase sempre é `config.php` ausente ou dados de banco errados. Para ver o erro real, crie um `.htaccess` na raiz do site com:

```
php_flag display_errors on
php_value error_reporting E_ALL
```

Recarregue e leia a mensagem que aparecer. Depois de resolver, **remova essas duas linhas** para não expor erros em produção.

---

## 🔒 Boas práticas de segurança

- Sempre apagar o `create-admin.php` depois de usar.
- Nunca comitar o `config.php` real (só o `config.example.php`).
- Usar HTTPS na hospedagem (a HostGator oferece Let's Encrypt gratuito em *SSL/TLS Status*).
- Trocar a senha do admin periodicamente.
- Manter o PHP na versão suportada mais recente disponível no cPanel (**Selector PHP** → 8.1 ou superior).

---

## 💳 Doações

A página `apoiar.php` mostra os dados fixos da conta da ONG (PagSeguro) e a chave PIX (telefone). Para alterar depois, basta editar o arquivo `apoiar.php` diretamente — não há integração com gateway de pagamento.

---

## 📧 Contato configurado no site

- E-mail: `alfaprojeto2020@gmail.com`
- Instagram: <https://www.instagram.com/associacaoalfa>
- Facebook: <https://www.facebook.com/share/18wWoNjmZ4/>

Para trocar, edite `index.php` (seção *Fale conosco*) e `_footer.php`.
