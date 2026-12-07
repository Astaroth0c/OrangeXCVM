<?php

/** OrangeLoja — admin: produtos */
loja_header($title, $reseller, $admin);

$types = ['line' => 'Linha IPTV', 'trial_line' => 'Teste (trial)', 'mag' => 'Dispositivo MAG', 'enigma' => 'Dispositivo Enigma2'];
$edit = $_GET['editar'] ?? null;
$editing = ($edit !== null) ? \OrangeLoja\Store::product((int) $edit) : null;
?>
<h1>Produtos</h1>

<div class="card" style="max-width:720px">
  <h2><?= $editing ? 'Editar produto #' . (int) $editing['id'] : 'Novo produto' ?></h2>
  <form method="post" action="?r=admin_salvar_produto">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : '' ?>">
    <label for="name">Nome</label>
    <input type="text" id="name" name="name" required value="<?= $editing ? e($editing['name']) : '' ?>"
           title="Nome exibido no catálogo para os revendedores">
    <label for="description">Descrição</label>
    <textarea id="description" name="description" rows="2" title="Detalhes do produto no catálogo"><?= $editing ? e((string) $editing['description']) : '' ?></textarea>

    <div class="grid" style="margin-top:.6rem">
      <div>
        <label for="type">Tipo</label>
        <select id="type" name="type" title="O que a loja cria no painel">
          <?php foreach ($types as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= ($editing && $editing['type'] === $k) ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="price">Preço (R$)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" required value="<?= $editing ? e((string) $editing['price']) : '0.00' ?>"
               title="Valor debitado da carteira do revendedor">
      </div>
      <div>
        <label for="duration_months">Duração (meses)</label>
        <input type="number" id="duration_months" name="duration_months" min="1" value="<?= $editing ? (int) $editing['duration_months'] : 1 ?>"
               title="Validade da linha criada no painel">
      </div>
      <div>
        <label for="max_connections">Conexões</label>
        <input type="number" id="max_connections" name="max_connections" min="1" value="<?= $editing ? (int) $editing['max_connections'] : 1 ?>"
               title="Limite de conexões simultâneas da linha">
      </div>
      <div>
        <label for="trial_days">Dias do teste</label>
        <input type="number" id="trial_days" name="trial_days" min="0" value="<?= $editing ? (int) $editing['trial_days'] : 0 ?>"
               title="Usado apenas quando o tipo é Teste (trial)">
      </div>
      <div>
        <label for="bouquet_ids">Agrupamentos (IDs)</label>
        <input type="text" id="bouquet_ids" name="bouquet_ids" value="<?= $editing ? e((string) $editing['bouquet_ids']) : '' ?>"
               placeholder="1,2,3" title="IDs de bouquets do painel separados por vírgula (veja em Distribuição &gt; Agrupamentos)">
      </div>
      <div>
        <label for="server_id">ID do servidor (opcional)</label>
        <input type="number" id="server_id" name="server_id" min="0" value="<?= $editing ? e((string) $editing['server_id']) : '' ?>"
               title="Servidor preferido da linha no painel; vazio = automático">
      </div>
      <div>
        <label for="sort">Ordem</label>
        <input type="number" id="sort" name="sort" value="<?= $editing ? (int) $editing['sort'] : 100 ?>"
               title="Menor aparece primeiro no catálogo">
      </div>
    </div>

    <label for="extra_payload">Payload extra (JSON opcional)</label>
    <textarea id="extra_payload" name="extra_payload" rows="2" placeholder='{"admin_enabled":1}'
              title="Campos extras enviados à API do painel, em JSON"><?= $editing ? e((string) $editing['extra_payload']) : '' ?></textarea>

    <label style="margin-top:1rem"><input type="checkbox" name="active" value="1" <?= (!$editing || $editing['active']) ? 'checked' : '' ?> title="Produto visível no catálogo"> Ativo no catálogo</label>
    <p><button class="btn" type="submit" title="Salvar o produto">Salvar produto</button></p>
  </form>
</div>

<h2 style="margin-top:2rem">Catálogo atual</h2>
<div class="tbl-wrap">
<table>
  <tr><th>ID</th><th>Nome</th><th>Tipo</th><th>Preço</th><th>Duração</th><th>Situação</th><th></th></tr>
  <?php foreach ($products as $p): ?>
  <tr>
    <td>#<?= (int) $p['id'] ?></td>
    <td><?= e($p['name']) ?></td>
    <td><?= e($types[$p['type']] ?? $p['type']) ?></td>
    <td><?= money((float) $p['price']) ?></td>
    <td><?= $p['type'] === 'trial_line' ? (int) $p['trial_days'] . ' dia(s)' : (int) $p['duration_months'] . ' mês(es)' ?></td>
    <td><?= $p['active'] ? '<span class="badge ok">Ativo</span>' : '<span class="badge err">Inativo</span>' ?></td>
    <td><a href="?r=admin_produtos&amp;editar=<?= (int) $p['id'] ?>" title="Editar este produto">editar</a></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php loja_footer(); ?>
