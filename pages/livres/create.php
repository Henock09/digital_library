<?php
require './../config/database.php';
require './../partials/hearder.php';

$titre = $_POST['titre'] ?? '';
$auteur = $_POST['auteur'] ?? '';
$description = $_POST['description'] ?? '';
$maison_edition = $_POST['maison_edition'] ?? '';
$nombre_exemplaire = $_POST['nombre_exemplaire'] ?? '';

if (isset($_POST['submit'])){
    $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)";
};

?>
<form action="">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" name="titre" id="titre" placeholder="titre du livre">
    </div>
    <div class="mb-3">
        <label for="auteur" class="form-label">Auteur</label>
        <input type="text" class="form-control" name="auteur" id="titre" placeholder="auteur du livre">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" class="form-control" name="description" id="titre" placeholder="description du livre">
    </div>
    <div class="mb-3 col">
        <label for="maison_edition" class="form-label">Maison d'édition</label>
        <input type="text" class="form-control" name="maisoin_edition" id="titre" placeholder="maison d'édition du livre">
    </div>
    <div class="mb-3 col">
        <label for="nombre_exemplaire" class="form-label">Nombre d'exemplaire</label>
        <input type="text" class="form-control" name="nombre_exemplaire" id="titre" placeholder="nombre d'exemplaire du livre">
    </div>
    <div>
        <button class="btn btn-">Enregistrer</button>
    </div>
</form>






<?php
require("./../partials/footer.php"); ?>