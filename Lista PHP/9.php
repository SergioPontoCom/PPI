<?php

    $tamanho = '';
    $vogais = '';
    $consoantes = '';
    $palindromo = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $Texto = $_POST[''];
        $tamanho = mb_strlen($Texto);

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

    <form action="9.php" method="POST">
        <input type="text" name="Texto" placeholder="123">
        <button type="submit">Enviar</button>
    </form>
    <div>
        <h1 id="Output"><?= htmlspecialchars($tamanho) ?></h1>
    </div>

</body>
</html>