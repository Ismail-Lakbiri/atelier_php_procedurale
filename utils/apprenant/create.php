<?php 
require_once "./../../config/database.php";
include './../helper/uploads/upload_image.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];





function createApprenant($connexion, $values) {
    $sql = "INSERT INTO apprenants (nom, prenom, photo) VALUES (?,?,?)";

    $smt = $connexion->prepare($sql);
    $smt->execute($values);

    header("location: ./../../pages/apprenant.php");
}

createApprenant($connexion, [$nom, $prenom, uploadPhoto()]);

