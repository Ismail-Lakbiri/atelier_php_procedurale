<?php 

include_once './../../config/database.php'; 
include './show.php';
function delete($connexion) {
    $id = $_POST['id'];

    try {
        $apprenant = show($connexion, $id);
    } catch (Exception $e) {
        echo $e->getMessage();
        die();
    }
    if ($apprenant) {
        $sql = "DELETE FROM apprenants WHERE id =:id";
        $stmt = $connexion->prepare($sql);
        try {
            $stmt->execute(['id' => $id]);
            if ($stmt->rowCount()) {
                header("location: ./../../pages/apprenant.php", true, 303);
                die();
            } 
        } catch (Exception $e) {
            header('location: ./../../pages/error/404.php');
        }

    }
            header('location: ./../../pages/error/404.php');

}

delete($connexion);