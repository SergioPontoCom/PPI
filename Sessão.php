<?php
    session_start();
     if (isset($_SESSION[""])){
        header ("location:login.php");
        exit();
     };

     //verificar se usuarao e senha estão corretos

     $_SESSION["usuario"] = $_POST['usuario'];
     $_SESSION['senha'] = $_POST['senha'];

     header("location: home.php")

?>