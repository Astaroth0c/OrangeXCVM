<?php

/** OrangeLoja — admin: revendedores */
loja_header($title, $reseller, $admin);

$statuses = ['pending' => ['Pendente', 'warn'], 'active' => ['Ativo', 'ok'], 'blocked' => ['Bloqueado', 'err']];
?>
<h1>Revendedores</h1>
<p class="meta">Aprove cadastros, credite carteiras e bloqueie contas. O crédito entra no extrato do revendedor imediatamente.</p>

<div class="tbl-wrap">
<table>
  <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Saldo</th><th>Situação</th><th style="min-width:340px">Ações</th></tr>
  <?php foreach ($resellers as $r): ?>
  <tr>
    <td>#<?= (int) $r['id'] ?></td>
    <td><?= e($r['name']) ?></td>
    <td><?= e($r['email']) ?></td>
    <td><?= e((string) $r['phone']) ?></td>
    <td><?= money((float) $r['balance']) ?></td>
    <td><span class="badge <?= $statuses[$r['status']][1] ?>" title="Situação da conta"><?= e($statuses[$r['status']][0] ?? $r['status']) ?></span></td>
    <td>
      <form method="post" action="?r=admin_creditar" style="display:inline-flex;gap:.4rem;flex-wrap:wrap">
        <?= csrf_field() ?>
        <input type="hidden" name="reseller_id" value="<?= (int) $r['id'] ?>">
        <input type="number" name="amount" step="0.01" min="0.01" placeholder="Valor R$" required
               style="width:110px" title="Valor a creditar na carteira deste revendedor">
        <button class="btn sm" type="submit" title="Confirma o crédito na carteira">Creditar</button>
      </form>
      <form method="post" action="?r=admin_status_revendedor" style="display:inline-flex;gap:.4rem">
        <?= csrf_field() ?>
        <input type="hidden" name="reseller_id" value="<?= (int) $r['id'] ?>">
        <select name="status" title="Alterar situação da conta">
          <?php foreach ($statuses as $k => [$label, $badge]): ?>
            <option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn sec sm" type="submit" title="Aplica a situação escolhida">Aplicar</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php loja_footer(); ?>
