<?php
	include("func.php");
	include("MySmarty.php");
	
	session_start();
	
	if	(isset($_SESSION["korisnik"]))
	{	
		if ( isset($_REQUEST["idEvent"]) ) 
		{
			$idEvent=$_REQUEST["idEvent"];
			$kompanijeSelektovane= explode("B", $_REQUEST["kompanije"]);
			
			
			$tipEventa=substr($idEvent,0,1);
			if ($tipEventa=="d")
				$flag=0;
			else
				$flag=1;
			
			$ide = substr($idEvent,1);
	
			obrisiZaduzenja($_REQUEST["idClan"], $ide, $flag);
			
			foreach ($kompanijeSelektovane as $k)
			{
				if($k != "")
				{
					dodajZaduzenje($k, $ide, $flag,  $_REQUEST["idClan"]);
				}
			}
			
			echo "Uspešno povezivanje!";
		}
		else if (isset($_REQUEST["ide"]))
		{
			$smarty = new MySmarty();
			
			$idEvent=$_REQUEST["ide"];
			$tipEventa=substr($idEvent,0,1);
			if ($tipEventa=="d")
				$dp=0;
			else
				$dp=1;
			$ide = substr($idEvent,1);
			$kompanijeSel=sveKompanijeWithEventSelect($ide, $dp, $_REQUEST["idc"]);
			$smarty->assign("kompanije",$kompanijeSel);
			echo $smarty->fetch("companyCheckList.tpl");
		}
		else
		{
			$danas= date('Y-m-d');
			//$danas= "2010-07-01";
			$smarty = new MySmarty();
			$dogadjaji=aktuelniDogadjajiZaClana($danas, $_SESSION['korisnik']['id']);
			$projekti=aktuelniProjektiZaClana($danas, $_SESSION['korisnik']['id']);
			$gradovi=sviGradovi();
			$delatnosti = sveDelatnosti();
			$smarty->assign("stranica", "uloge");
			$smarty->assign("gradovi", $gradovi);
			$smarty->assign("delatnosti", $delatnosti);
			
			if(count($dogadjaji) == 0 && count($projekti) == 0)
			{
				$smarty->assign("jeOdgovoranZaDogadja", "false");
			}
			else
			{
				$smarty->assign("jeOdgovoranZaDogadja", "true");
				$clanovi=sviKorisnici(-18); //WTF!!!!
				$kompanije=sveKompanije();
				$smarty->assign("kompanije",$kompanije);
				$smarty->assign("dogadjaji",$dogadjaji);
				$smarty->assign("projekti",$projekti);
				$smarty->assign("clanovi",$clanovi);
			}
			
			$smarty->display("clanEvent.tpl");
            /*$output = $smarty->fetch("clanEvent.tpl");
            var_dump($output);*/
		}
	}
	
?>