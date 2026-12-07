<?php

/** OrangeLoja — catálogo público */
loja_header($title, $reseller);
?>
<h1>Catálogo para revendedores</h1>
<p class="meta">Escolha um produto para gerar as credenciais na hora — o saldo é debitado da sua carteira e a linha é criada automaticamente no painel principal.</p>

<?php if ($products === []): ?>
  <div class="card">Nenhum produto publicado ainda. O administrador pode cadastrar produtos na área admin.</div>
<?php endif; ?>

<div class="grid">
  <?php foreach ($products as $p): ?>
    <div class="card">
      <h3><?= e($p['name']) ?></h3>
      <?php if ($p['description']): ?><p class="meta"><?= nl2br(e($p['description'])) ?></p><?php endif; ?>
      <div class="price"><?= money((float) $p['price']) ?></div>
      <p class="meta">
        <?php if ($p['type'] === 'trial_line'): ?>
          Teste de <?= (int) $p['trial_days'] ?> dia(s) ·
        <?php else: ?>
          <?= (int) $p['duration_months'] ?> mês(es) ·
        <?php endif; ?>
        <?= (int) $p['max_connections'] ?> conexão(ões)<?php if ($p['type'] !== 'line'): ?> · <?= e($p['type'] === 'mag' ? 'Dispositivo MAG' : 'Dispositivo Enigma2') ?><?php endif; ?>
      </p>
      <?php if ($reseller !== null): ?>
        <a class="btn" href="?r=comprar&amp;produto=<?= (int) $p['id'] ?>" title="Comprar este produto com o saldo da sua carteira">Comprar agora</a>
      <?php else: ?>
        <a class="btn sec" href="?r=login" title="Entre para comprar com saldo">Entre para comprar</a>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php loja_footer(); ?>
