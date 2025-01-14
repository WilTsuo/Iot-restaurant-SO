<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado do Vento</title>
    <!-- Link para o Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Log do Vento</h1>
        <div class="text-center mb-4">
            <a href="../dashboard.php" class="btn btn-primary">Página Inicial</a>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Estado Atual do Vento</h2>
                <p class="card-text">
                    <?php
                        $valor_temp = file_get_contents("../secondaryfiles/vento/valor.txt"); 
                        if ($valor_temp >= "1") {
                            echo "Ventando";
                        } else{ 
                            echo "Sem Vento";
                        } 
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Data da Última Atualização do Vento</h2>
                <p class="card-text">
                    <?php
                        $data_temp = file_get_contents("../secondaryfiles/vento/hora.txt");
                        echo $data_temp;
                    ?>
                </p>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title">Estado do Vento</h2>
                <p class="card-text">
                    <?php
                        $valor_vento = file_get_contents("../secondaryfiles/vento/valor.txt");
                        if ($valor_vento > 0) {
                            echo '<img src="https://img.icons8.com/?size=100&id=MRaRs5lNk265&format=png&color=000000" alt="LED On">';
                        } else {
                            echo '<img src="https://img.icons8.com/?size=100&id=RPStf6ZgWZK4&format=png&color=000000" alt="LED Off">';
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