<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="2">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>Histórico Controlo da Porta</h1>
        <h2>Estado (Data de Atualização)</h2>
        <br>
        <a href="../index1.html">Página Inicial</a>
        <br>
        <?php
            $historico = nl2br(file_get_contents("../secondaryfiles/porta/log.txt"));
            echo $historico;
        ?>
        
    </body> 
</html>