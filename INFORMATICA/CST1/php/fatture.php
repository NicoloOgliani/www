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
                case "visualizzaFatture":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM fatture";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Numero</th>
                            <th scope="col">Anno</th>
                            <th scope="col">Data Ora</th>
                            <th scope="col">Cliente</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Numero'].'</td>
                            <td scope="row">'.$record['Anno'].'</td>
                            <td scope="row">'.$record['DataOra'].'</td>
                            <td scope="row">'.$record['CodiceCliente'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnEliminaInformazioniFattura" href="fatture.php?scelta=cancellaFattura&numero='.$record['Numero'].'&anno='.$record['Anno'].'">Elimina</a></td>
                            <td class="text-center"><a class="btn btn-outline-warning btn-lg" id="btnVisualizzaInformazioniFattura" href="comprende.php?scelta=visualizzaInformazioniFattura&numero='.$record['Numero'].'&anno='.$record['Anno'].'">Visualizza</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnInserisciInformazioniFattura" href="comprende.php?scelta=formAggiungiInformazioniFattura&numero='.$record['Numero'].'&anno='.$record['Anno'].'">Aggiungi</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun cliente inserito');
                    }
                    $db->close();
                    break;

                case "formNuovaFattura":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-6">
                                <h4>Anno</h4>
                                <input type="number" id="inputAnno" name="inputAnno" min="1901" max="2155" required>
                                <br /><br />
                            </div>
                            <div class="col-6">
                                <h4>Cliente</h4>
                                <select class="form-select" id="inputCodiceCliente" name="inputCodiceCliente" maxlength="20" aria-describedby="inputGroup-sizing-default">
                                    <?php
                                        $query = "SELECT Codice, CodiceFiscale, PartitaIva FROM clienti";

                                        $risultato = $db->query($query);
                                        while($record = $risultato->fetch_assoc()){
                                            if(!is_null($record['CodiceFiscale']))
                                                echo('<option value="'.$record['Codice'].'">'.$record['CodiceFiscale'].'</option>');
                                            else if(!is_null($record['PartitaIva']))
                                                echo('<option value="'.$record['Codice'].'">'.$record['PartitaIva'].'</option>');
                                        }
                                    ?>
                                </select>
                                <br /><br />
                                <h4>Data e ora</h4>
                                <input type="datetime-local" name="inputDataOra" id="inputDataOra" required>
                            </div>
                            <input type="hidden" name="scelta" value="inserisciFattura">                                
                            <button type="submit" class="btn btn-primary">Aggiungi nuova Fattura</button>
                        </div>
                    </form>
                    <?php
                    $db->close();
                    break;
                
                case "inserisciFattura":
                    $anno = $_REQUEST['inputAnno'];
                    $dataOra = $_REQUEST['inputDataOra'];
                    $codice = $_REQUEST['inputCodiceCliente'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO fatture(Numero, Anno, DataOra, CodiceCliente) VALUES (?,?,?,?)";

                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("iisi", $numero, $anno, $dataOra, $codice);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaFattura":
                    $numero = $_REQUEST['numero'];
                    $anno = $_REQUEST['anno'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $queryPulizia = "DELETE FROM Comprende WHERE Fattura=? AND AnnoFattura=?";
                    $richiesta = $db->prepare($queryPulizia);
                    if($richiesta->execute()){
                        $richiesta->close();
                        $query = "DELETE FROM fatture WHERE Numero=? AND Anno=?";
                        $richiesta = $db->prepare($query);
                        $richiesta->bind_param("ii", $codice, $anno);

                        if($richiesta->execute())
                            echo('<div class="alert alert-success text-center"><h3>Fattura Cancellata</h3></div>');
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