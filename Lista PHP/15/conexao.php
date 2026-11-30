<?php
	$host = "localhost";
	$banco = "loja";
	$user = "root";
	$senha = "";


	$pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $user, $senha, [
	    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	
	
	]);

?>
