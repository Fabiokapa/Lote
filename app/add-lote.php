<?php

include("conexao.php");

if (isset($_POST["descricao"]) && isset($_POST["canto1"]) && isset($_POST["canto2"]) 
    && isset($_POST["canto3"]) && isset($_POST["canto4"])) {
  
    $descricao = $_POST["descricao"];
    $canto1 = $_POST["canto1"];
    $canto2 = $_POST["canto2"];
    $canto3 = $_POST["canto3"];
    $canto4 = $_POST["canto4"];

    $lote_sending = $conexao->prepare("INSERT INTO lote (descricao, canto1, canto2, canto3, canto4)
                                    VALUES(?,?,?,?,?)");
    $lote_sending->bind_param("sssss", $descricao, $canto1, $canto2, $canto3, $canto4);
    $lote_sending->execute();

    

    if ($lote_sending->affected_rows){
        header("Location: ../painel.php");
    }
    else {
        echo "<script> alert('Falha ao adicionar Quarteirão de lotes. Tente de novo!') </script>";
    }

}