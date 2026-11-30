<!DOCTYPE html>

<html lang="pt-br">

<head>
    <meta charset="UTF-8"><title>Sorteio</title>

</head>

<body>

<form method="post">
    <input type="number" name="min" placeholder="Min" required>
    <input type="number" name="max" placeholder="Max" required>
    <button>sortear</button>

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $min = (int) $_POST["min"];
    $max = (int) $_POST["max"];
    echo $min > $max ? "Intervalo inválido" : random_int($min, $max);
}

?>

</body>

</html>
