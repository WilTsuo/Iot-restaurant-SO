<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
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
            <h5 class="card-title">Luminosidade: <span class="text-warning">LOW</span></h5>
            <img src="https://img.icons8.com/color/96/sun--v1.png" alt="Sol">
            <p class="mt-3"><b>Atualização:</b><br> 2020/04/22 15:31:00</p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card de Temperatura -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Temperatura: <span class="text-info">15.35 °C</span></h5>
            <img src="https://img.icons8.com/color/96/thermometer.png" alt="Termômetro">
            <p class="mt-3"><b>Atualização:</b><br> 2020/05/02 22:19:44</p>
            <a href="" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Vento -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vento: <span class="text-danger">Fechado</span></h5>
            <img src="https://img.icons8.com/color/96/wind.png" alt="Vento">
            <p class="mt-3"><b>Atualização:</b><br> 2020/04/22 18:44:51</p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card da Porta -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Porta: <span class="text-danger">Fechada</span></h5>
            <img src="https://img.icons8.com/color/96/door-closed.png" alt="Porta Fechada">
            <p class="mt-3"><b>Atualização:</b><br> 2020/04/22 18:44:51</p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Motion -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Motion:</h5>
            <img src="https://img.icons8.com/?size=100&id=2205&format=png&color=000000" alt="Motion">
            <p class="mt-3"><b>Atualização:</b><br><?php echo date('d/m/Y H:i:s'); ?></p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card da Humidade -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Humidade:</h5>
            <img src="https://img.icons8.com/color/96/humidity.png" alt="Humidade">
            <p class="mt-3"><b>Atualização:</b><br><?php echo date('d/m/Y H:i:s'); ?></p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card do Fumo -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Fumo:</h5>
            <div class="d-flex justify-content-center">
            <img src="https://img.icons8.com/?size=100&id=17928&format=png&color=000000" alt="Fumo" style="max-width: 200px; max-height: 200px ; scale: 120% ; padding: 25px ">
            </div>
            <p class="mt-3"><b>Atualização:</b><br><?php echo date('d/m/Y H:i:s'); ?></p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
      <!-- Card da Webcam -->
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Webcam:</h5>
            <div class="d-flex justify-content-center">
              <?php echo "<img src='img/webcam.png?id=" . time() . "'style='max-width: auto; max-height: 150px;'>"; ?>
            </div>
            <p class="mt-3"><b>Atualização:</b><br><?php echo date('d/m/Y H:i:s'); ?></p>
            <a href="#" class="btn btn-link">Histórico</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Link para o Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
