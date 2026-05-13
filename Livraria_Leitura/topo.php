<header>
    <!-- BANNER -->
    <div class="text-center py-4" style="background-color: #f1f3f5;">
        <a href="inicio.php" aria-label="Voltar para a página inicial">
            <img src="imagens/banner.png" alt="Logo da Livraria Leitura" class="img-fluid" style="max-height: 75px;">
        </a>
    </div>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #005aa7;">
        <div class="container">
            <!-- BOTÃO HOME -->
            <a class="navbar-brand" href="inicio.php">
                <i class="fas fa-home text-light" title="Início"></i>
            </a>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
            <!-- BOTÃO MENU MOBILE -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- LINKS -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-flex justify-content-between w-100 align-items-center">
                    <div class="d-flex align-items-center">
                        <ul class="navbar-nav ml-3" style="font-size: 1.2em;">
                            <li class="nav-item">
                                <a class="nav-link text-light" href="sobre.php">Sobre</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-light" href="livros.php">Catálogo</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-light" href="contato.php">Contato</a>
                            </li>
                        </ul>
                    </div>
                    <!-- CAMPO DE BUSCA -->
                    <form class="form-inline ml-auto align-items-center" role="search" action="livros.php" method="get">
                    <input class="form-control mr-2" type="search" name="q"
                        placeholder="Busque livros por nome, autor..." aria-label="Buscar livros">
                    <button type="submit" class="p-0 border-0 bg-transparent d-inline-flex align-items-center justify-content-center" style="width: 1.5rem; height: 1.5rem;">
                    <i class="fas fa-search text-light" title="Buscar"></i>
                    </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</header>
