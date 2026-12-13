<?php
    include("func.php");
    
    $app= $_POST["app"];
    $type= $_POST["type"];
	$feedback= $_POST["feedback"];
    
    giveFeedback($app, $type, $feedback);
?>