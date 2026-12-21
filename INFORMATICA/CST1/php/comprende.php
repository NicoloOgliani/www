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
                case "visualizzaInformazioniFattura":
                    $articolo = $_REQUEST['codiceArticolo'];
                    $numero = $_REQUEST['numero'];
                    $anno = $_REQUEST['anno'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM Comprende WHERE Articolo=$articolo AND Fattura=$numero AND anno=$anno";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Articolo</th>
                            <th scope="col">Fattura</th>
                            <th scope="col">Quantita</th>
                            <th scope="col">Prezzo</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Articolo'].'</td>
                            <td scope="row">'.$record['Fattura'].'</td>
                            <td scope="row">'.$record['Quantita'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnEliminaInformazioniFattura" href="comprende.php?scelta=cancellaInformazioniFattura&codiceArticolo='.$record['Articolo'].'&numero='.$record['Numero'].'&anno='.$record['Anno'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" id="btnInserisciInformazioniFattura" href="comprende.php?scelta=formAggiungiInformazioniFattura&codiceOrdine='.$record['Ordine'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun elemento inserito');
                    }
                    $db->close();
                    break;

                case "formAggiungiInformazioniFattura":
                    $numeroFattura = $_REQUEST['numero'];
                    $annoFattura = $_REQUEST['anno'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-6">
                                <h4>Numero Fattura</h4>
                                <select class="form-select" id="inputNumeroFattura" name="inputNumeroFattura" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    echo('<option value="'.$numeroFattura.'">'.$numeroFattura.'</option>');
                                ?>
                                </select>
                                <br /><br />
                                <h4>Anno Fattura</h4>
                                <select class="form-select" id="inputAnnoFattura" name="inputAnnoFattura" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    echo('<option value="'.$annoFattura.'">'.$annoFattura.'</option>');
                                ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <h4>Articolo</h4>
                                <select class="form-select" id="inputCodiceArticolo" name="inputCodiceArticolo" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT codiceInterno, CodiceOE FROM articoli";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['codiceInterno'].'">'.$record['CodiceOE'].'</option>');
                                    }
                                ?>  
                                </select>
                                <br /><br />
                                <h4>Quantita</h4>
                                <input type="number" id="inputQuantita" name="inputQuantita" min="0" max="1000" required>
                            </div>
                            <input type="hidden" name="scelta" value="inserisciInformazioniFattura">                                
                            <button type="submit" class="btn btn-primary">Aggiungi informazioni</button>
                        </div>
                    </form>
                    <?php
                    $db->close();
                    break;
                
                case "inserisciInformazioniFattura":
                    $numeroFattura = $_REQUEST['inputNumeroFattura'];
                    $annoFattura = $_REQUEST['inputAnnoFattura'];
                    $codiceArticolo = $_REQUEST['inputCodiceArticolo'];
                    $quantita = $_REQUEST['inputQuantita'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $queryPrezzo = "SELECT Prezzo FROM Articoli WHERE CodiceInterno=$codiceArticolo";
                    $risultato = $db->query($query);
                    $risultato = $risultato->fetch_assoc($risultato);
                    $prezzoSingoloArticolo = $risultato['Prezzo'];
                    $prezzoTotale = $prezzoSingoloArticolo * $quantita;

                    $query = "INSERT INTO comprende(Articolo, Fattura, AnnoFattura, Quantita, Prezzo) VALUES (?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("iiiid", $codiceArticolo, $numeroFattura, $annoFattura, $quantita, $prezzoTotale);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Informazioni inserite correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuove informazioni</h3></div>');
                    $db->close();
                    break;
                
                case "cancellaInformazioniFattura":
                    $numeroFattura = $_REQUEST['numero'];
                    $annoFattura = $_REQUEST['anno'];
                    $codiceArticolo = $_REQUEST['codiceArticolo'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM comprende WHERE Articolo=$codiceArticolo AND Fattura=$numeroFattura AND AnnoFattura=$annoFattura";
                    $richiesta = $db->prepare($query);

                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Informazioni Fattura Cancellate</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione informazioni</h3></div>');
                    $db->close();
                    break;
                
                default:
                    echo('<div class="alert alert-warning text-center"><h3>ERRORE nella scelta</h3></div>');
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>