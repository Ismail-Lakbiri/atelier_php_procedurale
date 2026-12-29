<?php 
function getApprenants($connexion) {
    $sql = "SELECT * FROM apprenants";

    $smt = $connexion->prepare($sql);
    $smt->execute();

    return $smt->fetchAll();

}

$apprenants = getApprenants($connexion);

