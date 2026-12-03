<?php

session_start();

$nome = $_POST["nome"];
$telefone = $_POST["telefone"];
$categoria = $_POST["categoria"];

$_SESSION["ultimo"] = $nome;

$contato = [
    "nome" => $nome,
    "telefone" => $telefone,
    "categoria" => $categoria
];

$_SESSION["contatos"][] = $contato;

require_once "view_relatorio.php";

?>
