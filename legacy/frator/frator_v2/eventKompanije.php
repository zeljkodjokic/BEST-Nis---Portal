<?php
include("func.php");
include("MySmarty.php");
session_start();

if (isset($_SESSION["korisnik"])) {
    if (isset($_REQUEST["idEvent"])) {
        $idEvent = $_REQUEST["idEvent"];
        $kompanijeSelektovane = explode("B", $_REQUEST["kompanije"]);

        $tipEventa = substr($idEvent, 0, 1);
        if ($tipEventa == "d")
            $flag = 0;
        else
            $flag = 1;

        $id = substr($idEvent, 1);

        deleteKompanijaZaEvent($id, $flag);

        foreach ($kompanijeSelektovane as $k) {
            if ($k != "") {
                dodajKompanijuKojaSeFRujeZaEvent($k, $id, $flag);
            }
        }

        echo "Uspešno povezivanje!";
    } else if (isset($_REQUEST["ide"])) {
        $smarty = new MySmarty();

        $idEvent = $_REQUEST["ide"];
        $tipEventa = substr($idEvent, 0, 1);
        if ($tipEventa == "d")
            $dp = 0;
        else
            $dp = 1;
        $id = substr($idEvent, 1);
        $kompanijeSel=sveKompanijeWithSelect($id, $dp);
        $smarty->assign("kompanije", $kompanijeSel);
        echo $smarty->fetch("companyCheckList.tpl");
    } else {
        $danas = date('Y-m-d');
        //$danas= "2010-07-01";
        $smarty = new MySmarty();
        $dogadjaji = aktuelniDogadjajiZaClana($danas, $_SESSION['korisnik']['id']);
        $projekti = aktuelniProjektiZaClana($danas, $_SESSION['korisnik']['id']);
        //var_dump($_SESSION['korisnik']['id']);
        $gradovi = sviGradovi();
        $delatnosti = sveDelatnosti();
        //var_dump(empty($dogadjaji));
        //var_dump(empty($projekti));
        $smarty->assign("stranica", "frovanje");
        $smarty->assign("gradovi", $gradovi);
        $smarty->assign("delatnosti", $delatnosti);

        if (empty($dogadjaji) == true && empty($projekti) == true) {

            $smarty->assign("jeOdgovoranZaDogadja", false);

        } else {

            $smarty->assign("jeOdgovoranZaDogadja", true);
            $kompanije=sveKompanije();
            $smarty->assign("kompanije", $kompanije);
            $smarty->assign("dogadjaji", $dogadjaji);
            $smarty->assign("projekti", $projekti);

        }

        //dodaj admin funkcionalnost
        $check = checkFRatorAdmin($_SESSION['korisnik']['id']);

        if ($check == true) {
            //ako ga ima u bazi, udri flag na true da moze da menja sve zivo
            $smarty->assign("jeOdgovoranZaDogadja", true);
        }

       $smarty->display("eventKompanije.tpl");
    }
} else {
    header('Location: ../index.php');
}

?>