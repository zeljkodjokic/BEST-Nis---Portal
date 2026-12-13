<?php
include("func.php");
include("MySmarty.php");
session_start();
if (empty($_SESSION["admin"]) && !isset($_COOKIE["admin"])) {
    $_SESSION["nlogin"] = 1;
    header("Location: index.php");
} else if (isset($_COOKIE["admin"]) && !$_COOKIE["admin"] == "admin") {
    $_SESSION["nlogin"] = 1;
    header("Location: index.php");
} else {
    if (empty($_SESSION["admin"])) {
        setupAdmin($_COOKIE["admin"]);
    }
    $smarty = new MySmarty();
    $nizDana = array();
    $nizMeseci = array();
    $nizGodina = array();
    $danas = date('Y-m-d');
    $godinaK = substr($danas, 0, 4);
    $mesecK = substr($danas, 5, 2);
    $danK = substr($danas, 8, 2);
    for ($i = 1; $i < 32; $i++) {
        $nizDana[$i] = $i;
    }
    for ($i = 1; $i < 13; $i++) {
        $nizMeseci[$i] = $i;
    }
    for ($i = $godinaK; $i > 2000; $i--) {
        $nizGodina[$i] = $i;
    }
}
$smarty->assign(array('dani' => $nizDana, 'meseci' => $nizMeseci, 'godine' => $nizGodina));
$idC = $_GET["prom1"]; //cuvam id clana
$clanovi = Array();
$korisnik = array(); // svi podaci o korisniku za kog dodajemo mp odnos
$korisnik = nadjiKorisnikaPoID($idC);
$punopravni = 0;
$bebe = Array();
$izabraneBebe = -1;
if (isset ($_POST["submit1"])) {
    deletebebe($idC);
    $idBebe = $_POST["id"];
    $dan = $_POST["dan"];
    $mesec = $_POST["mesec"];
    $godina = $_POST["godina"];
    $napomena = $_POST["napomena"];
    $j = 0;
    $uspesno = 0;
    foreach ($napomena as $n) {
        deleteroditelj($idBebe[$j]);
        $datum = $godina[$j] . "-" . $mesec[$j] . "-" . $dan[$j];
        $uspesno += dodajMasPad($idC, $idBebe[$j], $datum, $napomena[$j]);
        $j++;
    }
    $smarty->assign(array("uspesno" => 1));
}
if ($korisnik["status"] == "punopravni") {
    $punopravni = 1;
    $bebe = nadjiBebe($idC);
} else if ($korisnik["status"] == "beba") {
    $punopravni = 2;
    $odnosB = nadjiodnosPoIDBebe($idC);
    $beba = nadjiKorisnikaPoID($idC);
    $roditelj = 0;
    if (count($odnosB) > 0) {
        $roditelj = nadjiKorisnikaPoID($odnosB["idRod"]);
    }
    $clanoviB = sviMasteri();
    $smarty->assign(array("odnosB" => $odnosB,
        "roditelj" => $roditelj,
        "beba" => $beba,
        "clanoviB" => $clanoviB
    ));
    $smarty->display("padawanmaster.tpl");
} else {
    $punopravni = 1;
    $bebe = nadjiBebe($idC);
}
if (isset($_POST["submit"])) {
    $test = $_POST["clanovi"];
    $Nbebe = Array();
    $odnosi = Array();
    $i = 0;
    foreach ($test as $t) {
        $Nbebe[$i] = nadjiKorisnikaPoID($t);
        $i++;
    }
    $odnosi = podaciOMasPadOdnosu($idC, $t);
    if (count($test) == 0) {
        $izabraneBebe = 0;
    } else {
        $izabraneBebe = 1;
    }
    $smarty->assign(array("Nbebe" => $Nbebe,
        "odnosi" => $odnosi,
        "id" => $korisnik["id"],
    ));
} else {
    $clanovi = sviKorisnici(false);
}
$smarty->assign(array("ime" => $korisnik["ime"],
    "clanovi" => $clanovi,
    "prezime" => $korisnik["prezime"],
    "idC" => $korisnik["id"],
    "punopravni" => $punopravni,
    "bebe" => $bebe,
    "izabraneBebe" => $izabraneBebe
));
if ($punopravni != 2)
    $smarty->display("masterPadawan.tpl");
?>