<?php 

function uploadPhoto() : string {
    $photo = $_FILES['photo'];

    $path = "./../../public/images/" . $photo["name"];
    move_uploaded_file($photo['tmp_name'], $path);

    return $photo["name"];
}
