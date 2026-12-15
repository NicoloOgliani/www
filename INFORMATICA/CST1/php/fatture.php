<?php require_once("../include/libreria.php"); ?>
<!doctype html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Gestione Magazzino - Fatture</title>
        <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://jsdelivr.net">
    </head>
    <body>
        <?php
            scriviNavBarAdmin();
            $scelta = $_REQUEST['scelta'] ?? "visualizzaFatture";

            echo('<div class="container">');
            switch($scelta){
                case "visualizzaFatture":
                    echo('<div class="d-flex justify-content-between align-items-center mb-3">
                            <h2>Lista Fatture</h2>
                            <a href="fatture.php?scelta=formNuoveFatture" class="btn btn-success">+ Nuova Fattura</a>
                          </div>');
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "SELECT * FROM fatture";
                    $risultato = $db->query($query);

                    if($risultato && $risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped align-middle">
                            <thead><tr>
                            <th scope="col">Numero</th>
                            <th scope="col">Anno</th>
                            <th scope="col">Codice Cliente</th>
                            <th scope="col">Data e Ora</th>
                            <th scope="col" class="text-center">Azioni</th>
                            </tr></thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <th scope="row">'.$record['Numero'].'</th>
                            <td>'.$record['Anno'].'</td>
                            <td>'.$record['CodiceCliente'].'</td>
                            <td>'.$record['DataOra'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-sm" href="fatture.php?scelta=cancellaFattura&Numero='.$record['Numero'].'&Anno='.$record['Anno'].'"><i class="bi bi-trash2-fill"></i></a></td>
                            </tr>');
                        }
                        echo('</tbody></table>');
                    } else {
                        echo('<div class="alert alert-info">Nessuna fattura inserita</div>');
                    }
                    $db->close();
                    break;

                case "formNuoveFatture":
                    ?>
                    <h2 class="mb-3">Emetti Nuova Fattura</h2>
                    <form action="fatture.php" method="POST" class="row g-3">
                      <input type="hidden" name="scelta" value="inserisciNuoveFatture">
                      <div class="col-md-4">
                        <label for="inputAnno" class="form-label">Anno *</label>
                        <input type="number" class="form-control" id="inputAnno" name="inputAnno" min="2000" max="2099" value="2026" required>
                      </div>
                      <div class="col-md-4">
                        <label for="inputCodiceCliente" class="form-label">Codice Cliente *</label>
                        <input type="number" min="1" class="form-control" id="inputCodiceCliente" name="inputCodiceCliente" required>
                      </div>
                      <div class="col-md-4">
                        <label for="inputDataOra" class="form-label">Data e Ora *</label>
                        <input type="datetime-local" class="form-control" id="inputDataOra" name="inputDataOra" required>
                      </div>
                      <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Emetti Fattura</button>
                        <a href="fatture.php?scelta=visualizzaFatture" class="btn btn-secondary">Torna alla lista</a>
                      </div>
                    </form>
                    <?php
                    break;

                case "inserisciNuoveFatture":
                    $anno = $_REQUEST['inputAnno'];
                    $codiceCliente = $_REQUEST['inputCodiceCliente'];
                    $dataOra = $_REQUEST['inputDataOra'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO fatture(Anno, CodiceCliente, DataOra) VALUES (?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("iis", $anno, $codiceCliente, $dataOra);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova fattura emessa correttamente</h3><a href="fatture.php?scelta=visualizzaFatture" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in emissione fattura</h3></div>');
                    $db->close();
                    break;

                case "cancellaFattura":
                    $numero = $_REQUEST['Numero'];
                    $anno = $_REQUEST['Anno'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM fatture WHERE Numero=? AND Anno=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ii", $numero, $anno);
                    
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Fattura cancellata</h3><a href="fatture.php?scelta=visualizzaFatture" class="btn btn-primary mt-2">Torna alla lista</a></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fattura</h3></div>');
                    $db->close();
                    break;
            }
            echo('</div>');
        ?>
        <script src="https://jsdelivr.net" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
