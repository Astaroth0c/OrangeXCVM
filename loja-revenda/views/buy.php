<?php

/** OrangeLoja — tela de compra de um produto */
loja_header($title, $reseller);
?>
<div class="card form-card">
  <h1><?= e($product['name']) ?></h1>
  <div class="price"><?= money((float) $product['price']) ?></div>
  <p class="meta">
    <?php if ($product['type'] === 'trial_line'): ?>
      Teste de <?= (int) $product['trial_days'] ?> dia(s) ·
    <?php else: ?>
      <?= (int) $product['duration_months'] ?> mês(es) ·
    <?php endif; ?>
    <?= (int) $product['max_connections'] ?> conexão(ões)
  </p>
  <?php if ($product['description']): ?><p class="meta"><?= nl2br(e($product['description'])) ?></p><?php endif; ?>
  <p class="meta">Saldo atual: <strong><?= money((float) $reseller['balance']) ?></strong></p>

  <form method="post" action="?r=comprar">
    <?= csrf_field() ?>
    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <?php if ($product['type'] === 'mag' || $product['type'] === 'enigma'): ?>
      <label for="username">Endereço MAC do dispositivo</label>
      <input type="text" id="username" name="username" required placeholder="00:1A:79:XX:XX:XX"
             title="MAC do MAG/Enigma2 — será vinculado no painel">
    <?php else: ?>
      <label for="username">Usuário desejado (opcional)</label>
      <input type="text" id="username" name="username" placeholder="deixe vazio para gerar automaticamente"
             title="Se vazio, a loja gera um usuário automático">
    <?php endif; ?>
    <p><button class="btn" type="submit" title="Confirmar a compra com o saldo da carteira">Confirmar compra</button></p>
  </form>
  <p class="meta"><a href="?r=home" title="Voltar sem comprar">← Voltar ao catálogo</a></p>
</div>
<?php loja_footer(); ?>
