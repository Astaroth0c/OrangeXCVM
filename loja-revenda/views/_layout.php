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
<meta name="description" content="OrangeLoja — loja de revenda integrada ao OrangeXCVM: catálogo, carteira e pedidos cumpridos automaticamente pela API do painel.">
<meta property="og:title" content="<?= e($title) ?> — <?= $storeName ?>">
<meta property="og:description" content="Catálogo, carteira e pedidos automáticos para revendedores.">
<meta property="og:type" content="website">
<title><?= e($title) ?> — <?= $storeName ?></title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍊</text></svg>">
<style>
:root {
  --bg: #0d101e; --card: #161b2e; --card2: #1e2440; --line: #2a3052;
  --text: #eceef7; --muted: #9aa1bd; --brand: #f5842a; --brand2: #ff9f57;
  --ok: #2fbf71; --err: #e5484d; --warn: #f0b429;
  --glow: rgba(245, 132, 42, .16);
}
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
  color: var(--text); line-height: 1.6;
  background:
    radial-gradient(1100px 500px at 85% -10%, var(--glow), transparent 60%),
    radial-gradient(900px 420px at -10% 110%, rgba(46, 82, 168, .18), transparent 60%),
    var(--bg);
  background-attachment: fixed;
}
a { color: var(--brand2); text-decoration: none; transition: color .15s ease; }
a:hover { color: #ffb87e; }
::selection { background: rgba(245, 132, 42, .35); }

/* ── Cabeçalho ─────────────────────────────────────── */
header.nav { position: sticky; top: 0; z-index: 10;
  background: rgba(13, 16, 30, .78); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--line); padding: .65rem clamp(1rem, 3vw, 2rem);
  display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
.logo { font-weight: 800; font-size: 1.2rem; letter-spacing: .2px; display: inline-flex; align-items: center; gap: .45rem; }
.logo span { color: var(--brand); filter: drop-shadow(0 0 6px rgba(245, 132, 42, .45)); }
nav.links { margin-left: auto; display: flex; gap: .8rem; flex-wrap: wrap; align-items: center; }
nav.links > a { color: var(--muted); font-weight: 500; padding: .25rem .2rem; }
nav.links > a:hover { color: var(--brand2); }
.balance { background: linear-gradient(135deg, rgba(245, 132, 42, .16), rgba(245, 132, 42, .06));
  border: 1px solid rgba(245, 132, 42, .4); padding: .3rem .85rem; border-radius: 999px;
  font-size: .86rem; font-weight: 600; color: #ffcf9e; }

/* ── Estrutura ─────────────────────────────────────── */
main { max-width: 1080px; margin: 2rem auto; padding: 0 clamp(1rem, 3vw, 2rem); }
h1 { font-size: clamp(1.5rem, 4vw, 2.1rem); margin: .2rem 0 1.1rem; letter-spacing: -.3px; }
h2 { font-size: clamp(1.15rem, 3vw, 1.45rem); }
.grid { display: grid; gap: 1.1rem; grid-template-columns: repeat(auto-fill, minmax(min(262px, 100%), 1fr)); }
.card { background: linear-gradient(180deg, var(--card), rgba(22, 27, 46, .6));
  border: 1px solid var(--line); border-radius: 16px; padding: 1.2rem;
  box-shadow: 0 4px 18px rgba(0, 0, 0, .25); transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease; }
a.card:hover, .card.hoverable:hover { transform: translateY(-3px); border-color: rgba(245, 132, 42, .55);
  box-shadow: 0 10px 26px rgba(245, 132, 42, .12); }
.card h3 { margin: 0 0 .45rem; font-size: 1.05rem; }
.price { font-size: 1.65rem; font-weight: 800; margin: .5rem 0 .2rem;
  background: linear-gradient(90deg, var(--brand), var(--brand2)); -webkit-background-clip: text;
  background-clip: text; color: transparent; }
.meta { color: var(--muted); font-size: .88rem; }

/* ── Botões ────────────────────────────────────────── */
.btn { display: inline-block; background: linear-gradient(135deg, var(--brand), #e0761c);
  color: #17110a; font-weight: 700; border: none; border-radius: 11px; padding: .62rem 1.25rem;
  cursor: pointer; font-size: .95rem; box-shadow: 0 3px 12px rgba(245, 132, 42, .3);
  transition: transform .15s ease, box-shadow .15s ease, filter .15s ease; }
.btn:hover { filter: brightness(1.08); box-shadow: 0 5px 16px rgba(245, 132, 42, .42); transform: translateY(-1px); }
.btn:active { transform: translateY(0); }
.btn.sec { background: transparent; color: var(--text); border: 1px solid var(--line); box-shadow: none; }
.btn.sec:hover { border-color: var(--brand); color: var(--brand2); background: rgba(245, 132, 42, .07); }
.btn.sm { padding: .3rem .75rem; font-size: .82rem; border-radius: 9px; box-shadow: none; }
.btn.danger { background: linear-gradient(135deg, var(--err), #c73a3e); color: #fff; }

/* ── Tabelas ───────────────────────────────────────── */
table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 14px; overflow: hidden;
  box-shadow: 0 4px 18px rgba(0, 0, 0, .22); }
.tbl-wrap { overflow-x: auto; border-radius: 14px; }
th, td { text-align: left; padding: .65rem .85rem; border-bottom: 1px solid var(--line); font-size: .9rem; white-space: nowrap; }
th { color: var(--muted); font-weight: 600; font-size: .78rem; text-transform: uppercase; letter-spacing: .5px;
  background: rgba(30, 36, 64, .55); }
tbody tr:hover { background: rgba(245, 132, 42, .05); }
tbody tr:last-child td { border-bottom: none; }

/* ── Badges e mensagens ────────────────────────────── */
.badge { display: inline-block; padding: .18rem .65rem; border-radius: 999px; font-size: .78rem; font-weight: 700; }
.badge.ok { background: rgba(47, 191, 113, .15); color: var(--ok); border: 1px solid rgba(47, 191, 113, .35); }
.badge.warn { background: rgba(240, 180, 41, .15); color: var(--warn); border: 1px solid rgba(240, 180, 41, .35); }
.badge.err { background: rgba(229, 72, 77, .15); color: var(--err); border: 1px solid rgba(229, 72, 77, .35); }
.flash { border-radius: 12px; padding: .75rem 1.05rem; margin: .9rem 0; font-size: .92rem; }
.flash.success { background: rgba(47, 191, 113, .12); border: 1px solid rgba(47, 191, 113, .4); }
.flash.error { background: rgba(229, 72, 77, .12); border: 1px solid rgba(229, 72, 77, .4); }

/* ── Formulários ───────────────────────────────────── */
label { display: block; margin: .85rem 0 .3rem; color: var(--muted); font-size: .88rem; }
input[type=text], input[type=email], input[type=password], input[type=number], input[type=url], select, textarea {
  width: 100%; background: var(--card2); color: var(--text); border: 1px solid var(--line);
  border-radius: 11px; padding: .65rem .85rem; font-size: .95rem; transition: border-color .15s ease, box-shadow .15s ease; }
input:focus, select:focus, textarea:focus { outline: none; border-color: var(--brand);
  box-shadow: 0 0 0 3px rgba(245, 132, 42, .18); }
.form-card { max-width: 460px; margin: 2.2rem auto; }

/* ── Credenciais e blocos de código ────────────────── */
.copy { user-select: all; font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
  background: rgba(30, 36, 64, .8); padding: .28rem .6rem; border-radius: 8px;
  border: 1px solid rgba(245, 132, 42, .35); color: #ffcf9e; }
footer.site { text-align: center; color: var(--muted); font-size: .82rem; padding: 2.2rem 1rem 3rem;
  border-top: 1px solid var(--line); margin-top: 2.5rem; }
@media (prefers-reduced-motion: reduce) {
  * { transition: none !important; }
}
@media (max-width: 640px) {
  th, td { white-space: normal; }
  nav.links { width: 100%; }
  main { margin-top: 1.2rem; }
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
