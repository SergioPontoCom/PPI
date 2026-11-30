<?php

    $resultado = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $texto = $_POST['Numeros'] ?? '';

        if(trim($texto) !== ''){
            $partes = explode(' ',$texto);
            $soma = 0;

            foreach ($partes as $n) {
                if (is_numeric($n)) {
                    $soma += $n;
                }
            }
            $resultado = $soma;
        }else{
            $resultado = "campo vazio";
        }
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

    <form action="8.php" method="POST">
        <input type="text" name="Numeros" placeholder="123">
        <button type="submit">Enviar</button>
    </form>
    <div>
        <h1 id="Output"><?= htmlspecialchars($resultado) ?></h1>
    </div>

</body>
</html>