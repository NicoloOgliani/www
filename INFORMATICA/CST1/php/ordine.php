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
                case "visualizzaOrdini":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM Ordini";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Numero</th>
                            <th scope="col">Data Emisione</th>
                            <th scope="col">Stato</th>
                            <th scope="col">Fornitore</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Numero'].'</td>
                            <td scope="row">'.$record['DataEmissione'].'</td>
                            <td scope="row">'.$record['Stato'].'</td>
                            <td scope="row">'.$record['Fornitore'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnEliminaOrdine" href="ordine.php?scelta=cancellaOrdine&numero='.$record['Numero'].'">Elimina</a></td>
                            <td class="text-center"><a class="btn btn-outline-warning btn-lg" id="btnVisualizzaInformazioniOrdine" href="contiene.php?scelta=visualizzaInformazioniOrdine&codiceOrdine='.$record['Numero'].'">Visualizza Informazioni</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnInserisciInformazioni" href="contiene.php?scelta=formAggiungiArticoliOrdine&codiceOrdine='.$record['Numero'].'">Aggiungi Informazioni</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun ordine inserito');
                    }
                    $db->close();
                    break;

                case "formNuovoOrdine":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-4">
                                <h4>Data Emmisione</h4>
                                <input type="date" class="form-control" id="inputDataEmisione" name="inputDataEmisione" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-4">
                                <h4>Stato</h4>
                                <select class="form-select" id="inputStato" name="inputStato" aria-describedby="inputGroup-sizing-default">
                                    <option value="Emesso">Emesso</option>;
                                    <option value="Consegnato">Consegnato</option>;
                                </select>
                            </div>
                            <div class="col-4">
                                <h4>Fornitore</h4>
                                <select class="form-select" id="inputFornitore" name="inputFornitore" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT PartitaIva FROM Fornitori";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['PartitaIva'].'">'.$record['PartitaIva'].'</option>');
                                    }
                                ?>
                                </select>
                            </div>
                            <br /><br />
                            <input type="hidden" name="scelta" value="inserisciOrdine">
                            <button type="submit" class="btn btn-primary">Aggiungi nuovo Ordine</button>
                        </div>
                    </form>
                    <?php
                    $db->close();
                    break;
                
                case "inserisciOrdine":
                    $dataEmissione = $_REQUEST['inputDataEmisione'];
                    $stato = $_REQUEST['inputStato'];
                    $fornitore = $_REQUEST['inputFornitore'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO ordini(DataEmissione, Stato, Fornitore) VALUES (?,?,?)";

                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("sss", $dataEmissione, $stato, $fornitore);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo Fornitore inserito Correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo fornitore</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaOrdine":
                    $numero = $_REQUEST['numero'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $queryPulizia = "DELETE FROM Contiene WHERE Ordine=?";
                    $richiesta = $db->prepare($queryPulizia);
                    $richiesta->bind_param("i", $numero);
                    if($richiesta->execute()){
                        $richiesta->close();
                        $query = "DELETE FROM ordini WHERE Numero=?";
                        $richiesta = $db->prepare($query);
                        $richiesta->bind_param("i", $numero);

                        if($richiesta->execute())
                            echo('<div class="alert alert-success text-center"><h3>Ordine Cancellato</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fatture</h3></div>');

                    }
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