<?php
session_start();

    $_SESSION['nome'] = "Jhenyffer";
    $_SESSION['plano'] = "Premium";

    echo "<h4> Primeiro PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    $_SESSION['playlist'][] = [
        "musica" => "Just Give Me a Reason",
        "artista" => "P!nk",
        "duracao" => "4:02"

    ];

    $_SESSION['playlist'][] = [
        "musica" => "Time",
        "artista" => "pink floyd",
        "duracao" => "7:05"
    ];

    $_SESSION['playlist'][] = [
        "musica" => "My Moon My Man",
        "artista" => "Feist",
        "duracao" => "3:48"
    ];

    echo "<h4> Segundo PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    unset($_SESSION['playlist'][1]);

    echo "<h4> Terceiro PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    echo "<a href='view_relatorio.php'>Exibir</a>";

 