<?php 

include './../../config/database.php';
include './show.php';

function edit($connexion) {
    $id = $_GET['id'];

    $apprenant = show($connexion, $id);

    include './../../pages/apprenant/edit.php';
}

edit($connexion);