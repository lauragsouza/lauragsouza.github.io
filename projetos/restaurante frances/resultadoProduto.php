<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prato Cadastrado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
 <h1>🍷 Le Petit Restaurant</h1>
<h2>Seu Pedido Foi Registrado</h2>

<?php

$entrada = $_POST["entrada"];
$principal = $_POST["principal"];
$sobremesa = $_POST["sobremesa"];

echo "<h3>Resumo do seu pedido:</h3>";

echo "<b>Entrada escolhida:</b> $entrada <br><br>";

echo "<b>Prato principal escolhido:</b> $principal <br><br>";

echo "<b>Sobremesa escolhida:</b> $sobremesa <br><br>";

echo "<hr>";
echo "Obrigado por visitar nosso restaurante francês! :)";

?>

<br><br>

<a href="index.php">
<button>Voltar ao início</button>
</a>


</body>
</html>