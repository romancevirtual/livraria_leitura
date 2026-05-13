<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/mycss.css">
  <title>Catálogo - Livraria Leitura</title>
  <link rel="icon" href="imagens/favicon.png" type="image/png">
</head>
<body>
  <?php include("topo.php"); ?>
  <main class="container mt-5 mb-5">
    <div class="row">
      <div class="col-12">
        <h2 class="mb-4">Livros</h2>
      </div>
    </div>
    <div class="row">
    <div class="card-deck mb-5">
      <!-- CARD 1 -->
      <div class="card">
        <img class="card-img-top" src="imagens/clarice1.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">A Hora da Estrela<br><small class="text-muted">Clarice Lispector</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 25,99</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
      <!-- CARD 2 -->
      <div class="card">
        <img class="card-img-top" src="imagens/sylvia1.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">A Redoma de Vidro<br><small class="text-muted">Sylvia Plath</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 51,72</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
      <!-- CARD 3 -->
      <div class="card">
        <img class="card-img-top" src="imagens/virginia1.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Mrs. Dalloway<br><small class="text-muted">Virginia Woolf</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 42,90</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
      <!-- CARD 4 -->
      <div class="card">
        <img class="card-img-top" src="imagens/kafka.jpeg">
        <div class="card-body text-center">
          <h5 class="card-title">A Metamorfose<br><small class="text-muted">Franz Kafka</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 40,51</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
            <!-- CARD 5 -->
      <div class="card">
        <img class="card-img-top" src="imagens/machado.jpeg">
        <div class="card-body text-center">
          <h5 class="card-title">O Alienista<br><small class="text-muted">Machado de Assis</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 38,90</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
            <!-- CARD 6 -->
      <div class="card">
        <img class="card-img-top" src="imagens/shakespeare.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Hamlet<br><small class="text-muted">William Shakespeare</small></h5>
          <p class="card-text text-primary font-weight-bold">R$ 33,90</p>
          <a href="#" class="btn btn-secondary"><i class="fa-solid fa-cart-shopping mr-2"></i>Comprar</a>
        </div>
      </div>
    </div>
  </main>
  <?php include("rodape.php"); ?>
  <!-- SCRIPTS -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
