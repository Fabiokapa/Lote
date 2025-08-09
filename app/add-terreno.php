<?php

include("conexao.php");

if (isset($_POST["nome"]) && isset($_POST["bi_numero"]) && isset($_POST["morada"]) && isset($_POST["genero"]) && isset($_POST["telefone"]) && isset($_POST["bairro"]) && isset($_POST["canto1"]) && isset($_POST["canto2"])
    && isset($_POST["canto3"])  && isset($_POST["canto4"]) && isset($_POST["descricao"])) {
    
       
        $nome = $_POST["nome"];
        $bi_numero = $_POST["bi_numero"];
        $morada = $_POST["morada"];
        $genero = $_POST["genero"];
        $telefone = $_POST["telefone"];

        $bairro = $_POST["bairro"];
        $canto1 = $_POST["canto1"];
        $canto2 = $_POST["canto2"];
        $canto3 = $_POST["canto3"];
        $canto4 = $_POST["canto4"];
        $descricao = $_POST["descricao"];

        $sending_prop = $conexao->prepare("INSERT INTO proprietario(nome, bi_numero, morada, genero, telefone) VALUES(?,?,?,?,?)");
        $sending_prop->bind_param("sssss", $nome, $bi_numero, $morada, $genero, $telefone);
        $sending_prop->execute();

        $sending_trr = $conexao->prepare("INSERT INTO terreno(bairro, canto1, canto2, canto3, canto4, descricao) VALUES(?,?,?,?,?,?)");
        $sending_trr->bind_param("ssssss", $bairro, $canto1, $canto2, $canto3, $canto4, $descricao);
        $sending_trr->execute();

        if ($sending_trr->affected_rows > 0 && $sending_prop->affected_rows > 0) {
            echo "<script> alert('Terreno Adicionado') </script>";
        }else {
        echo "<script> alert('Erro ao adicionar Terreno') </script>";
        }
}