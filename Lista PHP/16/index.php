<?php
	require "conexao.php";
	
	$usuarios = $pdo->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">

    <title>Usuários</title>

    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 40px auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }

    </style>

</head>

<body>
    <h1>Usuários</h1>

    <?php if (!$usuarios): ?>
    <p>Tabela vazia.</p>
    <?php else: ?>

        <table>
            <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u["id"] ?></td>
                    <td><?= htmlspecialchars($u["nome"]) ?></td>
                    <td><?= htmlspecialchars($u["email"]) ?></td>
                    <td><?= htmlspecialchars($u["telefone"]) ?></td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</body>

</html>
