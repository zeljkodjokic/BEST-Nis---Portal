<?php 
	include("func.php");
	include("MySmarty.php");
	$smarty = new MySmarty();
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{
		$idEvent = $_REQUEST['ide'];
		
		$tipEventa = substr($idEvent,0,1);
		if ($idEvent == "sva")
		{
			$flag = -1;
		}
		else if ($tipEventa=="d")
			$flag=0;
		else
			$flag=1;
		
		$ide = substr($idEvent,1);
		
		$komentari = odaberiKomentare($ide, $flag, 0, $_REQUEST['max']);
		$pageCountI = odaberiKomentareCount($ide, $flag, $_REQUEST['max']);
	
		
		$smarty->assign("komentari", $komentari);
		$smarty->assign("selectedPage", 1);
		$smarty->assign("brStr", $pageCountI);
		$smarty->assign("newsMax", $_REQUEST['max']);
		
		echo $smarty->fetch("newsDiv.tpl");
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}
?>