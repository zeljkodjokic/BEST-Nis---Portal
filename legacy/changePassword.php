<?php



include("func.php");

include("MySmarty.php");

session_start();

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

    $smarty = new MySmarty();


    if (isset($_POST["submit"])) {


        $password = $_POST["lozinkaStara"];
        $hashPassword=hash('sha512',$password);

        $lozinka = $_POST["lozinka"];

        $ja = nadjiKorisnikaPoID($_SESSION["korisnik"]["id"]);

        $provera = proveriSifru($ja["eMail"], $hashPassword);


        $p = null;


//        print_r($password . "<br>");
//        print_r("hashed: " . $hashPassword . "<br>");
//        print_r($lozinka);


        if ($provera == 1) {

            $izmena = izmeniLozinku($_SESSION["korisnik"]["id"], hash('sha512',$lozinka));


        } else {
            $p = "pogresno ste uneli vasu staru lozinku";
        }


        $smarty->assign(array("p" => $p,

            "izmena" => $izmena));

    }

    $smarty->assign("menuItem", "lozinka");

    $smarty->display("changePassword.tpl");




}