<?php

include("conexao.php");

if (isset($_POST["n_agente"]) && isset($_POST["nome"]) && isset($_POST["categoria"]) && isset($_POST["morada"])
    && isset($_POST["genero"]) && isset($_POST["telefone"]) && isset($_POST["seccao"])
    && isset($_POST["bi_numero"])) {
    
        $n_agente = $_POST["n_agente"];
        $nome = $_POST["nome"];
        $categoria = $_POST["categoria"];
        $morada = $_POST["morada"];
        $genero = $_POST["genero"];
        $telefone = $_POST["telefone"];
        $seccao = $_POST["seccao"];
        $bi_numero = $_POST["bi_numero"];

        $source = $conexao->prepare("INSERT INTO funcionario (n_agente, nome, categoria, morada,
                                        genero, telefone, seccao, bi_numero) VALUES(?,?,?,?,?,?,?,?)");
        $source->bind_param("isssssss", $n_agente, $nome, $categoria, $morada, $genero, $telefone,
                                        $seccao, $bi_numero);
        $source->execute();

        if ($source->affected_rows > 0) {
            echo "<script> alert('Funcionário cadastrado!') </script>";
        }else {
            echo "<script> alert('Erro ao salvar funcionário... Tente de novo!') </script>";
        }
}