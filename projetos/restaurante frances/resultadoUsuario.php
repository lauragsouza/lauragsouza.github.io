<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    

<div class="container">
<h2>Cliente Cadastrado com Sucesso!</h2>
<?php

$nome = $_POST["nome"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];
$idade = $_POST["idade"];
$cidade = $_POST["cidade"];

echo "<p><b>Nome:</b> $nome</p>";
echo "<p><b>Email:</b> $email</p>";
echo "<p><b>Telefone:</b> $telefone</p>";
echo "<p><b>Idade:</b> $idade</p>";
echo "<p><b>Cidade:</b> $cidade</p>";

?>

<br>

<a href="index.php">Voltar ao início</a>

</div>


<br><br>

</body>
</html>