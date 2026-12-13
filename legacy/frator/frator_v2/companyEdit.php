<?php
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{
		//obavezno proveri da l' je setovan
		if(isset($_GET["edit"])) {
			$edit = $_GET["edit"];
		} else {
			$edit = false;
		}

		if(isset($_GET['delete'])) {
			if($_GET['delete'] == true) {
				$obrisana = deleteKompanija($_SESSION["frator"]["kompanija"], $_REQUEST["imeK"], $_REQUEST["telefonK"],
					$_REQUEST["faxK"], $_REQUEST["mailK"], $_REQUEST["adresaK"], $_REQUEST["webK"],  $_REQUEST["gradK"],  $_REQUEST["delatnostK"],  $_REQUEST["opisK"]);
			}
			if(isset($obrisana) && $obrisana == true) {
				//old style C yeah - duka
				goto obrisana;
			} else {
				echo <<<HTML
<h3><center>Doslo je do greske prilikom brisanja kompanije</center></h3>
HTML;
			}
		}

		if (($edit !== false) && isset($_GET["imeK"]))
		{
			updateKompanija($_SESSION["frator"]["kompanija"], $_REQUEST["imeK"], $_REQUEST["telefonK"],
							    $_REQUEST["faxK"], $_REQUEST["mailK"], $_REQUEST["adresaK"], $_REQUEST["webK"],
								$_REQUEST["gradK"],  $_REQUEST["delatnostK"],  $_REQUEST["opisK"], $_REQUEST["aktivnaK"]);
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
		//old style C yeah - duka
		obrisana:
		echo<<<HTML
<head>
    <title>Redirect</title>
    <META http-equiv="refresh" content="3;URL=http://www.jobfairnis.rs/portal_dev/frator/index.php">
</head>
<h3>Uspesno obrisana kompanija.Preusmeravanje na FRator glavnu stranicu za 3 sekunde</h3>
HTML;
	}

?>