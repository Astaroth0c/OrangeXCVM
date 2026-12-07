# 🛒 OrangeLoja — Loja de Revenda secundária

A OrangeLoja é uma **loja completa para revendedores**, complementar ao painel de revenda que já existe no OrangeXCVM. Ela roda como aplicação PHP independente (mesma stack: PHP 8.x + MySQL/MariaDB) e fala com o painel principal **direto pela API admin** (`/panel_api.php`), usando um token de API — nenhuma linha do código do painel foi alterada para isso.

## O que ela faz

| Função | Como funciona |
| --- | --- |
| **Catálogo público** | O administrador cadastra produtos (linha IPTV, teste/trial, MAG, Enigma2) com preço em R$, duração, conexões e agrupamentos. |
| **Conta de revendedor** | Cadastro com aprovação opcional, login com proteção contra força bruta e sessão segura. |
| **Carteira** | O admin credita o saldo do revendedor após receber o PIX. Toda movimentação fica no extrato (créditos, compras e estornos). |
| **Compra automática** | O revendedor compra com o saldo; a loja debita e **cria a credencial no painel na hora** (usuário/senha ou MAC), guardando o resultado no pedido. |
| **Fluxo manual (PIX)** | Com a compra automática desligada, o pedido fica *Aguardando pagamento*; o admin confirma o PIX e aí a loja debita e cumpre. |
| **Estorno automático** | Se a API do painel recusar a criação, o valor volta para a carteira do revendedor e o pedido fica marcado como falhou. |
| **Auditoria** | Todo pedido guarda a resposta da API do painel; toda movimentação de carteira tem registro com autor. |

## Instalação

> Requisitos: PHP 8.1+ (extensões `pdo_mysql`, `curl`, `json`), MySQL/MariaDB e HTTPS no domínio da loja.

```bash
# 1. Criar o banco da loja (pode ser no mesmo servidor do painel)
mysql -u root -p -e "CREATE DATABASE orange_loja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p orange_loja < loja-revenda/schema.sql

# 2. Criar usuário do banco e apontar no config
cp loja-revenda/config.sample.php loja-revenda/config.php
nano loja-revenda/config.php    # dados do banco, URL do painel, base_url da loja

# 3. Criar o primeiro admin da loja
php loja-revenda/cli/admin.php criar "Seu Nome" admin@exemplo.com "SenhaForte123"

# 4. Publicar a pasta loja-revenda/ em um domínio/subdomínio com HTTPS
#    (vhost Nginx/Apache apontando a raiz para loja-revenda/)
```

### Configurar o token de API no painel

1. No painel OrangeXCVM, abra o **menu de perfil → Tokens de API** e crie um token.
2. Conceda apenas as permissões que a loja precisa: `create_line`, `create_mag`, `create_enigma` e leituras (`user_info`).
3. Na loja, vá em **Admin → Configurações**, informe a **URL do painel** e cole o **token**. O botão de conexão no painel admin da loja testa a API imediatamente.

## Segurança incluída

- Senhas com `password_hash` (bcrypt) e verificação com resposta em tempo constante;
- Proteção CSRF em todos os formulários (token por sessão);
- Sessão com cookie `httponly`/`samesite` e `secure` automático em HTTPS;
- Limite de tentativas de login por janela de tempo;
- PDO com prepared statements em todas as consultas;
- `.htaccess` bloqueando `config.php` e `schema.sql` na web;
- O token do painel fica só no servidor (banco/config) — nunca é exposto ao revendedor.

## Estrutura

```text
loja-revenda/
├─ index.php          # front controller (rotas ?r=...)
├─ config.sample.php  # modelo de configuração (copie para config.php)
├─ schema.sql         # tabelas MySQL da loja
├─ .htaccess          # protege config/schema
├─ src/               # Db (MySQL e SQLite), Auth, PanelApi, Store, helpers
├─ views/             # telas responsivas em pt-BR (catálogo, carteira, admin...)
├─ demo/              # modo demonstração SQLite (schema + seed)
└─ cli/admin.php      # criar/listar admins da loja
```

## 🧪 Modo demonstração (sem MySQL)

A loja tem um **modo demo com SQLite** para avaliar tudo em 1 minuto, sem MySQL nem painel real:

```bash
php loja-revenda/demo/seed.php        # cria demo/demo.sqlite com produtos e contas
php -S 0.0.0.0:8090 -t loja-revenda/  # sobe a loja em http://localhost:8090
```

Contas de demonstração:

- **Revendedor:** `demo@loja.local` / `demo12345` (saldo R$ 150,00)
- **Admin:** `admin@loja.local` / `admin12345`

Sem um painel na URL configurada, os pedidos mostram "Falha na conexão" ao cumprir (com estorno automático) — para o fluxo completo, aponte `panel_url`/`panel_api_key` para um OrangeXCVM real ou use o `config.php` de teste com `driver => sqlite`. É o mesmo modo usado nas capturas de tela do README principal.

## Roteiro de evolução (v2)

- Gateway PIX automático (pagamento → crédito instantâneo) — a v1 usa PIX manual com confirmação do admin, por ser confiável sem depender de terceiros;
- Notificações por e-mail/WhatsApp;
- Relatórios de vendas por período e exportação;
- Sub-contas para equipes do revendedor.
