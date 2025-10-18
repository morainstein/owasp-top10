<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $url = $_POST['url'];
  echo file_get_contents($url);
  echo "<hr>Final da página:<hr>";
}
  
?>
<h1>Leitor de URL</h1>
<form action="" method="post">
  <input type="text" name="url" placeholder="Digite a URL" required>
  <button type="submit">Enviar</button>
</form>

