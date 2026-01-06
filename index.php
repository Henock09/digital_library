<?php
require './config/database.php';
require './partials/hearder.php';

$connexion = connecterBD();

$sql_livre = "SELECT * FROM livres";

$query = mysqli_query($connexion, $sql_livre);

$livres = mysqli_fetch_assoc($query);

var_dump($livres);

?>
<div class="mt-4 row">
    <form action="" method="get">
        <div>
            <input type="search" name="search" id="searh" class="form-control">
        </div>
        <button class="btn btn-primary col-3">
            rechercher
        </button>
    </form>
</div>
<?php
require("./partials/footer.php"); ?>
 