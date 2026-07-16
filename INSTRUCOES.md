# Instruções — Site Associação ALFA

Guia rápido para (1) administrar os posts/novidades e (2) garantir que os pagamentos do Stripe caem na **sua** conta.

---

## 1. Painel de administração

### 1.1. Primeiro acesso — criar o usuário admin

1. Depois de subir os arquivos na HostGator e criar o banco (ver `README.md`), acesse **uma vez**:

   ```
   https://alfaong.org.br/create-admin.php
   ```
2. Preencha **e-mail** e **senha** (mínimo 6 caracteres) e clique em *Criar admin*.
3. **APAGUE o arquivo `create-admin.php`** do servidor (cPanel → File Manager → botão direito → Delete). Isso é obrigatório por segurança — enquanto ele existir, qualquer pessoa pode criar admins.

### 1.2. Entrar no painel

- URL de login: `https://alfaong.org.br/admin/login.php`
- Use o e-mail e senha que você acabou de criar.

### 1.3. O que dá para fazer no painel

Ao logar você vê 3 cartões:

| Cartão | O que faz |
|---|---|
| **📝 Gerenciar posts** | Lista todas as novidades. Em cada linha há botões **Editar** e **Excluir**. |
| **➕ Novo post** | Formulário para criar uma nova novidade (título, imagem de capa, resumo, texto). |
| **⚙️ Dados de doação** | Atualiza os dados de PIX, conta bancária e o texto exibido na página “Apoiar”. |

### 1.4. Criar / editar um post

1. Vá em **📝 Gerenciar posts** → **Novo post** (ou clique em *Editar* num post existente).
2. Preencha:
   - **Título** — vira o título da notícia e a URL amigável.
   - **Imagem de capa** — envie um `.jpg` ou `.png` (é salva em `/uploads`).
   - **Resumo** — 1–2 linhas que aparecem no cartão da home.
   - **Conteúdo** — texto completo da matéria.
3. Marque **Publicado** para deixar visível no site. Se desmarcar, o post fica salvo mas some da home.
4. Clique em **Salvar**. Volte na home para conferir (dê `Ctrl+F5`).

### 1.5. Excluir um post

Em **📝 Gerenciar posts**, clique no botão **Excluir** da linha desejada e confirme. A ação é imediata e não tem lixeira — se quiser só esconder, edite e desmarque *Publicado*.

### 1.6. Trocar sua senha / criar outro admin

O painel atual não tem tela de “trocar senha” — a forma mais simples:

1. Suba de novo o arquivo `create-admin.php` (temporariamente).
2. Acesse `/create-admin.php`, informe o **mesmo e-mail** e a **nova senha** — ele sobrescreve.
3. **Apague o arquivo de novo.**

Para criar um segundo admin, mesma coisa, com outro e-mail.

---

## 2. Pagamentos via Stripe — para onde vai o dinheiro?

### 2.1. Como funciona neste site

O site **não tem conta Stripe embutida**. Ele apenas usa uma **chave secreta** (`STRIPE_SECRET_KEY`) que está escrita no arquivo `config.php`, no servidor. **Todo dinheiro doado cai automaticamente na conta Stripe dona dessa chave.**

Ou seja: se hoje você não sabe para qual conta o dinheiro vai, é porque não sabe de quem é a chave que está no `config.php`. Vamos descobrir e trocar.

### 2.2. Descobrir qual conta Stripe está recebendo hoje

1. No cPanel da HostGator abra o **File Manager** e edite `public_html/config.php`.
2. Procure a linha:
   ```php
   define('STRIPE_SECRET_KEY', 'sk_live_XXXXXXXXXXXXXXXXXXXX');
   ```
   - Se começar com `sk_test_` → está em **modo teste** (nenhum dinheiro real está entrando; são pagamentos de brincadeira).
   - Se começar com `sk_live_` → está em **modo produção** (dinheiro real).
3. Copie os **8 primeiros caracteres depois do `sk_live_`** (ex.: `sk_live_51NabCdEf...`).
4. Entre em cada conta Stripe que você suspeita ser sua em <https://dashboard.stripe.com>, vá em **Desenvolvedores → Chaves de API** e compare o prefixo. A conta cujo prefixo bater é a que está recebendo.
5. Se o prefixo não bater com nenhuma conta sua → a chave é de outra pessoa (ex.: a agência/desenvolvedor anterior). **Nesse caso o dinheiro NÃO está indo para você.** Troque imediatamente (passo 2.3).

Confirmação extra: em qualquer conta Stripe sua, veja **Pagamentos** no menu lateral — se as doações do site aparecerem lá, é essa a conta.

### 2.3. Trocar para a sua conta Stripe

**Pré-requisito:** ter uma conta em <https://dashboard.stripe.com/register> **ativada para pagamentos reais** (Stripe exige documentos: CNPJ da associação, dados bancários da associação, comprovante etc.). Enquanto a conta não estiver ativada, só funciona modo teste.

Passo a passo:

1. Logue na **sua** conta Stripe.
2. No canto superior direito confirme que o botão **“Visualizar dados de teste”** está **DESLIGADO** (você quer chaves de produção).
3. Vá em **Desenvolvedores → Chaves de API**.
4. Em **Chave secreta**, clique em **“Revelar chave de teste ativa”** (ou criar uma nova chave restrita). Copie a chave que começa com `sk_live_...`.
   > ⚠️ Nunca compartilhe essa chave com ninguém, não coloque em e-mail, WhatsApp ou GitHub. Ela é literalmente a senha da sua conta financeira.
5. No cPanel da HostGator → **File Manager** → edite `public_html/config.php`.
6. Substitua o valor antigo:
   ```php
   define('STRIPE_SECRET_KEY', 'sk_live_SUA_CHAVE_NOVA_AQUI');
   ```
   Salve o arquivo.
7. Faça uma doação de teste no site (ex.: R$ 5) com um cartão real seu. Em segundos ela deve aparecer em **Pagamentos** na sua Stripe. Depois é só estornar por lá.

### 2.4. Configurar os repasses (payouts) para a conta bancária certa

Trocar a chave só direciona o dinheiro para a **conta Stripe** certa. Para o dinheiro sair da Stripe e cair no **banco**:

1. Na sua conta Stripe → **Configurações → Contas bancárias e planejamento de pagamentos**.
2. Adicione a conta bancária da Associação ALFA (agência, conta, titular = CNPJ).
3. Defina o **cronograma de repasses** (diário, semanal ou manual).
4. Pronto — a Stripe transfere automaticamente o saldo para a conta configurada.

### 2.5. Boas práticas

- Nunca envie `config.php` por e-mail ou coloque no GitHub. Ele contém a chave da Stripe e a senha do banco de dados.
- Se desconfiar que a chave vazou, entre no dashboard Stripe → **Desenvolvedores → Chaves de API → Revogar** e gere uma nova. Atualize o `config.php`.
- Guarde e-mail/senha do admin do site e da conta Stripe em um gerenciador de senhas (Bitwarden, 1Password).

---

Qualquer erro que aparecer na tela, tira print e me manda — resolvo por aqui.
