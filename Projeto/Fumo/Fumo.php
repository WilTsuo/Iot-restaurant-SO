<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado do Fumo</title>
    <!-- Link para o Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Log do Fumo</h1>
        <div class="text-center mb-4">
            <a href="../dashboard.php" class="btn btn-primary">Página Inicial</a>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Porcentagem atual de Fumo</h2>
                <p class="card-text">
                    <?php
                        $valor_temp = file_get_contents("../secondaryfiles/fumo/valor.txt");
                        echo $valor_temp . "%";
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Data da Última Atualização do Fumo</h2>
                <p class="card-text">
                    <?php
                        $data_temp = file_get_contents("../secondaryfiles/fumo/hora.txt");
                        echo $data_temp;
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Estado do Ar</h2>
                <p class="card-text">
                    <?php
                        $valor_fumo = file_get_contents("../secondaryfiles/fumo/valor.txt");
                        if ($valor_fumo >= 90) {
                            echo '<img src="https://img.icons8.com/?size=100&id=X99BzWwqlv57&format=png&color=000000" alt="100%">';
                        }else if ($valor_fumo <= 90 && $valor_fumo >= 20) {
                            echo '<img src="https://img.icons8.com/?size=100&id=gIvBvlEJ8hhl&format=png&color=000000" alt="LED On">';  
                        } else {
                            echo '<img src="https://img.icons8.com/?size=100&id=qv6FXya0DSby&format=png&color=000000" alt="LED Off">';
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