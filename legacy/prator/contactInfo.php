<?php
include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();

	if	(isset($_SESSION["korisnik"]))
	{
		$state = 0;
	
		if($_REQUEST["action"] == "change")
		{
			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);
			$osoba = kontaktosoba($_GET["contactId"]);
		}
		else if($_REQUEST["action"] == "edit")
		{
			$osoba = kontaktosoba($_GET["contactId"]);
			$state = 1;
		}
		else if ($_REQUEST["action"] == "save")
		{
			izmeniKontaktOsobu($_GET["contactId"], $_GET["imeC"], $_GET["telC"], $_GET["mailC"], $_GET["funC"], $_GET["napC"]);
			$osoba = kontaktosoba($_GET["contactId"]);
			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);
		}
		else if ($_REQUEST["action"] == "delete")
		{
			obrisiKontaktOsobu($_GET["contactId"]);
			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);
			$osoba = kontaktosoba($osobe[0]["id"]);
		}
		else if ($_REQUEST["action"] == "new")
		{
			$state = 2;
			$osoba = kontaktosoba($_GET["contactId"]);
		}
		else if ($_REQUEST["action"] == "add")
		{
			$id = dodajKontaktOsobu($_SESSION["frator"]["kompanija"], $_GET["imeC"], $_GET["telC"], $_GET["mailC"], $_GET["funC"], $_GET["napC"]);
			$osoba = kontaktosoba($id);
			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);
		}
		else
		{
			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);
			$osoba = kontaktosoba($_GET["contactId"]);
	
		}
	
		if(isset($osobe))
		{
			$smarty->assign("kontaktosobe", $osobe);
		}
		$smarty->assign("trazenaosoba", $osoba);
		$smarty->assign("state", $state);
		echo $smarty->fetch("contactInfo.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}
?>