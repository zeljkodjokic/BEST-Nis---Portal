<?php

	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();

	if	(isset($_SESSION["korisnik"]))
	{
		$maxComment = $_REQUEST['maxComment'];
		$fromComment = $_REQUEST['fromComment'];
		
		$fratorAdmin = checkFRatorAdmin($_SESSION['korisnik']['id']);
		
		$idEvent=$_REQUEST["ide"];
		
		$datumUser = "";
		
		if (!empty($_REQUEST['datum_user'])) {
			$datumUser = $_REQUEST['datum_user'];
		}
	
		if($_REQUEST["action"] == "new")
		{
			if (!empty($datumUser)) {
				noviKomentar($_SESSION["korisnik"]["id"], $_REQUEST["ide"], $_SESSION["frator"]["kompanija"], $_REQUEST["kom"], $_REQUEST["tip"], $datumUser);
			} else {
				noviKomentar($_SESSION["korisnik"]["id"], $_REQUEST["ide"], $_SESSION["frator"]["kompanija"], $_REQUEST["kom"], $_REQUEST["tip"]);
			}
			
		}
		else if($_REQUEST["action"] == "delete")
		{
			deleteKomentar( $_REQUEST["idc"]);
		}
		else if($_REQUEST["action"] == "update")
		{
			updateKomentar($_REQUEST["idc"], $_REQUEST["kom"], $_REQUEST["tip"]);
		}
		
		if($_REQUEST["action"] != "more")
		{
			$fromComment = 0;
		}
	
		if (!isset($_REQUEST['action']))
		{
			$idEvent = $_SESSION["frator"]["ide"];
		}
		
		$tipEventa=substr($idEvent,0,1);
		
		if($idEvent == "sva")
		{
			$flag = -1;
		}
		else if ($tipEventa=="d")
			$flag=0;
		else
			$flag=1;
		
		$ide = substr($idEvent,1);
		$komentari = sviKomentariZaKompaniju($ide, $flag, $_SESSION["frator"]["kompanija"], $fromComment, $maxComment);
	
		$podaciOclanu = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);
		
		$smarty->assign("komentari2",$komentari);
		$smarty->assign("podaciOclanu",$podaciOclanu);
		
		$sviProjekti = sviProjekti();
		$sviDogadjaji = sviDogadjaji();
		$smarty->assign("fratorAdmin", $fratorAdmin);
		$smarty->assign("sviProjekti", $sviProjekti);
		$smarty->assign("sviDogadjaji", $sviDogadjaji);
		$smarty->assign("fromComment", $fromComment);
		$smarty->assign("maxComment", $maxComment);
		$smarty->assign("selectedEventId", $idEvent);
		if($_REQUEST["action"] != "more")
		{
			echo $smarty->fetch("komentari.tpl");
		}
		else
		{
			echo $smarty->fetch("komentariKompanija.tpl");
		}
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}	

?>