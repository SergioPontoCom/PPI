<?php
    session_start();

    if (!isset($_SESSION['usuario'])) {
        header("location:login.php");
        exit();
    }
    echo "bem vindo". $_SESSION['usuario'];
    echo "<br> Usuario ". $_SESSION['usuario']."<br> Senha ". $_SESSION['senha'];




?>