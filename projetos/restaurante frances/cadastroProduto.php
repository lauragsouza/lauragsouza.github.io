<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Prato</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Cadastro de Pratos - Le Petit Restaurant</h2>

<form method="POST" action="resultadoProduto.php">

<h1>Entradas</h1>
        <label for="lanche">Escolha sua entrada
        <br>
        <input type="radio" value="Soupe à l’Oignon, sopa de cebola gratinada" name="entrada">Soupe à l’Oignon: sopa de cebola gratinada
        <br>
        <input type="radio" value="Escargots de Bourgogne, escargots com manteiga e ervas" name="entrada">Escargots de Bourgogne: escargots com manteiga e ervas
        <br>
        <input type="radio" value="Quiche Lorraine: torta salgada de queijo, bacon e creme" name="entrada">Quiche Lorraine: torta salgada de queijo, bacon e creme
        <br>
        <input type="radio" value="Salade Niçoise, salada com atum, ovos, tomate e azeitonas" name="entrada">Salade Niçoise, salada com atum, ovos, tomate e azeitonas

        <h1>Pratos Principais</h1>
        <label for="lanche">Escolha seu Prato Principal</label>
        <br>
        <input type="radio" value="Boeuf Bourguignon: carne cozida no vinho tinto" name="principal">Boeuf Bourguignon: carne cozida no vinho tinto
        <br>
        <input type="radio" value="Coq au Vin: frango cozido no vinho" name="principal">Coq au Vin: frango cozido no vinho
        <br>
        <input type="radio" value="Ratatouille: legumes refogados com ervas" name="principal">Ratatouille: legumes refogados com ervas
        <br>
        <input type="radio" value="Confit de Canard: pato cozido lentamente na própria gordura" name="principal">Confit de Canard: pato cozido lentamente na própria gordura

        <h1>Sobremesas</h1>
        <label for="lanche">E por último, a Sobremesa</label>
        <br>
        <input type="radio" value="Crème Brûlée: creme com açúcar caramelizado" name="sobremesa">Crème Brûlée: creme com açúcar caramelizado
        <br>
        <input type="radio" value="Tarte Tatin: torta de maçã caramelizada" name="sobremesa">Tarte Tatin: torta de maçã caramelizada
        <br>
        <input type="radio" value="Macaron: doce de amêndoas recheado" name="sobremesa">Macaron: doce de amêndoas recheado
        <br>
        <input type="radio" value="Île Flottante: merengue sobre creme inglês com caramelo" name="sobremesa">Île Flottante: merengue sobre creme inglês com caramelo
<br> <br>
        <input type="submit" value="Fazer Pedido">
</form>
  
</body>
</html>