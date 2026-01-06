<?php
function connecterBD()
{
    
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$nombd = "digital_library";


$connexion = new mysqli($serveur, $utilisateur, $motdepasse, $nombd);
if ($connexion->connect_error) 
die("Erreur de connexion : " . $connexion->connect_error);
}
?>