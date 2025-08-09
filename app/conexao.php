<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "habilitacao_db";

$conexao = new mysqli($host, $user, $pass, $db);
if ($conexao->connect_errno) {
    echo "<script> alert('Desculpe, houve um erro com o banco de dados!')</script>";
    exit();
}
