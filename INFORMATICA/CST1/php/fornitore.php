<?php require_once("../include/libreria.php"); ?>
<!doctype html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino - Fornitori</title>
        <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://jsdelivr.net">
    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta = $_REQUEST['scelta'] ?? "visualizzaFornitori";

            echo('<div class="container">');
            switch($scelta){
                case "visualizzaFornitori":
                    echo('<div class="d-flex justify-content-between align-items-center mb-3">
                            <h2>Lista Fornitori</h2>
                            <a href="fornitore.php?scelta=formNuovoFornitore" class="btn btn-success">+ Nuovo Fornitore</a>
                          </div>');
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "SELECT * FROM fornitori";
                    $risultato = $db->query($query);

                    if($risultato && $risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped align-middle">
                            <thead><tr>
                            <th scope="col">Partita IVA</th>
                            <th scope="col">Ragione Sociale</th>
                            <th scope="col">Indirizzo</th>
                            <th scope="col">Telefono</th>
                            <th scope="col">Mail</th>
                            <th scope="col" class="text-center">Azioni</th>
                            </tr></thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <th scope="row">'.$record['PartitaIva'].'</th>
                            <td>'.$record['RagioneSociale'].'</td>
                            <td>'.$record['Indirizzo'].'</td>
                            <td>'.$record['Telefono'].'</td>
                            <td>'.$record['Mail'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-sm" href="fornitore.php?scelta=eliminaFornitore&PartitaIva='.$record['PartitaIva'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                        echo('</tbody></table>');
                    } else {
                        echo('<div class="alert alert-info">Nessun fornitore inserito</div>');
                    }
                    $db->close();
                    break;

                case "formNuovoFornitore":
                    include("../include/fornitori.html");
                    break;

                case "inserisciFornitore":
                    $partitaIva = $_REQUEST['inputPartitaIva'];
                    $ragioneSociale = $_REQUEST['inputRagioneSociale'];
                    $indirizzo = $_REQUEST['inputIndirizzo'];
                    $telefono = $_REQUEST['inputTelefono'];
                    $mail = $_REQUEST['inputMail'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO fornitori(PartitaIva, RagioneSociale, Indirizzo, Telefono, Mail) VALUES (?,?,?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("sssss", $partitaIva, $ragioneSociale, $indirizzo, $telefono, $mail);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo fornitore inserito correttamente</h3><a href="fornitore.php?scelta=visualizzaFornitori" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo fornitore</h3></div>');
                    $db->close();
                    break;

                case "eliminaFornitore":
                    $partitaIva = $_REQUEST['PartitaIva'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM fornitori WHERE PartitaIva=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("s", $partitaIva);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Fornitore cancellato</h3><a href="fornitore.php?scelta=visualizzaFornitori" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fornitore</h3></div>');
                    $db->close();
                    break;
            }
            echo('</div>');
        ?>
        <script src="https://jsdelivr.net" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
