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
                case "visualizzaAssociazioni":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM Associa";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Articolo</th>
                            <th scope="col">Modello Veicolo</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Articolo'].'</td>
                            <td scope="row">'.$record['ModelloVeicolo'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="associa.php?scelta=eliminaAssociazione&articolo='.$record['Articolo'].'&modello='.$record['ModelloVeicolo'].'">Elimina</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun Associazione inserita');
                    }
                    $db->close();
                    break;
                
                case "formNuovaAssociazione":
                    $codice = $_REQUEST['codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    ?>
                        <form>
                        <div class="row">
                            <div class="col-6">
                                <h4>Modello Veicolo</h4>
                                <?php
                                    echo('<input class="form-control" type="text" id="inputCodiceModello" name="inputCodiceModello" value="'.$codice.'" aria-label="Disabled input example" disabled readonly>');
                                ?>                                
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
                            </div>
                            <input type="hidden" name="scelta" value="inserisciInformazioniAssociazione">                                
                            <button type="submit" class="btn btn-primary">Aggiungi informazioni</button>
                        </div>
                    </form>
                    <?php
                    break;
                
                case "inserisciNuovaAssociazione":
                    $articolo = $_REQUEST['inputArticolo'];
                    $modello = $_REQUEST['inputModelloVeicolo'];
                    
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO Associa(Articolo, ModelloVeicolo) VALUES (?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta = $richiesta->bind_param("ii", $articolo, $modello);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova Associazione inserita correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova associazione</h3></div>');
                    $db->close();
                    break;

                case "eliminaAssociazione":
                    $articolo = $_REQUEST['articolo'];
                    $modello = $_REQUEST['modello'];
                    
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "DELETE FROM Associa WHERE Articolo=? AND ModelloVeicolo=?";
                    $richiesta = $db->prepare($query);
                    $richiesta = $richiesta->bind_param("ii", $articolo, $modello);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Associazione cancellata correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione associazione</h3></div>');
                    $db->close();
                    break;
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>