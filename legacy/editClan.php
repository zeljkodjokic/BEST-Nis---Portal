<?php



include("func.php");

include("MySmarty.php");


session_start();

$smarty = new MySmarty();


$nizDana = array();

$nizMeseci = array();

$nizGodina = array();

$klik = 0;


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

for ($i = $godinaK; $i > 1969; $i--) {

    $nizGodina[$i] = $i;

}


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


    if (isset($_POST["submit"])) {

        $uspesan = 0;

        $slika = "";

        if (!empty($_REQUEST["imeClana"])) {

            $imeClana = $_REQUEST["imeClana"];

            $nadimakClana = $_REQUEST["nadimakClana"];

            $prezimeClana = $_REQUEST["prezimeClana"];

            $emailClana = $_REQUEST["emailClana"];

            $brmobClana = $_REQUEST["brmobClana"];

            $fakultetClana = $_REQUEST["fakultetClana"];

            $timClana = $_REQUEST["timClana"];

            $napClana = $_REQUEST["napClana"];

            $statusClana = $_REQUEST["statusClana"];


            $datumR = $_REQUEST["godinaR"] . "-" . $_REQUEST["mesecR"] . "-" . $_REQUEST["danR"];

            $datumU = $_REQUEST["godinaU"] . "-" . $_REQUEST["mesecU"] . "-" . $_REQUEST["danU"];


            $korisnik = nadjiKorisnikaPoID($_SESSION["ID"]);


            if ($_FILES['userfile']['size'] > 1) {

                if ($_FILES['userfile']['size'] > 550000) {
                    $msg = $msg . "Your uploaded file size is more than 550KB so please reduce the file size and then upload. Visit the help page to know how to reduce the file size.<BR>";

                    $file_upload = "false";
                }


                if (!($_FILES['userfile']['type'] == "image/jpeg")) {
                    $msg = $msg . "Your uploaded file must be of JPG or GIF. Other file types are not allowed<BR>";

                    $file_upload = "false";
                }


                $add = "slike/clanovi/" . $emailClana . $datumR . ".jpg";


                if (move_uploaded_file($_FILES['userfile']['tmp_name'], $add)) {

                    $slika = $add;

                } else {
                    echo "Failed to upload file Contact Site admin to fix the problem";
                }

            } else {


                $slika = $korisnik["slika"];

            }


            if ($statusClana != $korisnik["status"]) {

                if ($korisnik["status"] == "punopravni") {

                    // deletebebe($_SESSION["ID"]);

                } else if ($korisnik["status"] == "beba") {

                    // deleteroditelj($_SESSION["ID"]);

                }


            }


            if (updateClan($_SESSION["ID"], $imeClana, $prezimeClana, $nadimakClana, $emailClana, $brmobClana, $fakultetClana, $timClana, $statusClana, $datumR, $datumU, $slika, $napClana) > -1) {


                $uspesan = 1;

            } else

                $uspesan = -1;

        }

        $smarty->assign(array('uspesan' => $uspesan));

    } else if (isset($_POST["edit"])) {

        $_SESSION["ID"] = $_POST["ListaClanova"];

        $korisnik = nadjiKorisnikaPoID($_SESSION["ID"]);

        $smarty->assign(array("imeClana" => $korisnik["ime"],

            "prezimeClana" => $korisnik["prezime"],

            "datumRodj" => $korisnik["datumRodj"],

            "datumUcla" => $korisnik["datumUcla"],

            "emailClana" => $korisnik["eMail"],

            "brmobClana" => $korisnik["brMobil"],

            "fakultetClana" => $korisnik["fakultet"],

            "statusClana" => $korisnik["status"],

            "timClana" => $korisnik["tim"],

            "napClana" => $korisnik["napomena"],

            "idClana" => $korisnik["id"],

            "nadimakClana" => $korisnik["nadimak"],

            "slika" => $korisnik["slika"]


        ));


        $datumU = parseDate($korisnik["datumUcla"]);

        $datumR = parseDate($korisnik["datumRodj"]);

        $klik = 1;

        $smarty->assign(array('danR' => $datumR[2], 'mesecR' => $datumR[1], 'godinaR' => $datumR[0],

            'danU' => $datumU[2], 'mesecU' => $datumU[1], 'godinaU' => $datumU[0], 'klik' => $klik));


    }

    $na = 1;

    $korisnici = sviKorisnici($na);


    $smarty->assign(array('clanovi' => $korisnici, 'dani' => $nizDana, 'meseci' => $nizMeseci, 'godine' => $nizGodina));

    $smarty->display("editClan.tpl");

}

?>

