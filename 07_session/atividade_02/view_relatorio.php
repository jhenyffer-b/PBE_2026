<?php

if (isset($_SESSION["ultimo"])) {
    echo "<h3>Último contato cadastrado: " . $_SESSION["ultimo"] . "</h3>";
}

if (!isset($_SESSION["contatos"]) || count($_SESSION["contatos"]) == 0) {

    echo "<h2>Agenda vazia.</h2>";

} else {

    $familia = 0;
    $amigos = 0;
    $trabalho = 0;

    echo "<h2>Lista de Contatos</h2>";

    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Posição</th>";
    echo "<th>Nome</th>";
    echo "<th>Telefone</th>";
    echo "<th>Categoria</th>";
    echo "<th>Excluir</th>";
    echo "</tr>";

    foreach ($_SESSION["contatos"] as $posicao => $contato) {

        echo "<tr>";

        echo "<td>" . $posicao . "</td>";
        echo "<td>" . $contato["nome"] . "</td>";
        echo "<td>" . $contato["telefone"] . "</td>";
        echo "<td>" . $contato["categoria"] . "</td>";

        echo "<td><a href='excluir.php?id=" . $posicao . "'>Excluir</a></td>";

        echo "</tr>";

        if ($contato["categoria"] == "Família") {
            $familia++;
        } elseif ($contato["categoria"] == "Amigos") {
            $amigos++;
        } else {
            $trabalho++;
        }

    }

    echo "</table>";

    echo "<h3>Total de contatos: " . count($_SESSION["contatos"]) . "</h3>";

    echo "<h3>Contatos por categoria:</h3>";

    echo "Família: " . $familia . "<br>";
    echo "Amigos: " . $amigos . "<br>";
    echo "Trabalho: " . $trabalho . "<br>";

}

?>

<br>

<a href="view.php">Cadastrar outro</a>
<br><br>

<a href="limpar.php">Limpar agenda</a>
