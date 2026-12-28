<?php 
require_once "./../../config/database.php";


$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$photo = $_FILES['photo'];

$path = "./../../public/images/" . $photo["name"];
move_uploaded_file($photo['tmp_name'], $path);

function createApprenant($connexion, $values) {
    $sql = "INSERT INTO apprenants (nom, prenom, photo) VALUES (?,?,?)";

    $smt = $connexion->prepare($sql);
    $smt->execute($values);

    header("location: ./../../pages/apprenant.php");
}

createApprenant($connexion, [$nom, $prenom, $photo["name"]]);

