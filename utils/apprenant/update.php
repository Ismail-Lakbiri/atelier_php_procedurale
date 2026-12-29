<?php 



function update($connexion) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];

    $sql = 'UPDATE FROM apprenants SET 
        nom = :nom, prenom =:prenom, photo=:photo
        WHERE id=:id';
    

}

// !empty($_FILES['photo']['name']);