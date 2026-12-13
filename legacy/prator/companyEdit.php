<?php
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{
		$edit = $_GET["edit"];
		
		if ($edit == "false" && isset($_GET["imeK"]))
		{
			  updateKompanija($_SESSION["frator"]["kompanija"], $_REQUEST["imeK"], $_REQUEST["telefonK"],
							  $_REQUEST["faxK"], $_REQUEST["mailK"], $_REQUEST["adresaK"], $_REQUEST["webK"],  $_REQUEST["gradK"],  $_REQUEST["delatnostK"],  $_REQUEST["opisK"]);
		}
	
		
		$kompanija = getKompanija($_SESSION["frator"]["kompanija"]);
		$gradovi = sviGradovi();
		$delatnosti = sveDelatnosti();
		
		$smarty->assign("kompanija", $kompanija);
		$smarty->assign("gradovi", $gradovi);
		$smarty->assign("edit", $edit);
		$smarty->assign("delatnosti", $delatnosti);
	
		echo $smarty->fetch("companyInfo.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}

?>