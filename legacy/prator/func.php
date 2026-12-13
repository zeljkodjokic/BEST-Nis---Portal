<?php

include("../database.php");

function sql_failure_handler($query, $error)
{
    return <<<END
Upit: '{$query}'
&nbsp;
Greška prilikom pristupa bazi: '{$error}'";
END;

}

function encod()
{
    mysql_query("SET NAMES utf8");
    mysql_query("SET CHARACTER SET utf8");
    mysql_query("SET COLLATION_CONNECTION='utf8_general_ci'");
}

function encodmysqli($aDBLink)
{
    mysqli_set_charset($aDBLink, 'utf8');
}

function parseDate($datum)
{
    $niz = array();
    $niz[0] = strtok($datum, '-');
    $niz[1] = strtok('-');
    $niz[2] = strtok('-');
    return $niz;
}

function sveKompanije()
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $i = 0;
    $aSQL = "SELECT id, imeMedija, delatnost, grad, opis FROM pr_mediji order by imeMedija";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $kompanija[$i]["id"] = $aRow["id"];
        $kompanija[$i]["ime"] = $aRow["imeMedija"];
        $kompanija[$i]["delatnost"] = $aRow["delatnost"];
        $kompanija[$i]["grad"] = $aRow["grad"];
        $kompanija[$i]["opis"] = $aRow["opis"];
        $kompanija[$i]["selected"] = "false";
        $i++;
    }
    return $kompanija;
}

function findCompany($term)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);
    $kompanije = array();
    $i = 0;
    $aSQL = "SELECT imeMedija ime, id FROM pr_mediji WHERE imeMedija LIKE '%{$term}%' ORDER BY imeMedija";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kompanije[$i]["label"] = $aRow["ime"];
        $kompanije[$i]["id"] = $aRow["id"];
        $i++;
    }
    return $kompanije;
}


function sveKompanije_SamoMoje($idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);
    $kompanije = array();
    $i = 0;
    $now = date('Y-m-d');
    $aSQL = "SELECT DISTINCT k.id, k.imeMedija, k.delatnost, k.grad, k.opis FROM pr_mediji k, pr_zaduzenja zad, hr_dogadjaj d WHERE zad.idc = {$idc} AND zad.idk = k.id AND zad.ide = d.id AND d.kraj > '{$now}' order by imeMedija";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kompanije[$i]["id"] = $aRow["id"];
        $kompanije[$i]["ime"] = $aRow["imeMedija"];
        $kompanija[$i]["delatnost"] = $aRow["delatnost"];
        $kompanija[$i]["grad"] = $aRow["grad"];
        $kompanija[$i]["opis"] = $aRow["opis"];
        $kompanije[$i]["selected"] = "false";
        $i++;
    }
    return $kompanije;
}

//izmena ove funkcije ispod, menja se upit da bi se uz kompanije za desavanje izvukla i imena ljudi koji su delegirani
function sveKompanijeZaDesavanje($id, $dp)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $i = 0;
    $aSQL = "Select distinct k.id idk, k.imeMedija ime, k.delatnost, k.grad, k.opis from pr_mediji k, pr_evkom ev where k.id = ev.idk AND ev.ide = {$id} AND ev.dp = '{$dp}' order by ime";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $clan = nadjiDelegiranogClana($id /*eventa*/, $dp, $aRow["idk"]);
        $kompanija[$i]["id"] = $aRow["idk"];
        $kompanija[$i]["ime"] = $aRow["ime"];
        $kompanija[$i]["delatnost"] = $aRow["delatnost"];
        $kompanija[$i]["grad"] = $aRow["grad"];
        $kompanija[$i]["opis"] = $aRow["opis"];
        $kompanija[$i]["clan"] = $clan["ime"];
        $kompanija[$i]["clanId"] = $clan["id"];
        $i++;
    }
    return $kompanija;

}

