<?php
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{
		$newsMax = 10;
		$danas= date('Y-m-d');
		//$danas= "2010-05-01";
		$dogadjaji=aktuelniDogadjaji($danas);
		$projekti=aktuelniProjekti($danas);
		$smarty->assign("dogadjaji",$dogadjaji);
		$smarty->assign("projekti",$projekti);
	
		$komentari = odaberiKomentare(0, -1, 0, $newsMax);
		$pageCountI = odaberiKomentareCount(0, -1, $newsMax);
		$smarty->assign("newsMax", $newsMax);
		$smarty->assign("komentari", $komentari);
		$smarty->assign("brStr", $pageCountI);
		$smarty->assign("selectedPage", 1);
		$smarty->assign("stranica", "vesti");
		
		$kompanije = sveKompanije();
		$strKompanije = json_encode($kompanije);
		$smarty->assign("kompanije", addslashes($strKompanije));
		
		$smarty->display("newsContent.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}	
?>