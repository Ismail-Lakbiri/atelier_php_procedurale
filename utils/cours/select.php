<?php 
function getCours($connexion) {
   
    $sql = "SELECT cours.nom, formation.titre as formation 
            FROM cours, formation where cours.id_formation = formation.id";

    $smt = $connexion->prepare($sql);
    $smt->execute();

    return $smt->fetchAll();

}

$cours = getCours($connexion);

