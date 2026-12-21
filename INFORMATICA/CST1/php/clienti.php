<!doctype html>
<?php
    require("../include/libreria.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta;

            if($_REQUEST['scelta'])
                $scelta = $_REQUEST['scelta'];
            else
                $scelta = null;

            switch($scelta){
                case "visualizzaClienti":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM clienti";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Codice</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Codice Fiscale</th>
                            <th scope="col">Partita Iva</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Mail</th>
                            <th scope="col">Sconto Percentuale</th>
                            <th scope="col">Azioni</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Codice'].'</td>
                            <td scope="row">'.$record['Tipo'].'</td>
                            <td scope="row">'.$record['CodiceFiscale'].'</td>
                            <td scope="row">'.$record['PartitaIva'].'</td>
                            <td scope="row">'.$record['Indirizzo'].'</td>
                            <td scope="row">'.$record['Telefono'].'</td>
                            <td scope="row">'.$record['Mail'].'</td>
                            <td scope="row">'.$record['ScontoPercentuale'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="clienti.php?scelta=cancellaCliente&Codice='.$record['Codice'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun cliente inserito');
                    }
                    $db->close();
                    break;

                case "formNuoviClienti":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-3">
                <!--qui ci va l'input tezt-->
                                <br /><br />
                                <h4>Indirizzo</h4>
                                <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" maxlength="30" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Codice Fiscale</h4>
                                <input type="text" class="form-control" id="inputCodiceFiscale" name="inputCodiceFiscale" minlength="16" maxlength="16" aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Partita IVA</h4>
                                <input type="text" class="form-control" id="inputPartitaIva" name="inputPartitaIva" maxlength="20" aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Telefono</h4>
                                <input type="tel" class="form-control" id="inputTelefono" name="inputTelefono" maxlength="15" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Mail</h4>
                                <input type="email" class="form-control" id="inputMail" name="inputMail" maxlength="100" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-3">
                                <h4>Sconto Percentuale</h4>
                                <input type="number" class="form-control" id="inputScontoPercentuale" name="inputScontoPercentuale" min="0" max="100" value="0" aria-describedby="inputGroup-sizing-default">
                            </div>
                            <input type="hidden" name="scelta" value="inserisciNuoviClienti">                                
                            <button type="submit" class="btn btn-primary">Aggiungi nuovo Cliente</button>
                        </div>
                    </form>

                    <?php
                    break;

                case "inserisciNuoviClienti":
                    $tipo = $_REQUEST['inputTipo'];
                    $codiceFiscale = $_REQUEST['inputCodiceFiscale'];
                    $partitaIva = $_REQUEST['inputPartitaIva'];
                    $indirizzo = $_REQUEST['inputIndirizzo'];
                    $telefono = $_REQUEST['inputTelefono'];
                    $mail = $_REQUEST['inputMail'];
                    $sconto = $_REQUEST['inputScontoPercentuale'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "INSERT INTO clienti(tipo, codiceFiscale, partitaIva, indirizzo, telefono, mail, scontoPercentuale) VALUES (?,?,?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ssssssi", $tipo, $codiceFiscale, $partitaIva, $indirizzo, $telefono, $mail, $sconto);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova data inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova data</h3></div>');
                    $db->close();
                    break;

                case "cancellaCliente":
                    $codice = $_REQUEST['Codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "DELETE FROM clienti WHERE Codice=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $codice);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Data spettacolo cancellata</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione data</h3></div>');
                    $db->close();
                    break;
                
                    default:
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE nella scelta</h3></div>');
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>    </body>
</html>