<?php
    include("conexao.php");

    if (isset($_POST["nome"]) && isset($_POST["descricao"]) && isset($_POST["qtd_lotes"])) {
        $nome = $_POST["nome"];
        $descricao = $_POST["descricao"];
        $qtd_lotes = $_POST["qtd_lotes"];

        $sending_qt = $conexao->prepare("INSERT INTO quarteirao(nome, descricao, qtd_lotes)
                                        VALUES(?,?,?)");
        $sending_qt->bind_param("ssi", $nome, $descricao, $qtd_lotes);
        $sending_qt->execute();

        if ($sending_qt->affected_rows > 0) {
            echo "Salvo!";
        }else {
            echo "Erro ao salvar!";
        }
    }
?>