<?php

/** OrangeLoja — login do admin da loja */
loja_header($title, $reseller);
?>
<div class="card form-card">
  <h1>Admin da loja</h1>
  <form method="post" action="?r=admin_login">
    <?= csrf_field() ?>
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required autofocus title="E-mail do administrador da loja">
    <label for="password">Senha</label>
    <input type="password" id="password" name="password" required title="Senha do administrador">
    <p><button class="btn" type="submit" title="Acessar a área admin">Entrar</button></p>
  </form>
</div>
<?php loja_footer(); ?>
