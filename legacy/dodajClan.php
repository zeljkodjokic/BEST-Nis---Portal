<?php
include("func.php");
include("MySmarty.php");
session_start();
$smarty = new MySmarty();
$nizDana = array();
$nizMeseci = array();
$nizGodina = array();
$dodavanje = 0;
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
    $uspesan = 0;
    $slika = "";
    if (isset($_POST["submit"])) {
        $imeClana = $_REQUEST["imeClana"];
        $prezimeClana = $_REQUEST["prezimeClana"];
        $nadimakClana = $_REQUEST["nadimakClana"];
        $emailClana = $_REQUEST["emailClana"];
        $brmobClana = $_REQUEST["brmobClana"];
        $fakultetClana = $_REQUEST["fakultetClana"];
        $timClana = $_REQUEST["timClana"];
        $statusClana = $_REQUEST["statusClana"];
        $napClana = $_REQUEST["napClana"];
        $datumRTokens = explode("-", $_REQUEST["datumRodjenja"]);
        $datumUTokens = explode("-", $_REQUEST["datumUclanjenja"]);
        $datumR = $datumRTokens[2] . "-" . $datumRTokens[1] . "-" . $datumRTokens[0];
        $datumU = $datumUTokens[2] . "-" . $datumUTokens[1] . "-" . $datumUTokens[0];
        if ($_FILES['userfile']['size'] > 1) {
            if ($_FILES['userfile']['size'] > 1000000) {
                $msg = $msg . "Your uploaded file size is more than 1MB so please reduce the file size and then upload. Visit the help page to know how to reduce the file size.<BR>";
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
        }
        if (proveraUnosaDodajClan($emailClana)) {
            $dodavanje = DodajClan($imeClana, $prezimeClana, $nadimakClana, $emailClana, $brmobClana, $fakultetClana, $timClana, $statusClana, $datumR, $datumU, $slika, $napClana);
            if ($dodavanje > -1) {
                $uspesan = 1;
            } else
                $uspesan = -1;
        }
    }
    $smarty->assign(array(
        'dani' => $nizDana,
        'meseci' => $nizMeseci,
        'godine' => $nizGodina,
        'uspesan' => $uspesan,
        'idNovog' => $dodavanje));

    $smarty->display("dodajClan.tpl");
}

