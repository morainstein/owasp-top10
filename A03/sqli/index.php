<?php

include_once 'listaUsuarios.php';

?>

<h2>Cadastro de Usuários</h2>
<form action="cadastra.php" method="post">
  <input type="text" name="nome" placeholder="Usuário">
  <input type="text" name="email" placeholder="Email">
  <input type="password" name="senha" placeholder="Senha">
  <input type="submit" value="Cadastrar">
</form>

<h2>Usuários Cadastrados</h2>
<ul>
  <?php foreach ($usuarios as $usuario): ?>
    <li>
      <b>id</b> <?= $usuario['id'] ?> /
      <b>nome</b> <?= $usuario['nome'] ?> /
      <b>email</b> <?= $usuario['email'] ?> /
      <b>senha</b> <?= $usuario['senha'] ?> /
      <a href="editar.php?id=<?= $usuario['id'] ?>">[editar]</a>
    </li>
  <?php endforeach; ?>
</ul>