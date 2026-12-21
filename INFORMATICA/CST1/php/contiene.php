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
                case "visualizzaInformazioniOrdine":
                    $codiceOrdine = $_REQUEST['codiceOrdine'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM Contiene WHERE Ordine=$codiceOrdine";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Articolo</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">Prezzo</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Articolo'].'</td>
                            <td scope="row">'.$record['Quantita'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="contiene.php?scelta=cancellaInformazioniOrdine&codiceOrdine='.$record['Ordine'].'&codiceArticolo='.$record['Articolo'].'">Elimina</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="contiene.php?scelta=formAggiungiArticoliOrdine&codiceOrdine='.$record['Ordine'].'">Aggiungi</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('<div class="alert alert-warning text-center"><h3>Nessuna Informazione Inserita</h3><h5>Torna indietro, e clicca inserisci informazioni</h5></div>');
                    }
                    $db->close();
                    break;

                case "formAggiungiArticoliOrdine":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $codice = $_REQUEST['codiceOrdine'];
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-4">
                                <h4>Ordine</h4>
                                <?php
                                    echo('<input class="form-control" type="text" id="inputCodiceOrdine" name="inputCodiceOrdine" value="'.$codice.'" aria-label="Disabled input example" disabled readonly>');
                                ?>
                            </div>
                            <div class="col-4">
                                <h4>Articolo</h4>
                                <select class="form-select" id="inputCodiceArticolo" name="inputCodiceArticolo" maxlength="20" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT codiceInterno, CodiceOE FROM articoli";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['codiceInterno'].'">'.$record['CodiceOE'].'</option>');
                                    }
                                ?>  
                                </select>                    
                            </div>
                            <div class="col-4">
                                <h4>Quantita</h4>
                                <input type="number" id="inputQuantita" name="inputQuantita" min="0" max="1000" required>
                            </div>
                            <input type="hidden" name="scelta" value="inserisciArticoliOrdine">                                
                            <button type="submit" class="btn btn-primary">Aggiungi informazioni</button>
                        </div>
                    </form>
                    <?php
                    $db->close();
                    break;
                
                case "inserisciArticoliOrdine":
                    $ordine = $_REQUEST['inputCodiceOrdine'];
                    $articolo = $_REQUEST['inputCodiceArticolo'];
                    $quantita = $_REQUEST['inputQuantita'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $queryPrezzo = "SELECT Prezzo FROM Articoli WHERE CodiceInterno = $articolo";
                    $risultato = $db->query($queryPrezzo);
                    $risultato = $risultato->fetch_assoc();
                    $prezzoSingoloArticolo = $risultato['Prezzo'];
                    $prezzoTotale = $prezzoSingoloArticolo * $quantita;

                    $queryInserimento = "INSERT INTO Contiene(Ordine, Articolo, Quantita, Prezzo) VALUES (?,?,?,?)";
                    $richiesta = $db->prepare($queryInserimento);
                    $richiesta->bind_param("iiii", $ordine, $articolo, $quantita, $prezzoTotale);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Informazioni Aggiunte</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE nell\'inserimento delle informazioni</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaInformazioniOrdine":
                    $ordine = $_REQUEST['codiceOrdine'];
                    $articolo = $_REQUEST['codiceArticolo'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM contiene WHERE Ordine=? AND Articolo=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ii", $ordine, $articolo);

                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Ordine Cancellato</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fatture</h3></div>');
                    $db->close();
                    break;
                
                default:
                    echo('<div class="alert alert-warning text-center"><h3>ERRORE nella scelta</h3></div>');
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>