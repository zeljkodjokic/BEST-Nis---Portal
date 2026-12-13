<?php
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{	
		$newsMax = $_REQUEST["max"];
		$from = (($_REQUEST["page"] - 1) * $newsMax);
		
		$komentari = odaberiKomentare(0, -1, $from, $newsMax);
		$smarty->assign("komentari", $komentari);
		
		$pageCountI = odaberiKomentareCount(0, -1, $newsMax);
		$smarty->assign("selectedPage", $_REQUEST["page"]);
		$smarty->assign("brStr", $pageCountI);
		$smarty->assign("newsMax", $newsMax);
		
		echo $smarty->fetch("newsDiv.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}
?>