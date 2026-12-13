<?php
include( "func.php" );
include( "MySmarty.php" );
session_start();

function adminIdstoKorisnici($admini_idS) {
	$i = 0;
	$admini = array();
	foreach ($admini_idS as $adminId) {
		$admini[$i] = nadjiKorisnikaPoID($adminId);
		$i++;
	}
	return $admini;
}

$DEBUG = false; /* lako paljenje/gasenje debug-a */
if (isset( $_SESSION["korisnik"] )) {

	$idKorisnika = $_SESSION["korisnik"]["id"];
	$fratorAdminCheck = checkFRatorAdmin($idKorisnika);

	if ($DEBUG) {
		var_dump($idKorisnika);
		var_dump($fratorAdminCheck);
	}

	$smarty = new MySmarty();
	$smarty->assign("isAdmin", $fratorAdminCheck);

	$admini_idS = getAdmins(); /* uzima direkto string iz baze i pretvara ga u string array */
	$admini = array();

	if ($DEBUG)
		var_dump($admini_idS);

	$admini = adminIdstoKorisnici($admini_idS);

	if ($DEBUG)
		print_r($admini);

	$sviClanovi = sviKorisnici(0);

	if (!$DEBUG) {
		$smarty->assign("admini", $admini);
		$smarty->assign("sviClanovi", $sviClanovi);
	}

	if ($DEBUG)
		print_r($sviClanovi);

	if ($_POST['addToAdmin'] == true) {
		$idC = isset( $_POST['idClana'] ) ? $_POST['idClana'] : "";
		if (!empty( $idC )) {
			if(addToAdminList($idC)) {
				$admini_idS = getAdmins();
				$admini = adminIdstoKorisnici($admini_idS);
				$smarty->assign("admini", $admini);
				echo (string)$smarty->fetch('adminListaFetch.tpl');
			}

			exit;
		}
	} else if ($_POST['deleteFromAdmin'] == true) {
		$idC = isset( $_POST['idClana'] ) ? $_POST['idClana'] : "";
		if (!empty( $idC )) {
			if (deleteFromAdminList($idC)) {
				$admini_idS = getAdmins();
				$admini = adminIdstoKorisnici($admini_idS);
				$smarty->assign("admini", $admini);
				echo (string)$smarty->fetch('adminListaFetch.tpl');
			}

			exit;
		}
	}


	if (!$DEBUG)
		$smarty->display("adminPanel.tpl");


} else {
	print_r("Nisi ulogovan?");
}
?>