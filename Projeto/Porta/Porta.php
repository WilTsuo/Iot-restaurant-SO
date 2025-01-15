<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="2">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>Controlo da Porta</h1><a href="../index1.html">Página Inicial</a>
        <h1>Estado da Porta</h1>
        <?php
            $estado_porta = file_get_contents("../secondaryfiles/porta/valor.txt");
            if ($estado_porta == 1) {
                echo "A porta está aberta!";
                ?>
                <br><br>
                <img src="../img/open_door.png" alt="Porta aberta">
                <?php
            } else {
                echo "A porta está fechada!\n";
                ?>
                <br><br>
                <img src="../img/closed_door.png" alt="Porta fechada">
                <?php
            }
            ?>
            <?php
        ?>
        <h1>Data da ultima atualização da Porta</h1>
        <?php
            $data_temp = file_get_contents("../secondaryfiles/porta/hora.txt");
            echo $data_temp 
        ?>
    </body> 
</html>