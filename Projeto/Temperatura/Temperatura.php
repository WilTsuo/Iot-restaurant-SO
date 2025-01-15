<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controlo de Temperatura</title>
    <!-- Link para o Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Log da Temperatura</h1>
        <div class="text-center mb-4">
            <a href="../dashboard.php" class="btn btn-primary">Página Inicial</a>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Temperatura Atual</h2>
                <p class="card-text">
                    <?php
                        $valor_temp = file_get_contents("../secondaryfiles/temperatura/valor.txt");
                        echo $valor_temp."Cº";
    
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Data da Última Atualização de Temperatura</h2>
                <p class="card-text">
                    <?php
                        $data_temp = file_get_contents("../secondaryfiles/temperatura/hora.txt");
                        echo $data_temp;
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Temperatura</h2>
                <p class="card-text">
                    <?php
                        $valor_led = file_get_contents("../secondaryfiles/temperatura/valor.txt");
                        if ($valor_led < 20) {
                            echo '<img src="https://img.icons8.com/?size=100&id=jxvLjadBt5cC&format=png&color=000000" alt="LED Off">';
                        } else {
                            echo '<img src="https://img.icons8.com/?size=100&id=6yomF9LAoWai&format=png&color=000000" alt="LED On">';
                        }
                    ?>
                </p>
            </div>
        </div>
    </div>
    <!-- Link para o Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>