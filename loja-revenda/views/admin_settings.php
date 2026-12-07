<?php

/** OrangeLoja — admin: configurações */
loja_header($title, $reseller, $admin);
?>
<h1>Configurações da loja</h1>

<div class="card" style="max-width:640px">
  <form method="post" action="?r=admin_config">
    <?= csrf_field() ?>
    <label for="store_name">Nome da loja</label>
    <input type="text" id="store_name" name="store_name" value="<?= e($settings['store_name']) ?>"
           title="Nome exibido no topo e nos títulos das páginas">

    <h2 style="margin-top:1.6rem">Painel principal</h2>
    <label for="panel_url">URL do painel</label>
    <input type="url" id="panel_url" name="panel_url" value="<?= e($settings['panel_url']) ?>"
           placeholder="https://painel.exemplo.com" title="Endereço do OrangeXCVM/XC_VM que recebe os pedidos (sem barra final)">
    <label for="panel_api_key">Token de API do painel</label>
    <input type="password" id="panel_api_key" name="panel_api_key" placeholder="<?= e($settings['panel_url'] !== '' ? 'deixe vazio para manter o atual' : 'token do painel') ?>"
           title="Token criado no painel em: menu de perfil &gt; Tokens de API. Conceda apenas permissões de linha/dispositivo.">
    <p class="meta">A loja chama <span class="copy">/panel_api.php</span> do painel com ações como <code>create_line</code>.</p>

    <h2 style="margin-top:1.6rem">Pagamento</h2>
    <label for="pix_key">Chave PIX</label>
    <input type="text" id="pix_key" name="pix_key" value="<?= e($settings['pix_key']) ?>"
           title="Chave PIX exibida ao revendedor para recarga da carteira">
    <label for="pix_name">Nome do titular PIX</label>
    <input type="text" id="pix_name" name="pix_name" value="<?= e($settings['pix_name']) ?>"
           title="Nome do titular da chave PIX">

    <h2 style="margin-top:1.6rem">Regras da loja</h2>
    <label><input type="checkbox" name="auto_fulfill" value="1" <?= $settings['auto_fulfill'] === '1' ? 'checked' : '' ?>
                  title="Compra debita a carteira e cria a linha imediatamente"> Compra automática com saldo (recomendado)</label>
    <label><input type="checkbox" name="require_approval" value="1" <?= $settings['require_approval'] === '1' ? 'checked' : '' ?>
                  title="Novos cadastros ficam pendentes até você aprovar"> Exigir aprovação de novos revendedores</label>

    <p><button class="btn" type="submit" title="Salvar todas as configurações">Salvar configurações</button></p>
  </form>
</div>
<?php loja_footer(); ?>
