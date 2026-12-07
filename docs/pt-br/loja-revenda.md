# Loja de Revenda (OrangeLoja) — guia rápido

A **OrangeLoja** é a loja de revenda secundária que acompanha este repositório, na pasta `loja-revenda/`. Ela é uma aplicação PHP independente que vende para revendedores e **cumpre os pedidos direto na API admin do painel** (`/panel_api.php`), usando um token de API. Veja o guia completo em [`loja-revenda/README.md`](../../loja-revenda/README.md).

## Visão do fluxo

1. O **administrador da loja** cadastra produtos (linha, teste, MAG, Enigma2) com preço, duração, conexões e agrupamentos;
2. O **revendedor** cria conta, recebe saldo (PIX confirmado pelo admin) e compra no catálogo;
3. A loja **debita a carteira** e chama a API do painel para criar a credencial; se a API recusar, o valor é **estornado automaticamente**;
4. As credenciais aparecem no pedido do revendedor, prontas para entregar ao cliente final.

## Instalação em 4 passos

```bash
# 1. Banco da loja
mysql -u root -p -e "CREATE DATABASE orange_loja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p orange_loja < loja-revenda/schema.sql

# 2. Configuração
cp loja-revenda/config.sample.php loja-revenda/config.php
# edite: dados do MySQL, URL do painel e base_url da loja

# 3. Primeiro admin da loja
php loja-revenda/cli/admin.php criar "Nome" admin@exemplo.com "SenhaForte123"

# 4. Publique loja-revenda/ em um domínio com HTTPS
```

## Token de API

No painel: **menu de perfil → Tokens de API** — crie um token e conceda apenas `create_line`, `create_mag`, `create_enigma` e `user_info`. Cole o token na loja em **Admin → Configurações**; o painel admin da loja mostra imediatamente se a conexão com o painel está OK.
