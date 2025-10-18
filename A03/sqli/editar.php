<?php

$pdo = require_once 'conn.php';

$stmt = $pdo->query('SELECT * FROM usuarios WHERE id = ' . $_GET['id']);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<form action="" method="post">
  <input type="text" name="nome" value="<?= $usuario['nome'] ?>">
  <input type="text" name="email" value="<?= $usuario['email'] ?>">
  <input type="password" name="senha" value="<?= $usuario['senha'] ?>">
  <input type="submit" value="Salvar">
</form>