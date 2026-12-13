<?php
include("func.php");
include("MySmarty.php");

/* za autofilter u back-endu */
$searchdata = array();

if (isset($_POST['ime'])) {
        $searchdata['imeKompanije'] = $_POST['ime'];
}
if (isset($_POST['delatnost'])) {
    $searchdata['delatnost'] = $_POST['delatnost'];
}
if (isset($_POST['grad'])) {
    $searchdata['grad'] = $_POST['grad'];
}

$danas = date('Y-m-d');
$smarty = new MySmarty();
$dogadjaji = aktuelniDogadjajiZaClana($danas, $_SESSION['korisnik']['id']);
$projekti = aktuelniProjektiZaClana($danas, $_SESSION['korisnik']['id']);
$gradovi = sviGradovi();
$delatnosti = sveDelatnosti();
$smarty->assign("stranica", "frovanje");
$smarty->assign("gradovi", $gradovi);
$smarty->assign("delatnosti", $delatnosti);
$smarty->assign("jeOdgovoranZaDogadja", true);

/* za autofilter u backend-u */
if (!empty($searchdata)) {
    $kompanije = sveKompanije($searchdata);
} else {
    $kompanije = sveKompanije();
}

$smarty->assign("kompanije", $kompanije);
$smarty->assign("dogadjaji", $dogadjaji);
$smarty->assign("projekti", $projekti);

/* echo html podatke */
echo $smarty->fetch("companyCheckList.tpl");

?>