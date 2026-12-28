<?php



function getApprenants($connexion, $tableName) {
     $jointure = "";    
    if (isset($tableName['join'])) {
        $jointure = "inner JOIN " .
         $tableName["join"] .
          " ON ". $tableName["table"] .
           ".id_". $tableName["join"] .
           " = " . $tableName["join"] . ".id"; 
    }
    $sql = "SELECT * FROM " . $tableName["table"] . " ". $jointure;
    $smt = $connexion->prepare($sql);
    $smt->execute();

    return $smt->fetchAll();

}

$data = getApprenants($connexion, $tableName);

