<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8"><title>Par ou Ímpar</title>

</head>

<body>
	<form method="post">
	    <input type="number" name="numero" required>
	    <button>Verificar</button>

	</form>

	<?php
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
	    $n = (int) $_POST["numero"];
	    echo "$n: " . ($n % 2 === 0 ? "Par" : "Ímpar");
	}
	?>

</body>

</html>
