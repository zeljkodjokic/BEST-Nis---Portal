<?php



include("func.php");

include("badges.php");

include("MySmarty.php");


session_start();

$smarty = new MySmarty();


if (!isset($_COOKIE["korisnik"]) && empty($_SESSION["korisnik"])) {

    $_SESSION["nlogin"] = 1;

    header("Location: briefClan.php?idC=" . $_GET["idC"]);

} else {

    $id = -85;

    if (empty($_SESSION["korisnik"])) {

        $korisnik = nadjiKorisnikaPoEmail($_COOKIE["korisnik"]);

        $_SESSION["korisnik"]["user"] = $korisnik["eMail"];

        $_SESSION["korisnik"]["pass"] = $korisnik["pass"];

        $_SESSION["korisnik"]["id"] = $korisnik["id"];


    }


    $bebe = Array();

    $roditelj = Array();

    $znacke = array();

    $brBeba = 0;

    $datumC = "";


    $korisnik1 = nadjiKorisnikaPoID($_GET["idC"]);

    $datumU = parseDate($korisnik1["datumUcla"]);

    $datumR = parseDate($korisnik1["datumRodj"]);

    $upis = 0;

    $datumU = parseDate($korisnik1["datumUcla"]);

    $datumR = parseDate($korisnik1["datumRodj"]);



    $bebe = nadjiBebe($_GET["idC"]);


    $brBeba = count($bebe);




    $odnos = nadjiodnosPoIDBebe($_GET["idC"]);

    $roditelj = nadjiKorisnikaPoID($odnos["idRod"]);



    $days = round((strtotime(date("Y-m-d")) - strtotime($datumU[2] . "-" . $datumU[1] . "-" . $datumU[0])) / (60 * 60 * 24));


    $clanarina = array();


    $clanarina = ClanarinaClana(date("Y-m-d"), $_GET["idC"]);

    foreach ($clanarina as $c) {

        $datumC = $c["datumKraj"];

    }

    $smarty->assign(array("ime" => $korisnik1["ime"],

        "prezime" => $korisnik1["prezime"],

        "nadimak" => $korisnik1["nadimak"],

        "slika" => $korisnik1["slika"],

        "datumR" => $datumR[2] . "-" . $datumR[1] . "-" . $datumR[0],

        "datumU" => $datumU[2] . "-" . $datumU[1] . "-" . $datumU[0],

        "mail" => $korisnik1["eMail"],

        "mob" => $korisnik1["brMobil"],

        "fax" => $korisnik1["fakultet"],

        "status" => $korisnik1["status"],

        "tim" => $korisnik1["tim"],

        "napomena" => $korisnik1["napomena"],

        "bebe" => $bebe,

        "roditelj" => $roditelj,

        "days" => $days,

        "clanarina" => $datumC


    ));


    $ulogeP = Array();

    $projekti = Array();


    $ulogeP = ulogeUprojektu($_GET["idC"]);


    $i = 0;

    foreach ($ulogeP as $o) {

        $projekti[$i] = nadjiProjekatZaID($o["idProjek"]);

        $projekti[$i]["uloga"] = $o["uloga"];

        $projekti[$i]["opisUloge"] = $o["opis"];

        $projekti[$i]["napomena"] = $o["napomena"];

        $i++;

    }

    $brProjekta = count($projekti);


    $ulogeD = Array();

    $dogadjaji = Array();


    $ulogeD = ulogeUdogadjaju($_GET["idC"]);


    $i = 0;

    foreach ($ulogeD as $o) {

        $dogadjaji[$i] = nadjiDogadjajZaID($o["idDogadj"]);

        $dogadjaji[$i]["uloga"] = $o["uloga"];

        $dogadjaji[$i]["opisUloge"] = $o["opis"];

        $dogadjaji[$i]["napomena"] = $o["napomena"];

        $i++;

    }

    $brDogadjaja = count($dogadjaji);


    $niz=array("upis" => $upis, "brBeba" => $brBeba, "projekti" => $projekti, "brProjekta" => $brProjekta, "dogadjaji" => $dogadjaji, "brDogadjaja" => $brDogadjaja);
    $smarty->assign($niz);

    $smarty->display("podaci.tpl");
}

?>

