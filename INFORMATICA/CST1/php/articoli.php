<!doctype html>
<?php
    require("../include/libreria.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta;

            if($_REQUEST['scelta'])
                $scelta = $_REQUEST['scelta'];
            else
                $scelta = null;
            
            switch($scelta){
                case "visualizzaArticoli":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM articoli";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">CodiceInterno</th>
                            <th scope="col">CodiceOE</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Descrizione</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">ScortaMinima</th>
                            <th scope="col">Scaffale</th>
                            <th scope="col">Ripiano</th>
                            <th scope="col">Azioni</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['CodiceInterno'].'</td>
                            <td scope="row">'.$record['CodiceOE'].'</td>
                            <td scope="row">'.$record['Tipo'].'</td>
                            <td scope="row">'.$record['Descrizione'].'</td>
                            <td scope="row">'.$record['Marca'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td scope="row">'.$record['Quantita'].'</td>
                            <td scope="row">'.$record['ScortaMinima'].'</td>
                            <td scope="row">'.$record['Scaffale'].'</td>
                            <td scope="row">'.$record['Ripiano'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="articoli.php?scelta=eliminaArticolo&codice='.$record['CodiceInterno'].'">Elimina</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="rifornisce.php?scelta=visualizzaRifornimenti&codice='.$record['CodiceInterno'].'">Visualizza Rifornimenti</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="rifornisce.php?scelta=formNuovoRifornimento&codice='.$record['CodiceInterno'].'">Aggiungi Rifornimenti</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun Articolo inserito');
                    }
                    $db->close();
                    break;

                case "formNuovoArticolo":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-4">
                                <h4>Codice OE</h4>
                                <input type="text" class="form-control" id="inputCodiceOE" name="inputCodiceOE" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Tipo</h4>
                                <select class="form-select" id="inputTipo" name="inputTipo" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT * FROM Categorie";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['Tipo'].'">'.$record['Tipo'].' '.$record['Descrizione'].'</option>');
                                    }
                                ?>
                                </select>
                                <br /><br />
                                <h4>Descrizione</h4>
                                <input type="text" class="form-control" id="inputDescrizione" name="inputDescrizione" maxlength="100" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-4">
                                <h4>Marca</h4>
                                <input type="text" class="form-control" id="inputMarca" name="inputMarca" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Prezzo</h4>
                                <input type="number" class="form-control" id="inputPrezzo" name="inputPrezzo" min="0" step="0.01" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Quantita</h4>
                                <input type="number" class="form-control" id="inputQuantita" name="inputQuantita" min="0" step="1" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                            </div>
                            <div class="col-4">
                                <h4>Scorta Minima</h4>
                                <input type="number" class="form-control" id="inputScortaMinima" name="inputScortaMinima" min="0" step="1" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Scaffale</h4>
                                <input type="text" class="form-control" id="inputScaffale" name="inputScaffale" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Ripiano</h4>
                                <input type="text" class="form-control" id="inputRipiano" name="inputRipiano" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <input type="hidden" name="scelta" value="inserisciArticoli">
                            <button type="submit" class="btn btn-primary">Aggiungi nuovo Articolo</button>
                        </div>
                    </form>
                    <?php
                    break;

                case "inserisciArticoli":
                    $codiceOE = $_REQUEST['inputCodiceOE'];
                    $tipo = $_REQUEST['inputTipo'];
                    $descrizione = $_REQUEST['inputDescrizione'];
                    $marca = $_REQUEST['inputMarca'];
                    $prezzo = $_REQUEST['inputPrezzo'];
                    $quantita = $_REQUEST['inputQuantita'];
                    $scortaMinima = $_REQUEST['inputScortaMinima'];
                    $scaffale = $_REQUEST['inputScaffale'];
                    $ripiano = $_REQUEST['inputRipiano'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO articoli(CodiceOE, Tipo, Descrizione, Marca, Prezzo, Quantita, ScortaMinima, Scaffale, Ripiano) VALUES (?,?,?,?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ssssdiiss", $codiceOE, $tipo, $descrizione, $marca, $prezzo, $quantita, $scortaMinima, $scaffale, $ripiano);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo articolo inserito correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo articolo</h3></div>');
                    $db->close();
                    break;

                case "eliminaArticolo":
                    $codice = $_REQUEST['codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    //inizio pulizia: pulizia dell'associazione tra articolo e modelli veicolo
                    $queryPuliziaModelliVeicoli = "DELETE FROM Associa WHERE Articolo=?";
                    $richiesta = $db->prepare($queryPuliziaModelliVeicoli);
                    $richiesta->bind_param("i", $codice);
                    if($richiesta->execute()){              //in caso vada a buon fine, proseguo con la cancellazione di articolo e fatture
                        $richiesta->close();

                        $queryPuliziaFatture = "DELETE FROM Comprende WHERE Articolo=?";
                        $richiesta = $db->prepare($queryPuliziaFatture);
                        $richiesta->bind_param("i", $codice);
                        if($richiesta->execute()){          //in caso vada a buon fine, proseguo con la cancellazione di articolo e ordine
                            $richiesta->close();

                            $queryPuliziaOrdine = "DELETE FROM Contiene WHERE Articolo=?";
                            $richiesta = $db->prepare($queryPuliziaOrdine);
                            $richiesta->bind_param("i", $codice);
                            if($richiesta->execute()){      //in caso vada a buon fine, proseguo con la cancellazione di articolo e rifornisce
                                $richiesta->close();

                                $queryPuliziaRifornimenti = "DELETE FROM Rifornisce WHERE Articolo=?";
                                $richiesta = $db->prepare($queryPuliziaRifornimenti);
                                $richiesta->bind_param("i", $codice);
                                if($richiesta->execute()){  //in caso vada a buon fine, concludo con la cancellazione dell'articolo stesso
                                    $query = "DELETE FROM articoli WHERE CodiceInterno=?";
                                    $richiesta = $db->prepare($query);
                                    $richiesta->bind_param("i", $codice);
                                    
                                    if($richiesta->execute())
                                        echo('<div class="alert alert-success text-center"><h3>Articolo Cancellato</h3></div>');
                                    else
                                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione articolo</h3></div>');
                                }
                                else
                                    echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione articolo</h3></div>');
                            }
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione articolo</h3></div>');
                        }
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione articolo</h3></div>');
                    }
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione articolo</h3></div>');
                    $db->close();
                    break;
            }
        ?>    

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>