<?php
    header('Content-Type: text/html; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //echo "Recebido POST";

        if (isset($_POST["nome_temp"]) && isset($_POST["valor_temp"]) && isset($_POST["nome_luz"]) && isset($_POST["valor_luz"]) && isset($_POST["nome_mov"]) && isset($_POST["valor_mov"]) && isset($_POST["nome_hum"]) && isset($_POST["valor_hum"]) && isset($_POST["hora"])) {
            file_put_contents("../secondaryfiles/". $_POST['nome_temp'] . "/valor.txt", "$_POST[valor_temp]");
            file_put_contents("../secondaryfiles/". $_POST['nome_temp'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_temp'] . "/nome.txt", "$_POST[nome_temp]");
            file_put_contents("../secondaryfiles/". $_POST['nome_temp'] . "/log.txt", "$_POST[hora];$_POST[valor_temp]"."\n", FILE_APPEND);

            file_put_contents("../secondaryfiles/". $_POST['nome_hum'] . "/valor.txt", "$_POST[valor_hum]");
            file_put_contents("../secondaryfiles/". $_POST['nome_hum'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_hum'] . "/nome.txt", "$_POST[nome_hum]");
            file_put_contents("../secondaryfiles/". $_POST['nome_hum'] . "/log.txt", "$_POST[hora];$_POST[valor_hum]"."\n", FILE_APPEND);

            file_put_contents("../secondaryfiles/". $_POST['nome_mov'] . "/valor.txt", "$_POST[valor_mov]");
            file_put_contents("../secondaryfiles/". $_POST['nome_mov'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_mov'] . "/nome.txt", "$_POST[nome_mov]");
            file_put_contents("../secondaryfiles/". $_POST['nome_mov'] . "/log.txt", "$_POST[hora];$_POST[valor_mov]"."\n", FILE_APPEND);

            file_put_contents("../secondaryfiles/". $_POST['nome_luz'] . "/valor.txt", "$_POST[valor_luz]");
            file_put_contents("../secondaryfiles/". $_POST['nome_luz'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_luz'] . "/nome.txt", "$_POST[nome_luz]");
            file_put_contents("../secondaryfiles/". $_POST['nome_luz'] . "/log.txt", "$_POST[hora];$_POST[valor_luz]"."\n", FILE_APPEND);
        
            file_put_contents("../secondaryfiles/". $_POST['nome_fum'] . "/valor.txt", "$_POST[valor_fum]");
            file_put_contents("../secondaryfiles/". $_POST['nome_fum'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_fum'] . "/nome.txt", "$_POST[nome_fum]");
            file_put_contents("../secondaryfiles/". $_POST['nome_fum'] . "/log.txt", "$_POST[hora];$_POST[valor_fum]"."\n", FILE_APPEND);

            file_put_contents("../secondaryfiles/". $_POST['nome_vent'] . "/valor.txt", "$_POST[valor_vent]");
            file_put_contents("../secondaryfiles/". $_POST['nome_vent'] . "/hora.txt", "$_POST[hora]");
            file_put_contents("../secondaryfiles/". $_POST['nome_vent'] . "/nome.txt", "$_POST[nome_vent]");
            file_put_contents("../secondaryfiles/". $_POST['nome_vent'] . "/log.txt", "$_POST[hora];$_POST[valor_vent]"."\n", FILE_APPEND);

        } else {
            http_response_code(400);
            echo('{"erro":"Os parametros recebidos não são validos"}'.PHP_EOL);
            exit();   
        }
    } elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
        //echo "Recebido GET";
        if (isset($_GET["nome"])) {
            switch($_GET["nome"]) {
                case "temperatura": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                case "humidade": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                case "movimento": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                case "luz": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                case "fumo": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                case "vento": 
                    echo file_get_contents("../secondaryfiles/".$_GET["nome"]."/valor.txt");
                    break;
                default:
                    http_response_code(400);
                    echo('{"erro": "Parametros do GET não reconhecidos"}');
                    break;
            }
        }else {
            http_response_code(400);
            echo('{"erro": "faltam parametros no GET"}');
        }
    } else {
        echo('{"erro": "Método'.$_SERVER["REQUEST_METHOD"].'não permitido!"}');
    }
?>