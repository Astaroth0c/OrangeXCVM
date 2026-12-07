<?php

/** OrangeLoja — cadastro de revendedor */
loja_header($title, $reseller);
?>
<div class="card form-card">
  <h1>Criar conta de revendedor</h1>
  <form method="post" action="?r=cadastro">
    <?= csrf_field() ?>
    <label for="name">Nome</label>
    <input type="text" id="name" name="name" required placeholder="Seu nome" title="Nome que aparecerá na sua conta">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required placeholder="voce@exemplo.com" title="Usado para entrar na loja">
    <label for="phone">WhatsApp / telefone (opcional)</label>
    <input type="text" id="phone" name="phone" placeholder="(00) 00000-0000" title="Contato para suporte">
    <label for="password">Senha (mínimo 8 caracteres)</label>
    <input type="password" id="password" name="password" required minlength="8" title="Escolha uma senha forte">
    <p><button class="btn" type="submit" title="Enviar cadastro">Criar conta</button></p>
  </form>
  <p class="meta">Já tem conta? <a href="?r=login" title="Ir para o login">Entrar</a></p>
</div>
<?php loja_footer(); ?>
