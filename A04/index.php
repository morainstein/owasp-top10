<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=owasp', 'root', '123');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    # COM ENUMERAÇÃO DE USUÁRIO VIA TIMING ATTACK
    if($usuario){

        $senhaEstaCorreta = password_verify($senha, $usuario['senha']);

        if ($senhaEstaCorreta) {
            echo "Login successful! Welcome, " . $usuario['email'] . ".";
        } else {
            echo "Invalid email or senha.";
        }
    }
    

    
    # PREVENÇÃO DE ENUMERAÇÃO DE USUÁRIO VIA TIMING ATTACK
/*     if(!$usuario){
        $usuario = ['email' => '', 'senha' => '$argon2id$v=19$m=65536,t=4,p=1$cktNOUcxZG9YT0kzdkJZMg$d+yrk8DqM0YiXa2vd0D7i22xSTQl5SN/WcxlWrmoZbE'];
    }

    $senhaEstaCorreta = password_verify($senha, $usuario['senha']);

    if ($senhaEstaCorreta) {
        echo "Login successful! Welcome, " . $usuario['email'] . ".";
    } else {
        echo "Invalid email or senha.";
    } */

}
?>

<h1>Login</h1>

<form action="" method="post">
  <input type="email" name="email" placeholder="Email" required>
  <input type="senha" name="senha" placeholder="senha" required>
  <button type="submit">Login</button>
</form>

