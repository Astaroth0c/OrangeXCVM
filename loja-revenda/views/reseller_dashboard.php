<?php

/** OrangeLoja — painel do revendedor */
loja_header($title, $reseller);
?>
<h1>Meu painel</h1>
<p class="meta">Bem-vindo(a), <?= e($reseller['name']) ?>. Compre no catálogo; as credenciais aparecem no pedido assim que a loja cumpri-lo no painel principal.</p>

<div class="grid">
  <div class="card">
    <h3>Saldo</h3>
    <div class="price"><?= money((float) $reseller['balance']) ?></div>
    <a href="?r=carteira" class="btn sec sm" title="Ver extrato e recarregar">Ver carteira</a>
  </div>
  <div class="card">
    <h3>Pedidos</h3>
    <p class="meta">Seus últimos pedidos e as credenciais geradas.</p>
    <a href="?r=pedidos" class="btn sec sm" title="Ver todos os pedidos">Ver todos</a>
  </div>
  <div class="card">
    <h3>Catálogo</h3>
    <p class="meta">Linhas, testes e dispositivos disponíveis hoje.</p>
    <a href="?r=home" class="btn sm" title="Ir ao catálogo">Comprar</a>
  </div>
</div>

<h2 style="margin-top:2rem">Últimos pedidos</h2>
<?php if ($orders === []): ?>
  <div class="card meta">Você ainda não fez pedidos.</div>
<?php else: ?>
<div class="tbl-wrap">
<table>
  <tr><th>Pedido</th><th>Produto</th><th>Valor</th><th>Situação</th><th></th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td>#<?= (int) $o['id'] ?></td>
    <td><?= e($o['product_name']) ?></td>
    <td><?= money((float) $o['amount']) ?></td>
    <td><?= e(\OrangeLoja\order_status($o['status'])) ?></td>
    <td><a href="?r=pedido&amp;id=<?= (int) $o['id'] ?>" title="Ver detalhes e credenciais">detalhes</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php loja_footer(); ?>
