<?php

include("conexao.php");

if (isset($_POST["nome"]) && isset($_POST["telefone"]) && isset($_POST["morada"]) && isset($_POST["genero"]) && isset($_POST["bi_numero"])) {
    $nome = $_POST["nome"];
    $telefone = $_POST["telefone"];
    $morada = $_POST["morada"];
    $genero = $_POST["genero"];
    $bi_numero = $_POST["bi_numero"];

    $source = $conexao->prepare("INSERT INTO solicitante (nome, telefone, morada, genero, bi_numero) VALUES(?,?,?,?,?)");
    $source->bind_param("sssss", $nome, $telefone, $morada, $genero, $bi_numero);
    $source->execute();

    if ($source->affected_rows > 0) {
        echo "<script> alert('Solicitante cadastrado!') </script>";
        }else {
            echo "<script> alert('Erro ao salvar solicitante... Tente de novo!') </script>";
        }
}