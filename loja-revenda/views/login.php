<?php

/** OrangeLoja — login do revendedor */
loja_header($title, $reseller);
?>
<div class="card form-card">
  <h1>Entrar</h1>
  <form method="post" action="?r=login">
    <?= csrf_field() ?>
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required autofocus placeholder="voce@exemplo.com" title="E-mail da sua conta de revendedor">
    <label for="password">Senha</label>
    <input type="password" id="password" name="password" required placeholder="••••••••" title="Sua senha de acesso">
    <p><button class="btn" type="submit" title="Acessar minha conta">Entrar</button></p>
  </form>
  <p class="meta">Ainda não tem conta? <a href="?r=cadastro" title="Abrir uma conta de revendedor">Criar conta</a></p>
</div>
<?php loja_footer(); ?>