function nadjiDelegiranogClana($ide, $dp, $idk)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $aSQL = "select distinct  cl.id id, cl.ime ime, cl.prezime prezime from hr_clan cl, pr_zaduzenja zad where cl.id = zad.idc AND zad.ide = {$ide} AND zad.dp = {$dp} AND zad.idk = {$idk}";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $clan = array();
    $clan["ime"] = "";
    $clan["id"] = -1;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $clan["ime"] = $aRow["ime"] . " " . $aRow["prezime"];
        $clan["id"] = $aRow["id"];
    }

    if ($clan["ime"] == "") {
        $aSQL = "select count(*) count from pr_zaduzenja zad where  zad.idc = '-2' AND zad.idk = {$idk} AND zad.ide = {$ide}";
        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $aRow = mysqli_fetch_array($aQResult);

        if ($aRow["count"] > 0) {
            $clan["ime"] = "Odbijeno";
            $clan["id"] = "-2";
        }

    }

    return $clan;

}


function sveKompanijeZaDesavanje_SamoMoje($id, $dp, $idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $i = 0;
    $aSQL = "Select distinct k.id idk, k.imeMedija ime, k.delatnost, k.grad, k.opis from pr_mediji k, pr_evkom ev, pr_zaduzenja zad  where zad.idk = k.id AND zad.idc = {$idc} AND k.id = ev.idk AND ev.ide = {$id} AND ev.dp = '{$dp}' order by ime";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $kompanija[$i]["id"] = $aRow["idk"];
        $kompanija[$i]["ime"] = $aRow["ime"];
        $kompanija[$i]["delatnost"] = $aRow["delatnost"];
        $kompanija[$i]["grad"] = $aRow["grad"];
        $kompanija[$i]["opis"] = $aRow["opis"];
        $i++;
    }
    return $kompanija;

}

function sveKompanijeWithSelect($id, $dp)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "Select k.id idk from pr_mediji k, pr_evkom ev where k.id = ev.idk AND ev.ide = '{$id}' AND ev.dp = '{$dp}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $kompanije2 = sveKompanije();
    while ($aRow = mysqli_fetch_array($aQResult)) {
        for ($j = 0; $j < sizeof($kompanije2); $j++) {
            if ($kompanije2[$j]["id"] == $aRow["idk"]) {
                $kompanije2[$j]["selected"] = "true";
                break;
            }
        }
    }

    return $kompanije2;

}


function sveKompanijeWithEventSelect($ide, $dp, $idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM pr_zaduzenja WHERE dp = '{$dp}' AND ide = '{$ide}' AND idc = '{$idc}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $kompanije2 = sveKompanijeZaDesavanje($ide, $dp);
    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        for ($j = 0; $j < sizeof($kompanije2); $j++) {
            if ($kompanije2[$j]["id"] == $aRow["idk"]) {
                $kompanije2[$j]["selected"] = "true";
                break;
            }
        }
    }

    return $kompanije2;

}

function dodajZaduzenje($idK, $idE, $dp, $idC) // za idClaan $idC dodaje kompaniju $idK koja se FRuje za $idE
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "INSERT INTO pr_zaduzenja SET idk = '{$idK}', ide = '{$idE}', dp = '{$dp}', idc = '{$idC}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function obrisiZaduzenja($idc, $ide, $dp)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "DELETE FROM pr_zaduzenja WHERE ide = '{$ide}' AND dp = '{$dp}' AND idc = '{$idc}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function allCompanies()
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $i = 0;
    $aSQL = "SELECT * FROM pr_mediji";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kompanija[$i]["id"] = $aRow["id"];
        $kompanija[$i]["ime"] = $aRow["imeMedija"];
        $kompanija[$i]["delatnost"] = $aRow["delatnost"];
        $kompanija[$i]["grad"] = $aRow["grad"];
        $kompanija[$i]["opis"] = $aRow["opis"];

        $i++;
    }
    return $kompanija;

}

function getKompanija($id)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {
        $id = stripslashes($id);
    }
    $id = mysqli_real_escape_string($aDBLink, $id);
    $aSQL = "SELECT * FROM pr_mediji WHERE id='{$id}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $komp = array();

    while ($aRow = mysqli_fetch_array($aQResult)) {
        $grad = nadjiGrad($aRow["grad"]);
        $komp["id"] = $aRow["id"];
        $komp["ime"] = $aRow["imeMedija"];
        $komp["telefon"] = $aRow["telefon"];
        $komp["fax"] = $aRow["fax"];
        $komp["email"] = $aRow["email"];
        $komp["adresa"] = $aRow["adresa"];
        $komp["webadresa"] = $aRow["webadresa"];
        $komp["folder"] = $aRow["folder"];
        $komp["delatnost"] = $aRow["delatnost"];
        $komp["gradNaziv"] = $grad["ime"];
        $komp["grad"] = $aRow["grad"];
        $komp["opis"] = $aRow["opis"];
    }
    return $komp;

}

