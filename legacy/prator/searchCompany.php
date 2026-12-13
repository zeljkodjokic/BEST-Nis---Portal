<?php
    include("database.php");
    include("func.php");
    
    $term = $_REQUEST["term"];
    $kompanije = findCompany($term);
    $jsonKompanije = json_encode($kompanije);
    
    echo $jsonKompanije;
?>