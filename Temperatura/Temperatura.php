<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="2">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>Controlo de Temperatura</h1><a href="../index1.html">Página Inicial</a>
        <h1>Temperatura Atual</h1>
        <?php
            $valor_temp = file_get_contents("../secondaryfiles/temperatura/valor.txt");
            echo $valor_temp."ºC" 
        ?>
        <h1>Data da ultima atualização da Temperatura</h1>
        <?php
            $data_temp = file_get_contents("../secondaryfiles/temperatura/hora.txt");
            echo $data_temp 
        ?>
        <h1>Estado do LED</h1>
        <?php
            $valor_led = file_get_contents("../secondaryfiles/led/valor.txt");
            $data_led = file_get_contents("../secondaryfiles/led/data.txt");
            if ($valor_led == 0) {
                ?><img src="..\img\led-off.png"><?php
            } else {
                ?><img src="..\img\led-on.png"><?php
            }
        ?>
    </body> 
</html>