function updateKompanija($id, $ime, $telefon, $fax, $email, $adresa, $web, $grad, $delatnost, $opis)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $ime = urldecode($ime);
    $adresa = urldecode($adresa);
    $web = urldecode($web);
    $opis = urldecode($opis);
    $aSQL = "UPDATE pr_mediji SET imeMedija = '{$ime}', telefon = '{$telefon}', fax = '{$fax}', email = '{$email}', adresa = '{$adresa}', webadresa = '{$web}', grad = '{$grad}', delatnost = '{$delatnost}', opis = '{$opis}' WHERE id='{$id}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}


function noviKomentar($idc, $ide, $idk, $komentar, $tip)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $datum = date('Y-m-d H:i:s');

    $tipEventa = substr($ide, 0, 1);
    if ($ide == "sva") {
        $flag = -1;
    } else if ($tipEventa == "d")
        $flag = 0;
    else
        $flag = 1;

    $ide = substr($ide, 1);
    $komentar = urldecode($komentar);
    $aSQL = "INSERT INTO pr_komentar SET idc = '{$idc}', ide = '{$ide}', idk = '{$idk}', datum = '{$datum}', komentar = '{$komentar}', tip = '{$tip}', dp = '{$flag}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        return -1;
    }

    if ($flag != -1) {
        $aSQL = "SELECT DISTINCT idc FROM pr_zaduzenja WHERE idk = '{$idk}' AND ide = '{$ide}' AND dp = '{$flag}'";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


        if ($aQResult) {
            $aRow = mysqli_fetch_array($aQResult);
            $idRcv = $aRow['idc'];
            if ($idc != $idRcv) {
                $msg = "[FRator] <strong>Imate novi komentar za kompaniju koja vam je delegirana!</strong><br><span style=\'font-style:italic;\'>" . $komentar . "</span>";
                posaljiPoruku($idc, $idRcv, $msg);
            }
        }
    }

    return $aResult;
}

function aktuelniProjekti($datum)  // nalzi aktuelne projekte

