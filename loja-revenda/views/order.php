<?php

/** OrangeLoja — detalhes de um pedido */
loja_header($title, $reseller);

$statusBadge = ['fulfilled' => 'ok', 'paid' => 'warn', 'pending_payment' => 'warn', 'failed' => 'err', 'cancelled' => 'err'][$order['status']] ?? 'warn';
?>
<h1>Pedido #<?= (int) $order['id'] ?></h1>
<p><span class="badge <?= $statusBadge ?>" title="Situação atual do pedido"><?= e(\OrangeLoja\order_status($order['status'])) ?></span></p>

<div class="card" style="max-width:560px">
  <h2><?= e($order['product_name']) ?></h2>
  <p class="meta">Valor: <?= money((float) $order['amount']) ?> · Criado em <?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></p>

  <?php if ($order['status'] === 'fulfilled'): ?>
    <h2 style="margin-top:1.4rem">Credenciais</h2>
    <?php if (in_array($order['product_type'], ['mag', 'enigma'], true)): ?>
      <p>MAC: <span class="copy"><?= e($order['username']) ?></span></p>
    <?php else: ?>
      <p>Usuário: <span class="copy"><?= e($order['username']) ?></span></p>
      <p>Senha: <span class="copy"><?= e($order['password']) ?></span></p>
    <?php endif; ?>
    <?php $panelUrl = loja_setting('panel_url'); if ($panelUrl): ?>
      <p class="meta">Servidor do painel: <span class="copy"><?= e(parse_url($panelUrl, PHP_URL_HOST) ?: $panelUrl) ?></span></p>
    <?php endif; ?>
    <p class="meta">Use essas credenciais na playlist/app do seu cliente.</p>
  <?php elseif ($order['status'] === 'pending_payment'): ?>
    <p class="meta">Este pedido aguarda confirmação de pagamento pelo administrador.
    <?php if (loja_setting('pix_key')): ?>
      Envie o comprovante PIX (chave: <span class="copy"><?= e(loja_setting('pix_key')) ?></span><?= loja_setting('pix_name') ? ' — ' . e(loja_setting('pix_name')) : '' ?>).
    <?php endif; ?>
    </p>
  <?php elseif ($order['status'] === 'failed'): ?>
    <p class="meta">A criação no painel falhou e o valor foi estornado à sua carteira. Fale com o administrador se o problema persistir.</p>
  <?php endif; ?>

  <p style="margin-top:1.4rem"><a class="btn sec sm" href="?r=pedidos" title="Voltar aos meus pedidos">← Meus pedidos</a></p>
</div>
<?php loja_footer(); ?>
