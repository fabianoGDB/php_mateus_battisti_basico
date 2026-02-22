<?php
if (isset($_GET['nome']) && isset($_GET['idade'])) {
    $nome = htmlspecialchars($_GET['nome']);
    echo "Ola $nome";

    $idade = htmlspecialchars($_GET['idade']);
    echo "<br> sua idade é: $idade";
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Exemplo de form</h2>
    <form action="5_formulario.php">
        <label for="nome">seu nome:</label>
        <input type="text" id="nome" name="nome">
        <br>
        <label for="idade">sua idade:</label>
        <input type="text" id="idade" name="idade">
        <button type="submit">Enviar</button>
    </form>
</body>

</html>