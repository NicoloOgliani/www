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
                case "visualizzaCategorie":
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                    $query = "SELECT * FROM Categorie";
                    $risultato = $db->query($query);

                    if($risultato->num_rows > 0){
                        echo('
                            <table class="table table-striped">
                            <thead><tr>
                            <th scope="col">Tipo</th>
                            <th scope="col">Descrizione</th>
                            </thead><tbody>
                        ');
                        while($record = $risultato->fetch_assoc()){
                            echo('
                            <tr>
                            <td scope="row">'.$record['Tipo'].'</td>
                            <td scope="row">'.$record['Descrizione'].'</td>
                            </tr>');
                        }
                    }
                    else{
                        echo('Nessuna Categoria inserita');
                    }
                    $db->close();
                    break;
                case "formNuovaCategoria":
                    ?>
                    <form>
                        <div class="row">
                            <div class="col-6">
                                <h4>Tipo</h4>
                                <input type="text" class="form-control" id="inputTipo" name="inputTipo" required aria-describedby="inputGroup-sizing-default">
                            </div>
                            <div class="col-6">
                                <h4>Descrizione</h4>
                                <input type="text" class="form-control" id="inputDescrizione" name="inputDescrizione" aria-describedby="inputGroup-sizing-default">
                            </div>
                            <input type="hidden" name="scelta" value="inserisciCategoria">                                
                            <button type="submit" class="btn btn-primary">Aggiungi nuovo Cliente</button>
                        </div>
                    </form>
                    <?php
                    break;
                case "inserisciCategoria":
                    $tipo = $_REQUEST['inputTipo'];
                    $descrizione = $_REQUEST['inputDescrizione'];

                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $query = "INSERT INTO categorie(Tipo, Descrizione) VALUES (?, ?)";
                    $richiesta = $db->prepare($query);
                    $richiesta->bind_param("ss", $tipo, $descrizione);
                    if($richiesta->execute())
                        echo('<div class="alert alert-success text-center"><h3>Nuova Categoria inserita correttamente</h3><h5>Verifica in Lista Date Spettacoli</div>');
                    else
                        echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuova Categoria</h3></div>');
                    $db->close();
                    break;
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>