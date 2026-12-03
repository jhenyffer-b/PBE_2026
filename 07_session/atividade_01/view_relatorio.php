<?php
session_start();
?>

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title> Exibir </title>
</head>
<body>
    <h1>Relatorio da Session </h1>

    <?php if(isset($_SESSION['nome'])) : ?>
        <p>Nome: <?= $_SESSION['nome'] ?></p>
        <br>
        <p>Plano: <?= $_SESSION['plano'] ?></p>
    <?php else: ?>
        <p>Nenhum usuário guardado na session </p>
    <?php endif; ?>

    
     <h2>Playlist</h2>
     <?php if(isset($_SESSION['playlist'])) : ?>
        
         <p>Total de músicas: <? count($_SESSION['playlist']) ?></p>
         <table border="1">
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Música</th>
                    <th>Artista</th>
                    <th>Duração</th>
                </tr>
            <thead>
                <tbody>
                    <?php foreach($_SESSION['playlist'] as $id => $musica) : ?>
                        <tr>
                            <td><?= $id ?></td>
                            <td><?= $musica ['musica'] ?></td>
                            <td><?= $musica ['artista'] ?></td>
                            <td><?= $musica ['duracao'] ?></td>
                         </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
    <?php else: ?>
        <p> Playlist vazia </p>
        <?php endif; ?>
        <a href ="logica.php"> Voltar ao Início </a>
</body>
</html>



