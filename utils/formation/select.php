<?php
function getFormations($connexion) {
    $sql = "SELECT * FROM formation";

    $smt = $connexion->prepare($sql);
    $smt->execute();

    return $smt->fetchAll();

}

$formations = getFormations($connexion);