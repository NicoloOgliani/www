<?php require_once("../include/libreria.php"); ?>
<!doctype html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino - Articoli</title>
        <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://jsdelivr.net">
    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta = $_REQUEST['scelta'] ?? "visualizzaArticoli";
            
            echo('<div class="container">');
            switch($scelta){
                case "visualizzaArticoli":
                    echo('<div class="d-flex justify-content-between align-items-center mb-3">
                            <h2>Lista Articoli</h2>
                            <a href="articoli.php?scelta=formNuoviArticoli" class="btn btn-success">+ Nuovo Articolo</a>
                          </div>');
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "SELECT * FROM articoli";
                    $risultato = $db->query($query);

                    if($risultato && $risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped align-middle">
                            <thead><tr>
                            <th scope="col">CodiceInterno</th>
                            <th scope="col">CodiceOE</th>
                            <th scope="col">Descrizione</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">ScortaMinima</th>
                            <th scope="col">Scaffale</th>
                            <th scope="col">Ripiano</th>
                            <th scope="col" class="text-center">Azioni</th>
                            </tr></thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <th scope="row">'.$record['CodiceInterno'].'</th>
                            <td>'.$record['CodiceOE'].'</td>
                            <td>'.$record['Descrizione'].'</td>
                            <td>'.$record['Marca'].'</td>
                            <td>'.$record['Prezzo'].' €</td>
                            <td>'.$record['Quantita'].'</td>
                            <td>'.$record['ScortaMinima'].'</td>
                            <td>'.$record['Scaffale'].'</td>
                            <td>'.$record['Ripiano'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-sm" href="articoli.php?scelta=eliminaArticolo&Codice='.$record['CodiceInterno'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                        echo('</tbody></table>');
                    } else {
                        echo('<div class="alert alert-info">Nessun Articolo inserito</div>');
                    }
                    $db->close();
                    break;

                case "formNuoviArticoli":
                    include("../include/articoli.html");
                    break;

                case "inserisciArticoli":
                    $codiceOE = $_REQUEST['inputCodiceOE'];
                    $descrizione = $_REQUEST['inputDescrizione'];
                    $marca = $_REQUEST['inputMarca'];
                    $prezzo = $_REQUEST['inputPrezzo'];
                    $quantita = $_REQUEST['inputQuantita'];
                    $scortaMinima = $_REQUEST['inputScortaMinima'];
                    $scaffale = $_REQUEST['inputScaffale'];
                    $ripiano = $_REQUEST['inputRipiano'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO articoli(CodiceOE, Descrizione, Marca, Prezzo, Quantita, ScortaMinima, Scaffale, Ripiano) VALUES (?,?,?,?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("sssdiiss", $codiceOE, $descrizione, $marca, $prezzo, $quantita, $scortaMinima, $scaffale, $ripiano);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo articolo inserito correttamente</h3><a href="articoli.php?scelta=visualizzaArticoli" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo articolo</h3></div>');
                    $db->close();
                    break;

                case "eliminaArticolo":
                    $codice = $_REQUEST['Codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM articoli WHERE CodiceInterno=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $codice);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Articolo cancellato</h3><a href="articoli.php?scelta=visualizzaArticoli" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione articolo</h3></div>');
                    $db->close();
                    break;
            }
            echo('</div>');
        ?>    
        <script src="https://jsdelivr.net" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
