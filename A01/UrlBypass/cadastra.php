<?php

$pdo = require_once 'conn.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_ARGON2ID);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha');";

$stmt = $pdo->query($sql);

header('Location: index.php');