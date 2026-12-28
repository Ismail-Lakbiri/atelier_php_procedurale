<?php 
require './config/database.php';
include './utils/apprenant/apprenants.php';

?>


    <form method="post" action="./utils/apprenant/create.php" enctype="multipart/form-data">
        <input type="text" name="nom" placeholder="Nom : ">
        <input type="text" name="prenom" placeholder="Prenom : ">
        <input type="file" name="photo">
        <input type="submit" value="Ajouter apprenant">
    </form>

    <form method="post" action="./utils/formation/create.php">
        <input type="text" name="titre" placeholder="Titre">
        <input type="text" name="description" placeholder="Description : ">
        <input type="submit" value="Ajouter Formation">
    </form>



    


