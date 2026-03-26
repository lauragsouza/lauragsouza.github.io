<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro do Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h1>Cadastro de Cliente - Le Petit Restaurant</h1>

<form method="POST" action="resultadoUsuario.php">

Nome:<br>
<input type="text" name="nome"><br><br>

Email:<br>
<input type="email" name="email"><br><br>

Telefone:<br>
<input type="text" name="telefone"><br><br>

Idade:<br>
<input type="number" name="idade"><br><br>

Cidade:<br>
<input type="text" name="cidade"><br><br>

<input type="submit" value="Cadastrar Cliente">

</form>

</div>

</body>
</html>