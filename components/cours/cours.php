<?php 

    include "./../config/database.php";

$keys = ["nom", "titre"];
$tableName = ["table" => "cours", "join" => "formation"];
    include "./../utils/generics/get.php";
   
?>

<?php 

include "./../components/generic/table.php";