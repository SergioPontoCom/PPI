<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8"><title>Tabuada</title>

</head>

<body>
	<form method="post">
	    <input type="number" name="numero" required>
	    <button>Gerar</button>
	
	</form>

	<?php
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
	    $n = (int) $_POST["numero"];
	    for ($i = 1; $i <= 10; $i++) {
	        echo "$n x $i = " . $n * $i . "<br>";
	    }
	}
	?>

</body>

</html>