{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_projekat WHERE pocetak <= '$datum' AND kraj >= '$datum'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $projekat = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $projekat[$aRow["id"]]["id"] = $aRow["id"];
        $projekat[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $projekat[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $projekat[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $projekat[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $projekat[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $projekat[$aRow["id"]]["opis"] = $aRow["opis"];
        $projekat[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $projekat;

}

function aktuelniDogadjaji($datum)  // nalzi aktuelne dogadjaje
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_dogadjaj WHERE pocetak <= '$datum' AND kraj >= '$datum'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $dogadjaj = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $dogadjaj[$aRow["id"]]["id"] = $aRow["id"];
        $dogadjaj[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $dogadjaj[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $dogadjaj[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $dogadjaj[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $dogadjaj[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $dogadjaj[$aRow["id"]]["opis"] = $aRow["opis"];
        $dogadjaj[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $dogadjaj;

}

function aktuelniDogadjajiZaClana($datum, $idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_dogadjaj WHERE pocetak <= '$datum' AND kraj >= '$datum' AND fratori LIKE '%;{$idc};%'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $dogadjaj = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $dogadjaj[$aRow["id"]]["id"] = $aRow["id"];
        $dogadjaj[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $dogadjaj[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $dogadjaj[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $dogadjaj[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $dogadjaj[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $dogadjaj[$aRow["id"]]["opis"] = $aRow["opis"];
        $dogadjaj[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $dogadjaj;

}

function aktuelniProjektiZaClana($datum, $idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_projekat WHERE pocetak <= '$datum' AND kraj >= '$datum' AND fratori LIKE '%;{$idc};%'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $dogadjaj = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $dogadjaj[$aRow["id"]]["id"] = $aRow["id"];
        $dogadjaj[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $dogadjaj[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $dogadjaj[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $dogadjaj[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $dogadjaj[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $dogadjaj[$aRow["id"]]["opis"] = $aRow["opis"];
        $dogadjaj[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $dogadjaj;

}

function sviKorisnici($uslov)  // svi clanovi u bazi

{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $korisnik = array();
    $i = 0;
    $aSQL = "SELECT * FROM hr_clan where status = 'punopravni' order by  prezime, ime ";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$i]["id"] = $aRow["id"];
        $korisnik[$i]["ime"] = $aRow["ime"];
        $korisnik[$i]["prezime"] = $aRow["prezime"];
        $korisnik[$i]["nadimak"] = $aRow["nadimak"];
        $korisnik[$i]["datumRodj"] = $aRow["datumRodj"];
        $korisnik[$i]["datumUcla"] = $aRow["datumUcla"];
        $korisnik[$i]["eMail"] = $aRow["eMail"];
        $korisnik[$i]["brMobil"] = $aRow["brMobil"];
        $korisnik[$i]["fakultet"] = $aRow["fakultet"];
        $korisnik[$i]["status"] = $aRow["status"];
        $korisnik[$i]["tim"] = $aRow["tim"];
        $korisnik[$i]["slika"] = $aRow["slika"];
        $korisnik[$i]["napomena"] = $aRow["napomena"];
        $i++;
    }
    $aSQL = "SELECT * FROM hr_clan where status = 'beba' order by  prezime, ime ";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$i]["id"] = $aRow["id"];
        $korisnik[$i]["ime"] = $aRow["ime"];
        $korisnik[$i]["prezime"] = $aRow["prezime"];
        $korisnik[$i]["nadimak"] = $aRow["nadimak"];
        $korisnik[$i]["datumRodj"] = $aRow["datumRodj"];
        $korisnik[$i]["datumUcla"] = $aRow["datumUcla"];
        $korisnik[$i]["eMail"] = $aRow["eMail"];
        $korisnik[$i]["brMobil"] = $aRow["brMobil"];
        $korisnik[$i]["fakultet"] = $aRow["fakultet"];
        $korisnik[$i]["status"] = $aRow["status"];
        $korisnik[$i]["tim"] = $aRow["tim"];
        $korisnik[$i]["slika"] = $aRow["slika"];
        $korisnik[$i]["napomena"] = $aRow["napomena"];
        $i++;
    }
    $aSQL = "SELECT * FROM hr_clan where status = 'observer' order by  prezime, ime ";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$i]["id"] = $aRow["id"];
        $korisnik[$i]["ime"] = $aRow["ime"];
        $korisnik[$i]["prezime"] = $aRow["prezime"];
        $korisnik[$i]["nadimak"] = $aRow["nadimak"];
        $korisnik[$i]["datumRodj"] = $aRow["datumRodj"];
        $korisnik[$i]["datumUcla"] = $aRow["datumUcla"];
        $korisnik[$i]["eMail"] = $aRow["eMail"];
        $korisnik[$i]["brMobil"] = $aRow["brMobil"];
        $korisnik[$i]["fakultet"] = $aRow["fakultet"];
        $korisnik[$i]["status"] = $aRow["status"];
        $korisnik[$i]["tim"] = $aRow["tim"];
        $korisnik[$i]["slika"] = $aRow["slika"];
        $korisnik[$i]["napomena"] = $aRow["napomena"];
        $i++;
    }
    $aSQL = "SELECT * FROM hr_clan where status = 'alumni' order by  prezime, ime ";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$i]["id"] = $aRow["id"];
        $korisnik[$i]["ime"] = $aRow["ime"];
        $korisnik[$i]["prezime"] = $aRow["prezime"];
        $korisnik[$i]["nadimak"] = $aRow["nadimak"];
        $korisnik[$i]["datumRodj"] = $aRow["datumRodj"];
        $korisnik[$i]["datumUcla"] = $aRow["datumUcla"];
        $korisnik[$i]["eMail"] = $aRow["eMail"];
        $korisnik[$i]["brMobil"] = $aRow["brMobil"];
        $korisnik[$i]["fakultet"] = $aRow["fakultet"];
        $korisnik[$i]["status"] = $aRow["status"];
        $korisnik[$i]["tim"] = $aRow["tim"];
        $korisnik[$i]["slika"] = $aRow["slika"];
        $korisnik[$i]["napomena"] = $aRow["napomena"];
        $i++;
    }
    return $korisnik;

}

function sviProjekti()

{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_projekat";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $projekat = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {


        $projekat[$aRow["id"]]["id"] = $aRow["id"];
        $projekat[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $projekat[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $projekat[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $projekat[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $projekat[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $projekat[$aRow["id"]]["opis"] = $aRow["opis"];
        $projekat[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $projekat;

}


function sviDogadjaji()  // svi dogadjaji u bazi

{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_dogadjaj order by kraj DESC";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $dogadjaj = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $dogadjaj[$aRow["id"]]["id"] = $aRow["id"];
        $dogadjaj[$aRow["id"]]["naziv"] = $aRow["naziv"];
        $dogadjaj[$aRow["id"]]["organizator"] = $aRow["organizator"];
        $dogadjaj[$aRow["id"]]["pocetak"] = $aRow["pocetak"];
        $dogadjaj[$aRow["id"]]["kraj"] = $aRow["kraj"];
        $dogadjaj[$aRow["id"]]["mesto"] = $aRow["mesto"];
        $dogadjaj[$aRow["id"]]["opis"] = $aRow["opis"];
        $dogadjaj[$aRow["id"]]["napomena"] = $aRow["napomena"];
    }
    return $dogadjaj;
}


function sveKontaktOsobeKompanije($idKompanije)  // sve kontakt osobe
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM pr_kontaktosoba WHERE idk='$idKompanije'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $kontaktosobe = array();

    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kontaktosobe[$i]["id"] = $aRow["id"];
        $kontaktosobe[$i]["idk"] = $aRow["idk"];
        $kontaktosobe[$i]["ime"] = $aRow["ime"];
        $kontaktosobe[$i]["telefon"] = $aRow["telefon"];
        $kontaktosobe[$i]["email"] = $aRow["email"];
        $kontaktosobe[$i]["funkcija"] = $aRow["funkcija"];
        $kontaktosobe[$i]["napomena"] = $aRow["napomena"];
        $i++;
    }
    return $kontaktosobe;

}

function kontaktosoba($idOsobe)  // sve kontakt osobe
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);
    $aSQL = "SELECT * FROM pr_kontaktosoba WHERE id='$idOsobe'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $kontaktosoba = array();

    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kontaktosoba["id"] = $aRow["id"];
        $kontaktosoba["ime"] = $aRow["ime"];
        $kontaktosoba["telefon"] = $aRow["telefon"];
        $kontaktosoba["email"] = $aRow["email"];
        $kontaktosoba["funkcija"] = $aRow["funkcija"];
        $kontaktosoba["napomena"] = $aRow["napomena"];
    }
    return $kontaktosoba;
}

function dodajKontaktOsobu($idk, $ime, $telefon, $email, $funkcija, $napomena)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "INSERT INTO pr_kontaktosoba (idk, ime, telefon, email, funkcija, napomena) VALUES ('$idk', '$ime', '$telefon', '$email', '$funkcija', '$napomena')";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function izmeniKontaktOsobu($id, $ime, $telefon, $email, $funkcija, $napomena)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $ime = urldecode($ime);
    $funkcija = urldecode($funkcija);
    $napomena = urldecode($napomena);
    $aSQL = "UPDATE pr_kontaktosoba SET ime='{$ime}', telefon='{$telefon}', email='{$email}', funkcija='{$funkcija}', napomena='{$napomena}' WHERE id='{$id}';";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function obrisiKontaktOsobu($id)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "DELETE FROM pr_kontaktosoba WHERE id='{$id}';";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function sviKomentari($idk)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM pr_komentar WHERE idk = '{$idk}' ORDER BY datum DESC";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $komentari = array();

    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $komentari[$i]["id"] = $aRow["id"];
        $komentari[$i]["clan"] = nadjiKorisnikaPoID($aRow["idc"]);
        $komentari[$i]["dp"] = $aRow["dp"];
        if ($aRow["dp"] == 0) {
            $komentari[$i]["event"] = nadjiDogadjajZaID($aRow["ide"]);
        } else {
            $komentari[$i]["event"] = nadjiProjekatZaID($aRow["ide"]);
        }
        $komentari[$i]["kompanija"] = getKompanija($idk);
        $komentari[$i]["idk"] = $aRow["idk"];
        $komentari[$i]["datum"] = ConvertDateTimeToSerbian($aRow["datum"]);
        $komentari[$i]["komentar"] = urldecode($aRow["komentar"]);
        $komentari[$i]["tip"] = $aRow["tip"];

        $i++;
    }
    return $komentari;
}

function sviKomentariZaKompaniju($ide, $dp, $idk, $od, $max)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if ($dp >= 0) {
        $aSQL = "SELECT * FROM pr_komentar WHERE ide = '{$ide}' AND dp = '{$dp}' AND idk = '{$idk}' ORDER BY datum DESC LIMIT {$od}, {$max}";
    } else {
        $aSQL = "SELECT * FROM pr_komentar WHERE idk = '{$idk}' ORDER BY datum DESC LIMIT {$od}, {$max}";
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $komentari = array();

    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $komentari[$i]["id"] = $aRow["id"];
        $komentari[$i]["clan"] = nadjiKorisnikaPoID($aRow["idc"]);
        $komentari[$i]["dp"] = $aRow["dp"];
        if ($aRow["dp"] == 0) {
            $komentari[$i]["event"] = nadjiDogadjajZaID($aRow["ide"]);
        } else {
            $komentari[$i]["event"] = nadjiProjekatZaID($aRow["ide"]);
        }

        $komentari[$i]["kompanija"] = getKompanija($aRow["idk"]);
        $komentari[$i]["idk"] = $aRow["idk"];
        $komentari[$i]["datum"] = ConvertDateTimeToSerbian($aRow["datum"]);
        $komentari[$i]["komentar"] = urldecode($aRow["komentar"]);
        $komentari[$i]["tip"] = $aRow["tip"];

        $i++;
    }
    return $komentari;
}

function odaberiKomentare($idE, $dp, $od, $max)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if ($dp >= 0) {
        $aSQL = "SELECT * FROM pr_komentar WHERE ide = '{$idE}' AND dp = '{$dp}' ORDER BY datum DESC LIMIT {$od}, {$max}";
    } else {
        $aSQL = "SELECT * FROM pr_komentar ORDER BY datum DESC LIMIT {$od}, {$max}";
    }


    //$aSQL="SELECT * FROM pr_komentar ORDER BY datum DESC LIMIT 0, 20";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $komentari = array();

    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $komentari[$i]["id"] = $aRow["id"];
        $komentari[$i]["clan"] = nadjiKorisnikaPoID($aRow["idc"]);
        $komentari[$i]["dp"] = $aRow["dp"];
        if ($aRow["dp"] == 0) {
            $komentari[$i]["event"] = nadjiDogadjajZaID($aRow["ide"]);
        } else {
            $komentari[$i]["event"] = nadjiProjekatZaID($aRow["ide"]);
        }

        $komentari[$i]["kompanija"] = getKompanija($aRow["idk"]);
        $komentari[$i]["idk"] = $aRow["idk"];
        $komentari[$i]["datum"] = ConvertDateTimeToSerbian($aRow["datum"]);
        $komentari[$i]["komentar"] = urldecode($aRow["komentar"]);
        $komentari[$i]["tip"] = $aRow["tip"];

        $i++;
    }
    return $komentari;

}

function odaberiKomentareCount($idE, $dp, $max)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if ($dp >= 0) {
        $aSQL = "SELECT COUNT(*) FROM pr_komentar WHERE ide = '{$idE}' AND dp = '{$dp}' ORDER BY datum DESC";
    } else {
        $aSQL = "SELECT COUNT(*) FROM pr_komentar ORDER BY datum DESC";
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


    $aRow = mysqli_fetch_row($aQResult);
    $pageCountF = $aRow[0] / $max;
    $pageCountI = round($aRow[0] / $max);
    if ($pageCountF > $pageCountI) {
        $pageCountI++;
    }


    return $pageCountI;
}

function nadjiKorisnikaPoID($id)  //podaci o clanu na osnovu ID korisnika
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {
        $id = stripslashes($id);

    }
    $id = mysqli_real_escape_string($aDBLink, $id);

    $aSQL = "SELECT * FROM hr_clan WHERE id='{$id}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik1 = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $korisnik1["id"] = $aRow["id"];
        $korisnik1["ime"] = $aRow["ime"];
        $korisnik1["prezime"] = $aRow["prezime"];
        $korisnik1["datumRodj"] = $aRow["datumRodj"];
        $korisnik1["datumUcla"] = $aRow["datumUcla"];
        $korisnik1["eMail"] = $aRow["eMail"];
        $korisnik1["brMobil"] = $aRow["brMobil"];
        $korisnik1["fakultet"] = $aRow["fakultet"];
        $korisnik1["status"] = $aRow["status"];
        $korisnik1["tim"] = $aRow["tim"];
        $korisnik1["nadimak"] = $aRow["nadimak"];
        $korisnik1["slika"] = $aRow["slika"];
        $korisnik1["napomena"] = $aRow["napomena"];
    }
    return $korisnik1;
}

function updateKomentar($id, $komentar, $tip)
{

    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "UPDATE pr_komentar SET komentar = '{$komentar}', tip = '{$tip}' WHERE id={$id}";


    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function deleteKomentar($id)
{

    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "DELETE FROM pr_komentar WHERE id={$id}";


    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function nadjiDogadjajZaID($id)  //podaci o projektu na osnovu ID projekta
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {
        $id = stripslashes($id);

    }
    $id = mysqli_real_escape_string($aDBLink, $id);

    $aSQL = "SELECT * FROM hr_dogadjaj WHERE id='{$id}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $dogadjaj = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $dogadjaj["id"] = $aRow["id"];
        $dogadjaj["naziv"] = $aRow["naziv"];
        $dogadjaj["organizator"] = $aRow["organizator"];
        $dogadjaj["pocetak"] = $aRow["pocetak"];

        $godinap = substr($aRow["pocetak"], 0, 4);
        $mesecp = substr($aRow["pocetak"], 5, 2);
        $danp = substr($aRow["pocetak"], 8, 2);

        $dogadjaj["danp"] = $danp;
        $dogadjaj["mesecp"] = $mesecp;
        $dogadjaj["godinap"] = $godinap;

        $godinak = substr($aRow["kraj"], 0, 4);
        $meseck = substr($aRow["kraj"], 5, 2);
        $dank = substr($aRow["kraj"], 8, 2);

        $dogadjaj["dank"] = $dank;
        $dogadjaj["meseck"] = $meseck;
        $dogadjaj["godinak"] = $godinak;

        $dogadjaj["kraj"] = $aRow["kraj"];
        $dogadjaj["mesto"] = $aRow["mesto"];
        $dogadjaj["opis"] = $aRow["opis"];
        $dogadjaj["napomena"] = $aRow["napomena"];
        $dogadjaj["odgovoran"] = $aRow["odgovoran"];

    }
    return $dogadjaj;
}

function nadjiProjekatZaID($id)  //podaci o projektu na osnovu ID projekta
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {
        $id = stripslashes($id);

    }
    $id = mysqli_real_escape_string($aDBLink, $id);

    $aSQL = "SELECT * FROM hr_projekat WHERE id='{$id}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $projekat = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {
        $projekat["id"] = $aRow["id"];
        $projekat["naziv"] = $aRow["naziv"];
        $projekat["organizator"] = $aRow["organizator"];
        $projekat["pocetak"] = $aRow["pocetak"];
        $projekat["kraj"] = $aRow["kraj"];
        $projekat["mesto"] = $aRow["mesto"];
        $projekat["opis"] = $aRow["opis"];
        $projekat["napomena"] = $aRow["napomena"];

        $godinap = substr($aRow["pocetak"], 0, 4);
        $mesecp = substr($aRow["pocetak"], 5, 2);
        $danp = substr($aRow["pocetak"], 8, 2);

        $projekat["danp"] = $danp;
        $projekat["mesecp"] = $mesecp;
        $projekat["godinap"] = $godinap;

        $godinak = substr($aRow["kraj"], 0, 4);
        $meseck = substr($aRow["kraj"], 5, 2);
        $dank = substr($aRow["kraj"], 8, 2);

        $projekat["dank"] = $dank;
        $projekat["meseck"] = $meseck;
        $projekat["godinak"] = $godinak;
        $projekat["odgovoran"] = $aRow["odgovoran"];


    }
    return $projekat;

}

function deleteKompanijaZaEvent($idE, $dp)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $aSQL = "DELETE FROM pr_evkom WHERE ide='{$idE}' AND dp='{$dp}' ";


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {
        return true;
    } else {
        print("Query failed<br>");
        return false;
    }


}

function dodajKompanijuKojaSeFRujeZaEvent($idK, $idE, $dp)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "INSERT INTO pr_evkom SET idk = '{$idK}', ide = '{$idE}', dp = '{$dp}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function addKompanija($ime, $telefon, $fax, $email, $adresa, $webadresa, $grad, $delatnost, $opis, $folder)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT COUNT(*) count FROM pr_mediji WHERE folder = '{$folder}'";

    $aQResult = mysqli_query($aDBLink, $aSQL);

    $aRow = mysqli_fetch_array($aQResult);

    $count = $aRow["count"];

    if ($count > 0) {
        return -5;
    }

    $ime = urldecode($ime);
    $adresa = urldecode($adresa);
    $webadresa = urldecode($webadresa);
    $opis = urldecode($opis);

    $aSQL = "INSERT INTO pr_mediji SET imeMedija = '{$ime}', telefon = '{$telefon}', fax = '{$fax}', email = '{$email}', adresa = '{$adresa}', webadresa = '{$webadresa}', folder = '{$folder}', grad = '{$grad}', delatnost = '{$delatnost}', opis = '{$opis}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        print("asdljfas;lj");
        $aResult = -1;
    }

    return $aResult;
}

function sviGradovi()
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $gradovi = array();
    $i = 0;
    $aSQL = "SELECT id, imeGrada ime FROM fr_grad";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $gradovi[$i]["id"] = $aRow["id"];
        $gradovi[$i]["ime"] = $aRow["ime"];
        $i++;
    }
    return $gradovi;

}

function nadjiGrad($id)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $grad;
    //moze se koristiti ista tabela sa gradovima i za PRator
    $aSQL = "SELECT id, imeGrada ime FROM fr_grad WHERE id = {$id}";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $aRow = mysqli_fetch_array($aQResult);

    $grad["id"] = $aRow["id"];
    $grad["ime"] = $aRow["ime"];


    return $grad;

}

