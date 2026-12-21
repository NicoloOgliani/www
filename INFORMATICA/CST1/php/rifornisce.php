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
                case "visualizzaRifornimenti":
                    $codice = $_REQUEST['codice'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "SELECT * FROM rifornisce WHERE Articolo=$codice";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Fornitore</th>
                            <th scope="col">Articolo</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Tempo</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Fornitore'].'</td>
                            <td scope="row">'.$record['Articolo'].'</td>
                            <td scope="row">'.$record['Prezzo'].'</td>
                            <td scope="row">'.$record['Tempo'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="rifornisce.php?scelta=eliminaRifornimento&fornitore='.$record['Fornitore'].'&articolo='.$record['Articolo'].'">Elimina</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun Rifornimento inserito');
                    }
                    $db->close();
                    break;
                case "formNuovoRifornimento":
                    $codiceArticolo = $_REQUEST['codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-6">
                                <h4>Articolo</h4>
                                <?php
                                    echo('<input class="form-control" type="text" id="inputCodiceArticolo" value="'.$codiceArticolo.'" aria-label="Disabled input example" disabled readonly>');
                                ?>
                                <br /><br />
                                <h4>Fornitore</h4>
                                <select class="form-select" id="inputFornitore" name="inputTipo" aria-describedby="inputGroup-sizing-default">
                                <?php
                                    $query = "SELECT * FROM Fornitori";
                                    $risultato = $db->query($query);

                                    while($record = $risultato->fetch_assoc()){
                                        echo('<option value="'.$record['PartitaIva'].'">'.$record['PartitaIva'].' '.$record['RagioneSociale'].'</option>');
                                    }
                                ?>
                                </select>
                                <br /><br />
                            </div>
                            <div class="col-6">
                                <h4>Prezzo</h4>
                                <input type="number" class="form-control" id="inputPrezzo" name="inputPrezzo" min="0" step="0.01" required aria-describedby="inputGroup-sizing-default">
                                <br /><br />
                                <h4>Tempo</h4>
                                <input type="datetime-local" name="inputTempo" id="inputTempo" required>                                <br /><br />
                            </div>
                            <input type="hidden" name="scelta" value="inserisciArticoli">
                            <button type="submit" class="btn btn-primary">Aggiungi nuovo Articolo</button>
                        </div>
                    </form>
                    <?php
                    break;
                case "inserisciNuovoRifornimento":
                    $fornitore = $_REQUEST['inputFornitore'];
                    $articolo = $_REQUEST['inputCodiceArticolo'];
                    $prezzo = $_REQUEST['inputPrezzo'];
                    $tempo = $_REQUEST['inputTempo'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO rifornisce(Fornitore, Articolo, Prezzo, Tempo) VALUES (?,?,?,?)";
                    $risultato = $db->prepare($query);
                    $risultato = $risultato->fetch_assoc("siii", $fornitore, $articolo, $prezzo, $tempo);

                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo Rifornimento inserito Correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo rifornimento</h3></div>');
                    $db->close();
                    break;
                case "eliminaRifornimento":
                    $fornitore = $_REQUEST['fornitore'];
                    $articolo = $_REQUEST['articolo'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM rifornisce WHERE Fornitore=? AND Articolo=?";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("si", $fornitore, $articolo);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Rifornimento Cancellato</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione rifornimento</h3></div>');
                    $db->close();
                    break;
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>