<?php require_once("../include/libreria.php"); ?>
<!doctype html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino - Clienti</title>
        <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://jsdelivr.net">
    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta = $_REQUEST['scelta'] ?? "visualizzaClienti";

            echo('<div class="container">');
            switch($scelta){
                case "visualizzaClienti":
                    echo('<div class="d-flex justify-content-between align-items-center mb-3">
                            <h2>Lista Clienti</h2>
                            <a href="clienti.php?scelta=formNuoviClienti" class="btn btn-success">+ Nuovo Cliente</a>
                          </div>');
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "SELECT * FROM clienti";
                    $risultato = $db->query($query);

                    if($risultato && $risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped align-middle">
                            <thead><tr>
                            <th scope="col">Codice</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Codice Fiscale</th>
                            <th scope="col">Partita Iva</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Mail</th>
                            <th scope="col">Sconto Percentuale</th>
                            <th scope="col" class="text-center">Azioni</th>
                            </tr></thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <th scope="row">'.$record['Codice'].'</th>
                            <td>'.$record['Tipo'].'</td>
                            <td>'.$record['CodiceFiscale'].'</td>
                            <td>'.$record['PartitaIva'].'</td>
                            <td>'.$record['Indirizzo'].'</td>
                            <td>'.$record['Telefono'].'</td>
                            <td>'.$record['Mail'].'</td>
                            <td>'.$record['ScontoPercentuale'].'%</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-sm" href="clienti.php?scelta=cancellaCliente&Codice='.$record['Codice'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                        echo('</tbody></table>');
                    } else {
                        echo('<div class="alert alert-info">Nessun cliente inserito</div>');
                    }
                    $db->close();
                    break;

                case "formNuoviClienti":
                    include("../include/clienti.html");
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
                    $query = "INSERT INTO clienti(Tipo, CodiceFiscale, PartitaIva, Indirizzo, Telefono, Mail, ScontoPercentuale) VALUES (?,?,?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ssssssi", $tipo, $codiceFiscale, $partitaIva, $indirizzo, $telefono, $mail, $sconto);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo cliente inserito correttamente</h3><a href="clienti.php?scelta=visualizzaClienti" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo cliente</h3></div>');
                    $db->close();
                    break;

                case "cancellaCliente":
                    $codice = $_REQUEST['Codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM clienti WHERE Codice=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("i", $codice);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Cliente cancellato</h3><a href="clienti.php?scelta=visualizzaClienti" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione cliente</h3></div>');
                    $db->close();
                    break;
            }
            echo('</div>');
        ?>
        <script src="https://jsdelivr.net" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
