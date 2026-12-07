<?php

/**
 * OrangeLoja — layout compartilhado (header/footer) com CSS embutido.
 */

function loja_header(string $title, ?array $reseller, ?array $admin = null): void
{
    $storeName = e(loja_setting('store_name', 'OrangeLoja'));
    $isLogged = $reseller !== null || $admin !== null;
    ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — <?= $storeName ?></title>
<style>
:root {
  --bg: #0f1220; --card: #171b2d; --card2: #1e2338; --line: #2b3151;
  --text: #e7e9f2; --muted: #9aa1bd; --brand: #f5842a; --brand2: #ff9f57;
  --ok: #2fbf71; --err: #e5484d; --warn: #f0b429;
}
* { box-sizing: border-box; }
body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
  background: var(--bg); color: var(--text); line-height: 1.55; }
a { color: var(--brand2); text-decoration: none; }
header.nav { position: sticky; top: 0; background: rgba(15,18,32,.92); backdrop-filter: blur(8px);
  border-bottom: 1px solid var(--line); padding: .6rem clamp(1rem, 3vw, 2rem); display: flex;
  gap: 1rem; align-items: center; flex-wrap: wrap; z-index: 10; }
.logo { font-weight: 800; font-size: 1.15rem; letter-spacing: .2px; }
.logo span { color: var(--brand); }
nav.links { margin-left: auto; display: flex; gap: .75rem; flex-wrap: wrap; align-items: center; }
.balance { background: var(--card2); border: 1px solid var(--line); padding: .25rem .7rem;
  border-radius: 999px; font-size: .85rem; color: var(--muted); }
main { max-width: 1060px; margin: 1.5rem auto; padding: 0 clamp(1rem, 3vw, 2rem); }
h1 { font-size: clamp(1.4rem, 4vw, 2rem); margin: .2rem 0 1rem; }
h2 { font-size: clamp(1.1rem, 3vw, 1.4rem); }
.grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(min(260px, 100%), 1fr)); }
.card { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 1.1rem; }
.card h3 { margin: 0 0 .4rem; }
.price { font-size: 1.5rem; font-weight: 800; color: var(--brand); margin: .4rem 0; }
.meta { color: var(--muted); font-size: .88rem; }
.btn { display: inline-block; background: var(--brand); color: #17110a; font-weight: 700;
  border: none; border-radius: 10px; padding: .6rem 1.2rem; cursor: pointer; font-size: .95rem; }
.btn:hover { background: var(--brand2); }
.btn.sec { background: transparent; color: var(--text); border: 1px solid var(--line); }
.btn.sec:hover { border-color: var(--brand); color: var(--brand2); background: transparent; }
.btn.sm { padding: .3rem .7rem; font-size: .82rem; border-radius: 8px; }
.btn.danger { background: var(--err); color: #fff; }
table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 12px; overflow: hidden; }
.tbl-wrap { overflow-x: auto; }
th, td { text-align: left; padding: .6rem .8rem; border-bottom: 1px solid var(--line); font-size: .9rem; white-space: nowrap; }
th { color: var(--muted); font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .4px; }
.badge { display: inline-block; padding: .15rem .6rem; border-radius: 999px; font-size: .78rem; font-weight: 600; }
.badge.ok { background: rgba(47,191,113,.15); color: var(--ok); }
.badge.warn { background: rgba(240,180,41,.15); color: var(--warn); }
.badge.err { background: rgba(229,72,77,.15); color: var(--err); }
label { display: block; margin: .8rem 0 .25rem; color: var(--muted); font-size: .88rem; }
input[type=text], input[type=email], input[type=password], input[type=number], input[type=url], select, textarea {
  width: 100%; background: var(--card2); color: var(--text); border: 1px solid var(--line);
  border-radius: 10px; padding: .6rem .8rem; font-size: .95rem; }
.flash { border-radius: 10px; padding: .7rem 1rem; margin: .8rem 0; font-size: .92rem; }
.flash.success { background: rgba(47,191,113,.12); border: 1px solid rgba(47,191,113,.4); }
.flash.error { background: rgba(229,72,77,.12); border: 1px solid rgba(229,72,77,.4); }
.form-card { max-width: 460px; margin: 2rem auto; }
.copy { user-select: all; font-family: ui-monospace, monospace; background: var(--card2);
  padding: .25rem .5rem; border-radius: 6px; border: 1px solid var(--line); }
footer.site { text-align: center; color: var(--muted); font-size: .82rem; padding: 2rem 1rem 3rem; }
@media (max-width: 640px) {
  th, td { white-space: normal; }
  nav.links { width: 100%; }
}
</style>
</head>
<body>
<header class="nav">
  <a class="logo" href="?r=home"><span>🍊</span> <?= $storeName ?></a>
  <nav class="links">
    <?php if ($reseller !== null): ?>
      <span class="balance" title="Seu saldo disponível em reais">Saldo: <?= money((float) $reseller['balance']) ?></span>
      <a href="?r=painel" title="Visão geral das suas compras">Meu painel</a>
      <a href="?r=pedidos" title="Histórico dos seus pedidos">Pedidos</a>
      <a href="?r=carteira" title="Saldo, extrato e instruções de recarga">Carteira</a>
      <a href="?r=sair" title="Encerrar a sessão">Sair</a>
    <?php elseif ($admin !== null): ?>
      <a href="?r=admin" title="Visão geral da loja">Admin</a>
      <a href="?r=admin_produtos" title="Gerenciar catálogo de produtos">Produtos</a>
      <a href="?r=admin_revendedores" title="Revendedores e carteiras">Revendedores</a>
      <a href="?r=admin_pedidos" title="Pedidos e confirmações de pagamento">Pedidos</a>
      <a href="?r=admin_config" title="Painel, PIX e preferências">Configurações</a>
      <a href="?r=sair" title="Encerrar a sessão">Sair</a>
    <?php else: ?>
      <a href="?r=home" title="Ver produtos disponíveis">Catálogo</a>
      <a href="?r=login" title="Acessar sua conta">Entrar</a>
      <a href="?r=cadastro" class="btn sm" title="Abrir conta de revendedor">Criar conta</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php foreach (flash_get() as $f): ?>
  <div class="flash <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
<?php
}

function loja_footer(): void
{
    ?>
</main>
<footer class="site">OrangeLoja — loja de revenda do OrangeXCVM · 100% em português do Brasil</footer>
</body>
</html>
<?php
}
