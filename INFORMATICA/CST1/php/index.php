<!doctype html>
<html lang="it">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Gestione Magazzino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="index.php">Magazzino</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMagazzino" aria-controls="navbarMagazzino" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMagazzino">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.php">Dashboard</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Articoli</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="articoli.php?scelta=visualizzaArticoli">Lista Articoli</a></li>
                <li><a class="dropdown-item" href="articoli.php?scelta=formNuovoArticolo">Nuovo Articolo</a></li>
                <li><a class="dropdown-item" href="categoria.php?scelta=visualizzaCategorie">Categorie</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Veicoli</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="modelloVeicolo.php?scelta=visualizzaModelli">Modelli Veicoli</a></li>
                <li><a class="dropdown-item" href="associa.php?scelta=visualizzaAssociazioni">Associazioni</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="clienti.php?scelta=visualizzaClienti">Clienti</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="fornitori.php?scelta=visualizzaFornitori">Fornitori</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="fatture.php?scelta=visualizzaFatture">Fatture</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <?php
      include("../include/index.html");
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>