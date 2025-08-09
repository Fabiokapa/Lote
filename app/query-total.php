<?php
    include("conexao.php");

    // total de lotes cadastrados hoje
    $n_days = 0;
    $today_ttl = "SELECT COUNT(*) AS total FROM lote WHERE data >= DATE(NOW()) - INTERVAL $n_days DAY";

    $result_today = mysqli_query($conexao, $today_ttl);
    $line_today = mysqli_fetch_assoc($result_today);
    $today_total_save = $line_today['total'];

    //toal de lotes cadastrados ontem
    $n_days_after = -1;
    $today_ttl_after = "SELECT COUNT(*) AS total FROM lote WHERE data >= DATE(NOW()) - INTERVAL $n_days_after DAY";

    $result_after = mysqli_query($conexao, $today_ttl_after);
    $line_after = mysqli_fetch_assoc($result_after);
    $after_total_save = $line_after['total'];

    //total de lotes cadastrados até agora
    $lote_total = "SELECT * FROM lote";
    $results = $conexao->query($lote_total);
    $lote_all = mysqli_num_rows($results);
    
?>