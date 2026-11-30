<?php
	require "conexao.php";

	$msg = "";

	if ($_SERVER["REQUEST_METHOD"] === "POST") {
	    try {
	        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)");
	        $stmt->execute([$_POST["nome"], $_POST["email"], $_POST["telefone"]]);
	        $msg = "Salvo com sucesso!";
	    } catch (PDOException $e) {
	        $msg = "Erro: " . $e->getMessage();
	    }
	}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">

    <title>Inserir</title>

    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; }
        label, input, button { display: block; width: 100%; margin-bottom: 10px; box-sizing: border-box; }
        input, button { padding: 6px; }

    </style>

</head>

<body>
    <h1>Novo usuário</h1>

    <?php if ($msg) echo "<p>" . htmlspecialchars($msg) . "</p>"; ?>

    <form method="post">
        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>E-mail</label>
        <input type="email" name="email" required>

        <label>Telefone</label>
        <input type="text" name="telefone" required>

        <button>Salvar</button>

    </form>

</body>

</html>
