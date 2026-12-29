<?php 

include_once "./../../config/database.php";

function store($connextion) {
    $nom = $_POST['nom'];
    $formation = (int) $_POST['formation'];

    $sql = "INSERT INTO cours (nom, id_formation) VALUES (:nom, :id_formation)";

    $stmt = $connextion->prepare($sql);
    $stmt->execute(['nom' => $nom, "id_formation" => $formation]);

    header ("location: ./../../pages/cours.php");
}

store($connexion);