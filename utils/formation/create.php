<?php 
require_once "./../../config/database.php";


$titre = $_POST['titre'];
$description = $_POST['description'];

function createFormation($connexion, $values) {
    $sql = "INSERT INTO formation (titre, description) VALUES (?,?)";

    $smt = $connexion->prepare($sql);
    $smt->execute($values);

    session_start();

    header("location: ./../../pages/formation.php");


}

createFormation($connexion, [$titre, $description]);

