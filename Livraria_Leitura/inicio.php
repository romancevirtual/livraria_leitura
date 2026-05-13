<!DOCTYPE html>
<html lang="pt-br">
<head>    
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/mycss.css">
  <title>Livraria Leitura</title>
  <link rel="icon" href="imagens/favicon.png" type="image/png">
</head>
<body>
  <?php include("topo.php"); ?>
  <main class="container mt-4">
    <!-- CARROSSEL -->
    <div class="row justify-content-center mb-5">
      <div class="col-12 px-0">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">

          <div class="carousel-inner">
            <div class="carousel-item active">
              <img class="d-block w-100" src="imagens/001.jpg" alt="Slide 1">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="imagens/002.jpg" alt="Slide 2">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="imagens/003.jpg" alt="Slide 3">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="imagens/004.jpg" alt="Slide 4">
            </div>
          </div>
          <!-- CONTROLES DO CARROSSEL -->
          <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev" style="top: 50%; transform: translateY(-50%);">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Anterior</span>
          </a>
          <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next" style="top: 50%; transform: translateY(-50%);">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Próximo</span>
          </a>
        </div>
      </div>
    </div>
    <!-- TEXTO DE BOAS-VINDAS -->
    <div class="row">
      <div class="col-12 text-center">
        <p class="lead mb-4">📚 Bem-vindo à <strong>Livraria Leitura</strong>!<br><br>
        Aqui, cada página vira uma aventura. Navegue por histórias inesquecíveis, descubra novos autores e aproveite ofertas exclusivas.<br>
        Transforme seu tempo livre em momentos incríveis — com um bom livro ao seu lado.
        </p>
      </div>
    </div>
  <!-- DESTAQUES VISUAIS -->
    <div class="row text-center my-5">
  <div class="col-md-4 mb-3">
    <i class="fas fa-tags fa-2x text-primary mb-2"></i>
    <h5>Ofertas imperdíveis</h5>
    <p>Descontos em best-sellers e lançamentos toda semana.</p>
  </div>
  <div class="col-md-4 mb-3">
    <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
    <h5>Entrega rápida</h5>
    <p>Receba seus livros com agilidade e segurança.</p>
  </div>
  <div class="col-md-4 mb-3">
    <i class="fas fa-star fa-2x text-primary mb-2"></i>
    <h5>Seleção especial</h5>
    <p>Títulos escolhidos com curadoria para todos os gostos.</p>
  </div>
<a class="btn btn-secondary" href="livros.php" style="display: block; margin: 0 auto; width: fit-content;">
    <i class="fa-solid fa-book-open mr-2"></i>Veja nossas ofertas
</a>
</div>
  <!-- DEPOIMENTO -->
  <div class="text-center mt-5">
    <h3 class="mb-3">O que dizem nossos leitores</h3>
      <blockquote class="blockquote">
        <p>"Encontrei livros incríveis com preços ótimos. Atendimento nota 10!"</p>
          <footer class="blockquote-footer">Ana Souza, São Paulo</footer>
      </blockquote>
  </div>
  </main>
  <?php include("rodape.php"); ?>
  <!-- SCRIPTS -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
