<?php
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{	
		$_SESSION["frator"]["kompanija"] = $_REQUEST["id"];
		$kompanija = getKompanija($_REQUEST["id"]);
		
		
		$osobe = sveKontaktOsobeKompanije($_REQUEST["id"]);
		
		if(!empty($osobe))
		{
				$osoba = kontaktosoba($osobe[0]["id"]);
			$smarty->assign("trazenaosoba", $osoba);
		}
		
	
		$komentari2 = sviKomentari($_REQUEST["id"]);
		
		$smarty->assign("komentari2",$komentari2);
		$smarty->assign("kompanija", $kompanija);
		$smarty->assign("kontaktosobe", $osobe);
		
		$smarty->assign("state", 0);
		$smarty->assign("edit", "false");
		
		if(isset($_SESSION["frator"]["ide"]))
		{
			$idEvent = $_SESSION["frator"]["ide"];
		}
		else
		{
			$idEvent = "sva";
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
		
		$smarty->assign("stranica", "kompanija");
		$smarty->assign("eventID",$ide);
		$smarty->assign("dp",$flag);
		
		$podaciOclanu = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);
		$smarty->assign("podaciOclanu",$podaciOclanu);
		
		echo $smarty->fetch("kompanijaDetails.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}	
?>