<?php
session_start();
//pega o campo id da url, e salva o valor na variavel $id
$id = $_GET['id'];

//remover UM item da lista
unset($_SESSION['turma'][$id]);

echo "<h4>Removendo da lista</h4>";
//exibir a lista atualizada
require_once "view_relatorio.php";