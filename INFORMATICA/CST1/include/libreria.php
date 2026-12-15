<?php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASSWORD = "";
$DB_NAME = "cs05_p73";

function scriviNavBarAdmin(){
    echo('
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom mb-4">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">Autoricambi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="articoli.php?scelta=visualizzaArticoli">Articoli</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="clienti.php?scelta=visualizzaClienti">Clienti</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="fornitore.php?scelta=visualizzaFornitori">Fornitori</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="fatture.php?scelta=visualizzaFatture">Fatture</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    ');
}
?>
