<?php

	include("func.php");

	include("MySmarty.php");

		session_start();

	$smarty = new MySmarty();

	

	if	(isset($_SESSION["korisnik"]))

	{

		$strKompanije = "";

		if (isset($_REQUEST["id"]))

		{

			$_SESSION["frator"]["kompanija"] = $_REQUEST["id"];

			

			$_SESSION["frator"]["ide"] = "sva";

			

			$_SESSION["frator"]["dp"] = 0;

		

			

			

			$kompanija = getKompanija($_SESSION["frator"]["kompanija"]);

			

			$osobe = sveKontaktOsobeKompanije($_SESSION["frator"]["kompanija"]);

			

			if (count($osobe) > 0)

				$osoba = kontaktosoba($osobe[0]["id"]);

			

			$maxComment = 5;

			$fromComment = 0;

			$smarty->assign('maxComment', $maxComment);

			$smarty->assign('fromComment', $maxComment);

			$komentari2 = sviKomentariZaKompaniju(0, -1, $_SESSION["frator"]["kompanija"], $fromComment, $maxComment);

			$podaciOclanu = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);

			if (isset($_SESSION["frator"]["event"]))

			{

				$eventID = $_SESSION["frator"]["event"];

				$dp = $_SESSION["frator"]["dp"];

				$smarty->assign("eventID",$eventID);

				$smarty->assign("dp",$dp);

				$smarty->assign("selectedEventId", $_SESSION["frator"]["ide"]);

			}

			

			$smarty->assign("komentari2",$komentari2);

			$smarty->assign("podaciOclanu",$podaciOclanu);

			

			

			

			

			$smarty->assign("kompanija", $kompanija);

			$smarty->assign("kontaktosobe", $osobe);

			if (isset($osoba))

				$smarty->assign("trazenaosoba", $osoba);

			$smarty->assign("state", 0);

			$smarty->assign("edit", "false");

		}

		else //ako ulazimo na stranicu iz menija prikazi kompanije koje su dodeljene clanu

		{

			$dodeljeneKompanije = sveKompanije_SamoMoje($_SESSION["korisnik"]["id"]);

			if (count($dodeljeneKompanije) == 0)

			{

				$dodeljeneKompanije = "Trenutno nemate dodeljenih medija!";

			}

			$smarty->assign("dodeljeneKompanije", $dodeljeneKompanije);

		}

		

		$danas= date('Y-m-d');

		$dogadjaji=aktuelniDogadjaji($danas);

		$projekti=aktuelniProjekti($danas);

		$kompanije = sveKompanije();

		

		$newsMax = 5;

		$smarty->assign("newsMax", $newsMax);

		$komentari = odaberiKomentare(0, -1, 0, $newsMax);

		$pageCountI = odaberiKomentareCount(0, -1, $newsMax);

		$smarty->assign("komentari", $komentari);

		$smarty->assign("brStr", $pageCountI);

		$smarty->assign("selectedPage", 1);

		



		$sviProjekti = sviProjekti();

		$sviDogadjaji = sviDogadjaji();

		$smarty->assign("sviProjekti", $sviProjekti);

		$smarty->assign("sviDogadjaji", $sviDogadjaji);

		$strKompanije = json_encode($kompanije);

		$smarty->assign("kompanije", addslashes($strKompanije));

		$smarty->assign("dogadjaji",$dogadjaji);

		$smarty->assign("projekti",$projekti);

		

		

		$smarty->assign("stranica", "kompanija");

		$smarty->display("kompanija.tpl");

	}

	else

	{

		header( 'Location: ../index.php' );

	}

?>
