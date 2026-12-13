<?php
include("func.php");
include("MySmarty.php");

session_start();
$smarty = new MySmarty();
if (isset($_SESSION["nlogin"])) {
    unset($_SESSION["nlogin"]);
    $smarty->assign("nlogin", "true");
} else {
    $smarty->assign("nlogin", "false");
}
if (isset($_REQUEST["mode"])) {
    if ($_REQUEST["mode"] == "logout") {
        session_unset();
        /*unset($_SESSION["korisnik"]);
        unset($_SESSION["admin"]);
        unset($_SESSION["blagajnik"]);
        unset($_SESSION["hr"]);*/
        setcookie("korisnik", "", time() - 3600);
        setcookie("admin", "", time() - 3600);
        setcookie("blagajnik", "", time() - 3600);
        setcookie("hr", "", time() - 3600);
        $smarty->display("index.tpl");
    } else if ($_REQUEST["mode"] == "updatelogin") {
        $username = $_REQUEST["korisnickoime"];
        $password = $_REQUEST["lozinka"];

        if (loginUser($username, $password, $_REQUEST["zapamti"])) {
            echo 'After if';
            header('Location: menuClan.php'); //menuClan.php
        } else if (loginAdmin($username, $password, $_REQUEST["zapamti"])) {
            if ($username == 'blagajnik') {
                header('Location: menuBlagajnik.php');
            } else if ($username == 'hr') {
                header('Location: menuHR.php');
            } else {
                header('Location: menu.php');
            }
        } else {
            $smarty->assign("oldUsername", $_REQUEST["korisnickoime"]);
            $smarty->assign("error", "Loši podaci !!!");
            $smarty->display("index.tpl");
        }
    }
} else if (!isset($_COOKIE["korisnik"]) && empty($_SESSION["korisnik"]) && !isset($_COOKIE["admin"]) && empty($_SESSION["admin"]) && empty($_SESSION["hr"]) && empty($_SESSION["blagajnik"])) {
    $smarty->display("index.tpl");
} else {
    if (isset($_COOKIE["korisnik"])) {
        if (empty($_SESSION["korisnik"])) {
            $korisnik = nadjiKorisnikaPoEmail($_COOKIE["korisnik"]);
            $_SESSION["korisnik"]["user"] = $korisnik["eMail"];
            $_SESSION["korisnik"]["pass"] = $korisnik["pass"];
            $_SESSION["korisnik"]["id"] = $korisnik["id"];
        }
    }
    if (isset($_COOKIE["admin"])) {
        if (empty($_SESSION["admin"]) && empty($_SESSION["hr"]) && empty($_SESSION["blagajnik"])) {
            setupAdmin($_COOKIE["admin"]);
        }
    }
    if (!empty($_SESSION["korisnik"])) {
        header('Location: menuClan.php');
    } else {
        if (!empty($_SESSION["blagajnik"])) {
            header('Location: menuBlagajnik.php');
        } else if (!empty($_SESSION["hr"])) {
            header('Location: menuHR.php');
        } else {
            header('Location: menu.php');
        }
    }
}
?>