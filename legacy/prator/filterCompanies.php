<?php
	include("func.php");
	session_start();
	if	(isset($_SESSION["korisnik"]))
	{
		$idc = $_SESSION["korisnik"]["id"];
		$event = $_REQUEST["event"];
		$mine = $_REQUEST["mine"];
		$kompanije = array();
		
		if($event == "sva")
		{
			
			if ($mine == "true")
			{
					$kompanije = sveKompanije_SamoMoje($idc);
			}
			else
			{
					$kompanije = sveKompanije();
			}
			$_SESSION["frator"]["event"] = "sva";
		}
		else
		{
			$dp = substr($event, 0, 1);
			if($dp == "p")
			{
				$dp = 1;
			}
			else
			{
				$dp = 0;
			}
			$id = substr($event, 1);
			$_SESSION["frator"]["event"] = $id;
			$_SESSION["frator"]["dp"] = $dp;
			
			if ($mine == "false")
			{
					$kompanije = sveKompanijeZaDesavanje($id, $dp);
			}
			else
			{
					$kompanije = sveKompanijeZaDesavanje_SamoMoje($id, $dp, $idc);
			}
		}
			
		$json = json_encode($kompanije);
		
		echo $json;
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}


?>