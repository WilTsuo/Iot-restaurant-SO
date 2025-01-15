<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="2">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel de Sensores</title>
  <!-- Link para o Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Projeto de IRSO</h2>
    <div class="row text-center">
      <!-- Card de Luminosidade -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Estado: <span class="text-warning">
              <!-- Informações do luminosidade -->
              <?php 
                $luminosidade = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=luz'); 
                if ($luminosidade < "1") {
                  echo "Dia";
                } elseif ($luminosidade > "0") {
                  echo "Noite";
                } 
              ?>
            </span></h5>
            <!-- Muda o icone Conforme as Informações da luminosidade -->
            <?php 
                $luminosidade = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=luz'); 
                if ($luminosidade == 0) {
                      echo '<img src="https://img.icons8.com/?size=100&id=KKNJ5J26cMBE&format=png&color=000000" alt="LED On">';
                  } else {
                      echo '<img src="https://img.icons8.com/?size=100&id=64342&format=png&color=000000" alt="LED Off">';
                  }
              ?>          
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização da luminosidade -->
            <?php 
              $data_luminosidade = file_get_contents("secondaryfiles/luz/hora.txt");
              echo $data_luminosidade; 
            ?></p>
            <a href="Luz/Luz.php" class="btn btn-link">Log</a>
            <a href="Luz/HistLuz.php" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card de Temperatura -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Temperatura: <span class="text-info">
              <!-- Informações da Temperatura -->
              <?php 
                $temperatura = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=temperatura'); 
                echo "$temperatura";
              ?>
            </span></h5>
            <img src="https://img.icons8.com/color/96/thermometer.png" alt="Termômetro">
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização da temperatura -->
            <?php       
              $data_temperatura = file_get_contents("secondaryfiles/temperatura/hora.txt");
              echo $data_temperatura;
            ?></p>
            <a href="Temperatura/Temperatura.php" class="btn btn-link">Log</a>
            <a href="Temperatura/HistTemp.php" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Vento -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vento: <span class="text-info">
              <!-- Informações do vento -->
              <?php 
                $vento = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=vento'); 
                if ($vento < "1") {
                  echo "Com Vento";
                } elseif ($vento > "0") {
                  echo "Sem Vento";
                } 
              ?>
            </span></h5>
            <img src="https://img.icons8.com/color/96/wind.png" alt="Vento">
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização do Vento -->
            <?php 
              $data_vento = file_get_contents("secondaryfiles/vento/hora.txt");
              echo $data_vento;  
              ?></p>
            <a href="Vento/Vento.php" class="btn btn-link">Log</a>
            <a href="Vento/HistVento.php" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Fumo -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Fumo: <span class="text-danger">
              <!-- Informações do fumo -->
              <?php 
                $fumo = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=fumo'); 
                echo "$fumo"."%";
              ?>
            </span></h5>
            <div class="d-flex justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=17928&format=png&color=000000" alt="Fumo">
            </div>
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização do Fumo -->
              <?php 
                $data_fumo = file_get_contents("secondaryfiles/fumo/hora.txt");
                  echo $data_fumo;    
              ?></p>
            <a href="Fumo/Fumo.php" class="btn btn-link">Log</a>
            <a href="Fumo/HistFumo.php" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Movimento -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Movimento: <span class="text-danger">
              <!-- Informações do movimento-->
              <?php 
                $movimento = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=movimento'); 
                echo "$movimento";
              ?>
            </span></h5>
            <div class="d-flex justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=2205&format=png&color=000000" alt="Movimento">
            </div>
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização de movimento -->
            <?php 
              $data_movimento = file_get_contents("secondaryfiles/movimento/hora.txt");
              echo $data_movimento;
            ?></p>
            <a href="Movimento/Movimento.php" class="btn btn-link">Log</a>
            <a href="Movimento/HistMovimento.php" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card da Humidade -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Humidade: <span class="text-info">
                <!-- Informações do humidade -->
              <?php 
                $humidade = file_get_contents('http://localhost/2024-2025/IRSO%20-%20PHP/Projeto/api/api.php?nome=humidade'); 
                echo "$humidade"."%";
              ?>
            </span></h5>
            <img src="https://img.icons8.com/color/96/humidity.png" alt="Humidade">
            <p class="mt-3"><b>Atualização:</b><br>
            <!-- Data de atualização de Humidade -->
            <?php 
              $data_humidade = file_get_contents("secondaryfiles/humidade/hora.txt");
              echo $data_humidade; 
            ?></p>
            <a href="Humidade/Humidade.php" class="btn btn-link">Log</a>
            <a href="Humidade/HistHumidade.php" class="btn btn-link">Historico:</a>
          </div>
        </div>
      </div>
      <!-- Card da Webcam -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Webcam:</h5>
            <div class="d-flex justify-content-center">
              <!-- Informações do Webcam -->
              <?php 
                $webcamImage = 'img/webcam_output/webcam.png';
                if (!file_exists($webcamImage)) {
                  $webcamImage = 'https://img.icons8.com/?size=100&id=7wadYcIlEvLK&format=png&color=000000';
                }
                echo "<img src='$webcamImage?id=" . time() . "' style='max-width: auto; max-height: 150px;'>";
              ?>
            </div>
            <p class="mt-3"><b>Atualização:</b><br><?php echo date('d/m/Y H:i:s'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Link para o Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>