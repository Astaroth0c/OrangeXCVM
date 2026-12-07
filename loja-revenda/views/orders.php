<?php

/** OrangeLoja — lista de pedidos do revendedor */
loja_header($title, $reseller);
?>
<h1>Meus pedidos</h1>
<?php if ($orders === []): ?>
  <div class="card meta">Nenhum pedido ainda. <a href="?r=home" title="Ir ao catálogo">Ver catálogo</a></div>
<?php else: ?>
<div class="tbl-wrap">
<table>
  <tr><th>Pedido</th><th>Produto</th><th>Valor</th><th>Situação</th><th>Data</th><th></th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td>#<?= (int) $o['id'] ?></td>
    <td><?= e($o['product_name']) ?></td>
    <td><?= money((float) $o['amount']) ?></td>
    <td><?= e(\OrangeLoja\order_status($o['status'])) ?></td>
    <td><?= e(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
    <td><a href="?r=pedido&amp;id=<?= (int) $o['id'] ?>" title="Ver detalhes e credenciais">detalhes</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php loja_footer(); ?>
