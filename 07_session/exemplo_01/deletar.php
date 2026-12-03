<?php
    session_start();

    //REMOVER DA LISTA 
    //REMOVER APENAS 1 ITEM

   // unset($_SESSION['nome']);
   // unset($_SESSION['turma'][1]);

    session_destroy();

    echo "<h4>Após Remover </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
    echo "<a href='deletar.php'> Apagar </a>";
    
?>