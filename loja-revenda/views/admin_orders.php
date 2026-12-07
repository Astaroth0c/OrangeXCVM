<?php

/** OrangeLoja — admin: pedidos */
loja_header($title, $reseller, $admin);

$statuses = [
    'pending_payment' => ['Aguardando pagamento', 'warn'],
    'paid' => ['Pago — em processamento', 'warn'],
    'fulfilled' => ['Concluído', 'ok'],
    'failed' => ['Falhou (estornado)', 'err'],
    'cancelled' => ['Cancelado', 'err'],
];
?>
<h1>Pedidos</h1>
<p class="meta">Pedidos que aguardam pagamento precisam da sua confirmação após receber o PIX. A confirmação debita a carteira e cria as credenciais no painel.</p>

<div class="tbl-wrap">
<table>
  <tr><th>Pedido</th><th>Revendedor</th><th>Produto</th><th>Valor</th><th>Situação</th><th>Data</th><th style="min-width:120px">Ação</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td>#<?= (int) $o['id'] ?></td>
    <td><?= e($o['reseller_name']) ?></td>
    <td><?= e($o['product_name']) ?></td>
    <td><?= money((float) $o['amount']) ?></td>
    <td><span class="badge <?= $statuses[$o['status']][1] ?? 'warn' ?>" title="Situação do pedido"><?= e($statuses[$o['status']][0] ?? $o['status']) ?></span></td>
    <td><?= e(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
    <td>
      <?php if ($o['status'] === 'pending_payment'): ?>
        <form method="post" action="?r=admin_confirmar">
          <?= csrf_field() ?>
          <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
          <button class="btn sm" type="submit" title="Confirma o PIX recebido e cumpre o pedido no painel">Confirmar PIX</button>
        </form>
      <?php elseif ($o['status'] === 'fulfilled'): ?>
        <span class="meta">usuário: <span class="copy"><?= e((string) $o['username']) ?></span></span>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php loja_footer(); ?>
