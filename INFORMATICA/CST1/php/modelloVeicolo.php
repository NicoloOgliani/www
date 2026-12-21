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
                case "visualizzaModelli":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM ModelliVeicoli";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Codice</th>
                            <th scope="col">Casa Costruttrice</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Anno</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Codice'].'</td>
                            <td scope="row">'.$record['CasaCostruttrice'].'</td>
                            <td scope="row">'.$record['Nome'].'</td>
                            <td scope="row">'.$record['Anno'].'</td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="articoli.php?scelta=eliminaModello&codice='.$record['Codice'].'">Elimina</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="associa.php?scelta=formNuovaAssociazione&codice='.$record['Codice'].'">Inserisci Articolo Compatibile</a></td>
                            <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="associa.php?scelta=visualizzaAssociazioni&codice='.$record['Codice'].'">Visualizza Articoli Compatibili</a></td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessun Modello inserito');
                    }
                    $db->close();
                    break;

                case "formNuovoModello":
                    ?>
                        <form>
                            <div class=row>
                                <div class="col-4">
                                    <h4>Casa Costruttrice</h4>
                                    <input type="text" class="form-control" id="inputCasaCostruttrice" name="inputCasaCostruttrice" required aria-describedby="inputGroup-sizing-default">
                                </div>
                                <div class="col-4">
                                    <h4>Nome</h4>
                                    <input type="text" class="form-control" id="inputNome" name="inputNome" required aria-describedby="inputGroup-sizing-default">
                                </div>
                                <div class="col-4">
                                    <h4>Anno</h4>
                                    <input type="number" class="form-control" id="inputAnno" name="inputAnno" required aria-describedby="inputGroup-sizing-default">
                                </div>
                                <br /><br />
                                <input type="hidden" name="scelta" value="inserisciModello">
                                <button type="submit" class="btn btn-primary">Aggiungi nuovo Modello</button>
                            </div>
                        </form>
                    <?php
                    break;

                case "inserisciModello":
                    $casaCostruttrice = $_REQUEST['inputCasaCostruttrice'];
                    $nome = $_REQUEST['inputNome'];
                    $anno = $_REQUEST['inputAnno'];
                    
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO ModelliVeicoli(CasaCostruttrice, Nome, Anno) VALUES (?,?,?)";
                    $richiesta = $db->prepare($query);
                    $richiesta = $richiesta->bind_param("ssi", $casaCostruttrice, $nome, $anno);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuovo Modelli inserito correttamente</h3></div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo modello</h3></div>');
                    $db->close();
                    break;

                case "eliminaModello":
                    $codice = $_REQUEST['codice'];
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $queryPulizia = "DELETE FROM Associa WHERE ModelloVeicolo=?";
                    $richiesta = $db->prepare($queryPulizia);
                    $richiesta = $richiesta->bind_param("i", $codice);
                    if($richiesta->execute()){
                        $richiesta->close();

                        $query = "DELETE FROM ModelliVeicoli WHERE Codice=?";
                        $richiesta = $db->prepare($query);
                        $richiesta->bind_param("i", $codice);
                        
                        if($richiesta->execute())
                            echo('<div class="alert alert-success text-center"><h3>Modello Cancellato</h3></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione modello</h3></div>');
                        $db->close();
                    }
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in eliminazione modello</h3></div>');
                    break;
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>