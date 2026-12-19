<?php
    // Passo 1 - Abrir conexão desenvolvimento
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "amadicas";
    $conecta = mysqli_connect($servidor,$usuario,$senha,$banco);


    // Passo 2 - Testar conexão
    if (!$conecta) {
        die ("Não foi possível conectar ao banco MySQL");
    }
?>
