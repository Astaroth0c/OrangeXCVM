<?php

/** OrangeLoja — painel admin da loja */
loja_header($title, $reseller, $admin);

$pingOk = is_array($panelPing) && isset($panelPing['status']) && str_starts_with((string) $panelPing['status'], 'STATUS_SUCCESS');
?>
<h1>Administração da loja</h1>
<p class="meta">A loja vende aos revendedores e cumpre os pedidos automaticamente via API do painel principal.</p>

<div class="grid">
  <div class="card">
    <h3>Revendedores</h3>
    <div class="price"><?= (int) $stats['resellers'] ?></div>
    <a class="btn sec sm" href="?r=admin_revendedores" title="Gerenciar revendedores e carteiras">Gerenciar</a>
  </div>
  <div class="card">
    <h3>Pedidos</h3>
    <div class="price"><?= (int) $stats['orders'] ?></div>
    <a class="btn sec sm" href="?r=admin_pedidos" title="Ver todos os pedidos">Ver todos</a>
  </div>
  <div class="card">
    <h3>Vendas concluídas</h3>
    <div class="price"><?= money((float) $stats['revenue']) ?></div>
  </div>
  <div class="card">
    <h3>Painel principal</h3>
    <p class="meta">
      <?php if (!$pingOk): ?>
        <span class="badge err">Falha na conexão</span> — verifique a URL e o token em Configurações.
      <?php else: ?>
        <span class="badge ok">Conectado</span> — a API do painel responde normalmente.
      <?php endif; ?>
    </p>
    <a class="btn sec sm" href="?r=admin_config" title="Editar conexão com o painel">Configurar</a>
  </div>
</div>
<?php loja_footer(); ?>
