<?php
    include("conexao.php");

    $view_func = $conexao->query("SELECT * FROM funcionario");
    $view_qt = $conexao->query("SELECT * FROM quarteirao");
    $view_lote = $conexao->query("SELECT * FROM lote");
    $view_terr = $conexao->query("SELECT * FROM terreno");
    $user_cmd = $conexao->query("SELECT * FROM usuario");
    
?>