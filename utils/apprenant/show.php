<?php 


include_once './../../config/database.php';

function show($connextion, $id) {
    $sql = "SELECT * FROM apprenants WHERE id=:id";

    $stmt = $connextion->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}