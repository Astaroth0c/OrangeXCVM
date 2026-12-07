<?php

/** OrangeLoja — carteira do revendedor */
loja_header($title, $reseller);
?>
<h1>Minha carteira</h1>

<div class="grid">
  <div class="card">
    <h3>Saldo disponível</h3>
    <div class="price"><?= money((float) $reseller['balance']) ?></div>
    <p class="meta">Use o saldo para comprar linhas, testes e dispositivos no catálogo.</p>
  </div>
  <div class="card">
    <h3>Como recarregar</h3>
    <p class="meta">
      <?php if ($pixKey !== ''): ?>
        Envie um PIX para a chave <span class="copy"><?= e($pixKey) ?></span><?= $pixName !== '' ? ' (' . e($pixName) . ')' : '' ?>
        com o valor desejado e encaminhe o comprovante ao administrador. Ao confirmar, o crédito entra aqui.
      <?php else: ?>
        Fale com o administrador da loja para recarregar seu saldo.
      <?php endif; ?>
    </p>
  </div>
</div>

<h2 style="margin-top:2rem">Extrato</h2>
<?php if ($history === []): ?>
  <div class="card meta">Sem movimentações ainda.</div>
<?php else: ?>
<div class="tbl-wrap">
<table>
  <tr><th>Data</th><th>Movimento</th><th>Valor</th><th>Descrição</th></tr>
  <?php foreach ($history as $tx): ?>
  <tr>
    <td><?= e(date('d/m/Y H:i', strtotime($tx['created_at']))) ?></td>
    <td><?= $tx['amount'] >= 0 ? '<span class="badge ok">Crédito</span>' : '<span class="badge err">Débito</span>' ?></td>
    <td><?= money((float) $tx['amount']) ?></td>
    <td><?= e($tx['description']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php loja_footer(); ?>
