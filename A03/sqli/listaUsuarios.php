<?php

$pdo = require_once 'conn.php';

$stmt = $pdo->query('SELECT * FROM usuarios');
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