function ConvertDateTimeToSerbian($dateTime) //format yyyy-mm-dd hh-mm-ss; returns dd-mm-yyyy hh-mm-ss
{
    $dtTokens = explode(" ", $dateTime);
    $datumTokens = explode("-", $dtTokens[0]);
    return $datumTokens[2] . "-" . $datumTokens[1] . "-" . $datumTokens[0] . " " . $dtTokens[1];
}

function posaljiPoruku($ko, $kome, $poruka)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $datum = date('Y-m-d');
    $aSQL = "INSERT INTO hr_poruke (ko, kome, poruka, datum)";
    $aSQL .= "VALUES ('$ko', '$kome', '$poruka', '$datum')";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }


    return $aResult;
}

function sveDelatnosti()
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $delatnosti = Array();

    $aSQL = "SELECT * FROM pr_delatnost ORDER BY naziv";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $i = 0;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $delatnosti[$i]["id"] = $aRow["id"];
        $delatnosti[$i]["naziv"] = $aRow["naziv"];
        $i++;
    }

    return $delatnosti;

}

function giveFeedback($app, $type, $feedback)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;

    $aDBLink = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    encodmysqli($aDBLink);

    $aResult = 0;

    $app = mysqli_real_escape_string($aDBLink, $app);
    $type = mysqli_real_escape_string($aDBLink, $type);
    $feedback = mysqli_real_escape_string($aDBLink, $feedback);
    $aSQL = "INSERT INTO hr_fr_feedback (app, type, feedback) VALUES ('{$app}', '{$type}', '{$feedback}')";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    if ($aQResult) {
        $aResult = 1;
    } else {
        $aResult = -1;
    }

    return $aResult;
}

?>