<?php
	include("MySmarty.php");
	include("func.php");
	include("ftp.php");
	session_start();
	$smarty = new MySmarty();
	
	if	(isset($_SESSION["korisnik"])) {
        $check= checkFRatorAdmin($_SESSION['korisnik']['id']);
        //var_dump($check);
        if($check = true) {
            if(isset($_REQUEST["ime"])) {
                $ime = $_REQUEST["ime"];
                $adresa = $_REQUEST["adresa"];
                $telefon = $_REQUEST["telefon"];
                $webadresa = $_REQUEST["webadresa"];
                $fax = $_REQUEST["fax"];
                $email = $_REQUEST["email"];
                $grad = $_REQUEST["grad"];
                $opis = $_REQUEST["opis"];
                $delatnost = $_REQUEST["delatnost"];

                $folder = str_replace(" ", "", $ime);
                $folder = str_replace(".", "", $folder);
                $folder = str_replace("-", "", $folder);
                $folder = str_replace("_", "", $folder);
                $folder = str_replace("/", "", $folder);
                $folder = str_replace("\\", "", $folder);
                $folder = str_replace("(", "", $folder);
                $folder = str_replace(")", "", $folder);

                $result = addKompanija($ime, $telefon, $fax, $email, $adresa, $webadresa, $grad, $delatnost, $opis, $folder);

                if ($result == -5)
                {
                    $poruka = "Kompanije nije sačuvana. Kompanije sa datim imenom već postoji!";
                    $smarty->assign("ime", $ime);
                    $smarty->assign("adresa", $adresa);
                    $smarty->assign("telefon", $telefon);
                    $smarty->assign("webadresa", $webadresa);
                    $smarty->assign("fax", $fax);
                    $smarty->assign("email", $email);
                    $smarty->assign(array('sacuvano' => $poruka));
                    echo $smarty->fetch("addComp.tpl");
                }
                else
                {

                    global $ftp_host;
                    global $ftp_pass;
                    global $ftp_user;
                    $conn_id = ftp_connect($ftp_host);
                    $login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
                    make_dir($conn_id, "jobfairnis.rs/public_html/portal/dokumenti/FR/Kompanije/", $folder);
                    $poruka = "Uspešno ste dodali kompaniju!";
                    $_SESSION["frator"]["kompanija"] = $result;
                    //header('Location: kompanija.php');
                    echo $smarty->fetch("addComp.tpl");
                }


            }
            else
            {

                $newsMax = 10;
                //$danas= date('Y-m-d');
                $danas= "2010-05-01";
                $dogadjaji=aktuelniDogadjaji($danas);
                $projekti=aktuelniProjekti($danas);
                $gradovi= sviGradovi();
                $delatnosti = sveDelatnosti();
                $smarty->assign("delatnosti", $delatnosti);
                $smarty->assign("dogadjaji",$dogadjaji);
                $smarty->assign("projekti",$projekti);

                $komentari = odaberiKomentare(0, -1, 0, $newsMax);
                $pageCountI = odaberiKomentareCount(0, -1, $newsMax);
                $smarty->assign("gradovi", $gradovi);
                $smarty->assign("newsMax", $newsMax);
                $smarty->assign("komentari", $komentari);
                $smarty->assign("brStr", $pageCountI);
                $smarty->assign("selectedPage", 1);
                $smarty->assign("stranica", "dodaj");
                $fratorAdmin = true;
                $smarty->assign("fratorAdmin", $fratorAdmin);
                $smarty->display("kompanijaDodaj.tpl");
            }
	    } else {
            $fratorAdmin = false;
            $smarty->assign("fratorAdmin", $fratorAdmin);
            $smarty->display("kompanijaDodaj.tpl");
        }
    }
	else
	{
		header( 'Location: ../index.php' ) ;	
	}
?>