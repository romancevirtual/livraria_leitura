<!DOCTYPE html>
<html lang="pt-br">
<head>    
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/mycss.css">
  <title>Contato - Livraria Leitura</title>
  <link rel="icon" href="imagens/favicon.png" type="image/png">
</head>
<body>
  <?php include("topo.php"); ?>
  <main class="container mt-5 mb-5">
    <div class="row">
      <div class="col-12">
        <h2 class="mb-4">Fale conosco</h2>
      </div>
    </div>
    <div class="row">
      <!-- FORMULÁRIO -->
      <div class="col-md-6 mb-4">
        <fieldset>
          <legend class="mb-4">Formulário de contato</legend>
          <?php
            if (isset($_GET['sucesso'])) {
              echo '<div class="alert alert-success">Mensagem enviada com sucesso!</div>';
            }
          ?>
          <form class="needs-validation" novalidate method="post" action="salvar_dados.php">
            <div class="form-group">
              <label for="validationCustom01">Nome</label>
              <input type="text" class="form-control" id="validationCustom01" name="nome" placeholder="Seu nome completo" minlength="5" required>
              <div class="invalid-feedback">Por favor, informe seu nome.</div>
            </div>
            <div class="form-group">
              <label for="validationCustom02">E-mail</label>
              <input type="email" class="form-control" id="validationCustom02" name="email" placeholder="exemplo@email.com" required>
              <div class="invalid-feedback">Por favor, informe um e-mail válido.</div>
            </div>
            <div class="form-group">
              <label for="validationCustom03">Cidade</label>
              <input type="text" class="form-control" id="validationCustom03" name="cidade" placeholder="Digite sua cidade" required>
              <div class="invalid-feedback">Por favor, informe a sua cidade.</div>
            </div>
            <div class="form-group">
              <label for="validationCustom04">Estado</label>
              <select class="custom-select" id="validationCustom04" name="estado" required>
                <option value="">Selecione uma opção</option>
                <option value="BA">Bahia</option>
                <option value="MG">Minas Gerais</option>
                <option value="SP">São Paulo</option>
                <option value="RJ">Rio de Janeiro</option>
              </select>
              <div class="invalid-feedback">Por favor, selecione um estado.</div>
            </div>
            <div class="form-group">
              <label for="validationCustom05">Mensagem</label>
              <textarea class="form-control" id="validationCustom05" name="mensagem" placeholder="Escreva sua dúvida ou mensagem..." rows="4" required></textarea>
              <div class="invalid-feedback">Por favor, informe a sua dúvida.</div>
            </div>
            <div class="text-center mt-4">
              <button class="btn btn-secondary mr-2" type="submit">Enviar</button>
              <button class="btn btn-primary" type="reset">Limpar</button>
            </div>
          </form>
        </fieldset>
      </div>
      <!-- MAPA -->
      <div class="col-md-6 mb-4">
        <fieldset>
          <legend class="mb-4">Nossa localização</legend>
          <div class="embed-responsive embed-responsive-16by9">
            <iframe
              class="embed-responsive-item"
              src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15008.630688102165!2d-43.925127!3d-19.875563!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xa69a8ac6594c1b%3A0xa6ea492cdd313f8c!2sLeitura!5e0!3m2!1spt-BR!2sbr!4v1724083205314!5m2!1spt-BR!2sbr"
              allowfullscreen
              loading="lazy"
            ></iframe>
          </div>
        </fieldset>
      </div>
    </div>
  </main>
  <?php include("rodape.php"); ?>
  <!-- SCRIPTS -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script>
    (function () {
      'use strict';
      window.addEventListener('load', function () {
        var forms = document.getElementsByClassName('needs-validation');
        Array.prototype.forEach.call(forms, function (form) {
          form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
              event.preventDefault();
              event.stopPropagation();
            }
            form.classList.add('was-validated');
          }, false);
        });
      }, false);
    })();
  </script>
</body>
</html>