<?php


include("func.php");

include("MySmarty.php");

session_start();

$smarty = new MySmarty();


if (!isset($_COOKIE["korisnik"]) && empty($_SESSION["korisnik"])) {

    $_SESSION["nlogin"] = 1;
    header("Location: index.php");

} else {
    $id = -85;
    if (empty($_SESSION["korisnik"])) {

        $korisnik = nadjiKorisnikaPoEmail($_COOKIE["korisnik"]);

        $_SESSION["korisnik"]["user"] = $korisnik["eMail"];

        $_SESSION["korisnik"]["pass"] = $korisnik["pass"];

        $_SESSION["korisnik"]["id"] = $korisnik["id"];


    }
    $datumC = 0;

    $bebe = Array();

    $roditelj = Array();

    $znacke = array();


    $korisnik = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);

    $datumU = parseDate($korisnik["datumUcla"]);

    $datumR = parseDate($korisnik["datumRodj"]);

    $upis = 0;

    if (isset($_POST["submit"])) {

        $imeClana = $korisnik["ime"];

        $prezimeClana = $korisnik["prezime"];

        $nadimakClana = $korisnik["nadimak"];

        $emailClana = $_REQUEST["emailClana"];

        $brmobClana = $_REQUEST["brmobClana"];

        $fakultetClana = $korisnik["fakultet"];

        $timClana = $korisnik["tim"];

        $statusClana = $korisnik["status"];

        $slika = $korisnik["slika"];

        $napomena = $korisnik["napomena"];


        $datumR = $datumR[0] . "-" . $datumR[1] . "-" . $datumR[2];

        $datumU = $datumU[0] . "-" . $datumU[1] . "-" . $datumU[2];


        if (updateClan($_SESSION["korisnik"]["id"], $imeClana, $prezimeClana, $nadimakClana, $emailClana, $brmobClana, $fakultetClana, $timClana, $statusClana, $datumR, $datumU, $slika, $napomena) > -1) {


            $upis = 1;

        } else

            $upis = 2;


    }

    $korisnik = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);

    $imeClana = $korisnik["ime"];

    $prezimeClana = $korisnik["prezime"];

    $nadimakClana = $korisnik["nadimak"];

    $emailClana = $_REQUEST["emailClana"];

    $brmobClana = $_REQUEST["brmobClana"];

    $fakultetClana = $korisnik["fakultet"];

    $timClana = $korisnik["tim"];

    $statusClana = $korisnik["status"];

    $slika = $korisnik["slika"];

    $datumU = parseDate($korisnik["datumUcla"]);

    $datumR = parseDate($korisnik["datumRodj"]);

    $days = round((strtotime(date("Y-m-d")) - strtotime($datumU[2] . "-" . $datumU[1] . "-" . $datumU[0])) / (60 * 60 * 24));

    $clanarina = array();


    $clanarina = ClanarinaClana(date("Y-m-d"), $_SESSION["korisnik"]["id"]);

    foreach ($clanarina as $c) {

        $datumC = $c["datumKraj"];

    }


    $bebe = nadjiBebe($_SESSION["korisnik"]["id"]);
    $brBeba=count($bebe);


    $odnos = nadjiodnosPoIDBebe($_SESSION["korisnik"]["id"]);

    $roditelj = nadjiKorisnikaPoID($odnos["idRod"]);



    $ulogeP = Array();

    $projekti = Array();


    $ulogeP = ulogeUprojektu($_SESSION["korisnik"]["id"]);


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


    $ulogeD = ulogeUdogadjaju($_SESSION["korisnik"]["id"]);


    $i = 0;

    foreach ($ulogeD as $o) {

        $dogadjaji[$i] = nadjiDogadjajZaID($o["idDogadj"]);

        $dogadjaji[$i]["uloga"] = $o["uloga"];

        $dogadjaji[$i]["opisUloge"] = $o["opis"];

        $dogadjaji[$i]["napomena"] = $o["napomena"];

        $i++;

    }

    $brDogadjaja = count($dogadjaji);


    $niz = array("ime" => $korisnik["ime"],

        "prezime" => $korisnik["prezime"],

        "nadimak" => $korisnik["nadimak"],

        "slika" => $korisnik["slika"],

        "datumR" => $datumR[2] . "-" . $datumR[1] . "-" . $datumR[0],

        "datumU" => $datumU[2] . "-" . $datumU[1] . "-" . $datumU[0],

        "mail" => $korisnik["eMail"],

        "mob" => $korisnik["brMobil"],

        "fax" => $korisnik["fakultet"],

        "status" => $korisnik["status"],

        "tim" => $korisnik["tim"],

        "bebe" => $bebe,

        "brBeba" => $brBeba,

        "roditelj" => $roditelj,

        "days" => $days,

        "clanarina" => $datumC,

        "upis" => $upis

    );

    $smarty->assign($niz);
    $niz=array("projekti" => $projekti, "brProjekta" => $brProjekta, "dogadjaji" => $dogadjaji, "brDogadjaja" => $brDogadjaja);
    $smarty->assign($niz);
    $smarty->assign("menuItem", "licniPodaci");
    $smarty->display('mojiPodaci.tpl');
}





