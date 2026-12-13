<?php

include("../database.php");

function sql_failure_handler($query, $error)
{
    echo <<<HTML
<br><p>Greška prilikom pristupa bazi!</p>
</br>
<br><p>Upit glasi: '{$query}'<p>
</br>

<p>Greška glasi:</p>
 <br><p>'{$error}'</p></br>
HTML;
    return true;
}

//koristi se jos uvek u FTP delu sajta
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

function sveKompanije($filter = array())
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $kompanija = array();
    $i = 0;


    $select = "SELECT id, imeKompanije, delatnost, grad, opis FROM kompanije";
    $where = " WHERE";
    $keywords = ""; //empty string za sada
    $order = " ORDER BY imeKompanije";

    /* za svaki key-value par izgradi upit */
    /* zato sam stavio u filtereventKompanije.php */
    /* $searchdata["imeKompanije"], a ne $searchdata["ime"] !!!*/
    /* zato gradi upit sa key imeKompanije ili grad ili ... kojih ima u bazi*/

    /* - duka - */
    if (!empty($filter)){
        foreach($filter as $key => $value) {
            if(empty($keywords)) {
                if ($key == "grad") {
                    $keywords .= " {$key} = '{$value}'";
                } else {
                    $keywords .= " {$key} LIKE '%{$value}%'";
                }
            } else {
                if ($key == "grad") {
                    $keywords .= " AND {$key} = '{$value}'";
                } else {
                    $keywords .= " AND {$key} LIKE '%{$value}%'";
                }
            }
        }
        $aSQL = $select . $where . $keywords . $order;
    } else {
        $aSQL = $select . $order;
    }

    /* za debug */
    //var_dump($aSQL);

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {

        $kompanija[$i]["id"] = $aRow["id"];
        $kompanija[$i]["ime"] = $aRow["imeKompanije"];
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
    $aSQL = "SELECT imeKompanije ime, id FROM kompanije WHERE  imeKompanije LIKE '%{$term}%' ORDER BY imeKompanije";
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
    $aSQL = "SELECT DISTINCT k.id, k.imeKompanije, k.delatnost, k.grad, k.opis FROM kompanije k, fr_zaduzenja zad, hr_dogadjaj d WHERE zad.idc = {$idc} AND zad.idk = k.id AND zad.ide = d.id AND d.kraj > '{$now}' order by imeKompanije";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kompanije[$i]["id"] = $aRow["id"];
        $kompanije[$i]["ime"] = $aRow["imeKompanije"];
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
    $aSQL = "Select distinct k.id idk, k.imeKompanije ime, k.delatnost, k.grad, k.opis from kompanije k, fr_evkom ev where k.id = ev.idk AND ev.ide = {$id} AND ev.dp = '{$dp}' order by ime";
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
    $aSQL = "select distinct  cl.id id, cl.ime ime, cl.prezime prezime from hr_clan cl, fr_zaduzenja zad where cl.id = zad.idc AND zad.ide = {$ide} AND zad.dp = {$dp} AND zad.idk = {$idk}";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $clan = array();
    $clan["ime"] = "";
    $clan["id"] = -1;
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $clan["ime"] = $aRow["ime"] . " " . $aRow["prezime"];
        $clan["id"] = $aRow["id"];
    }

    if ($clan["ime"] == "") {
        $aSQL = "select count(*) count from fr_zaduzenja zad where  zad.idc = '-2' AND zad.idk = {$idk} AND zad.ide = {$ide}";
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
    $aSQL = "Select distinct k.id idk, k.imeKompanije ime, k.delatnost, k.grad, k.opis from kompanije k, fr_evkom ev, fr_zaduzenja zad  where zad.idk = k.id AND zad.idc = {$idc} AND k.id = ev.idk AND ev.ide = {$id} AND ev.dp = '{$dp}' order by ime";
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

function sveKompanijeWithSelect($id, $dp, $filter = array())
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "Select k.id idk from kompanije k, fr_evkom ev where k.id = ev.idk AND ev.ide = '{$id}' AND ev.dp = '{$dp}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    /* za autofilter u backend */
    if (!empty($filter)) {
        $kompanije2 = sveKompanije($filter);
    } else {
        $kompanije2 = sveKompanije();
    }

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

//filtrira niz. za autocomplete
//pocetak rada, kako bi se inkorporirao backend filter za kompanije u FRator-u
function AutocompleteFilterCompanies($kompanije, $keyword)
{
    $i = 0;
    //ide kroz ceo niz
    for ($j = 0; $j < sizeof($kompanije); $j++) {
        //filtrira kompanije u novi niz kompanije2
        if (stripos($kompanije[$j]["ime"], $keyword) !== false) {
            $kompanije2[$i]["id"] = $kompanije[$j]["id"];
            $kompanije2[$i]["ime"] = $kompanije[$j]["ime"]; //ako nije "ime" onda je "imeKompanije"
            $kompanije2[$i]["delatnost"] = $kompanije[$j]["delatnost"];
            $kompanije2[$i]["grad"] = $kompanije[$j]["grad"];
            $kompanije2[$i]["opis"] = $kompanije[$j]["opis"];
            $kompanije2[$i]["selected"] = $kompanije[$j]["selected"];
            $i++;
        }
    }

    //ukoliko nije definisan, odnosno ukoliko je prazan, vrati false
    if(!empty($kompanije2)) {
        return $kompanije2;
    } else {
        return false;
    }
}

function sveKompanijeWithEventSelect($ide, $dp, $idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;
    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM fr_zaduzenja WHERE dp = '{$dp}' AND ide = '{$ide}' AND idc = '{$idc}'";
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

    $aSQL = "INSERT INTO fr_zaduzenja SET idk = '{$idK}', ide = '{$idE}', dp = '{$dp}', idc = '{$idC}'";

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

    $aSQL = "DELETE FROM fr_zaduzenja WHERE ide = '{$ide}' AND dp = '{$dp}' AND idc = '{$idc}'";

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
    $aSQL = "SELECT * FROM kompanije";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    while ($aRow = mysqli_fetch_array($aQResult)) {
        $kompanija[$i]["id"] = $aRow["id"];
        $kompanija[$i]["ime"] = $aRow["imeKompanije"];
        $kompanija[$i]["user"] = $aRow["user"];
        $kompanija[$i]["password"] = $aRow["password"];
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
    $aSQL = "SELECT * FROM kompanije WHERE id='{$id}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $komp = array();

    while ($aRow = mysqli_fetch_array($aQResult)) {
        $grad = nadjiGrad($aRow["grad"]);
        $komp["id"] = $aRow["id"];
        $komp["ime"] = $aRow["imeKompanije"];
        $komp["datumP"] = $aRow["datumPocetka"];
        $komp["datumZ"] = $aRow["datumZavrsetka"];
        $komp["telefon"] = $aRow["telefon"];
        $komp["fax"] = $aRow["fax"];
        $komp["email"] = $aRow["email"];
        $komp["adresa"] = $aRow["adresa"];
        $komp["user"] = $aRow["user"];
        $komp["password"] = $aRow["password"];
        $komp["webadresa"] = $aRow["webadresa"];
        $komp["folder"] = $aRow["folder"];
        $komp["delatnost"] = $aRow["delatnost"];
        $komp["gradNaziv"] = $grad["ime"];
        $komp["grad"] = $aRow["grad"];
        $komp["opis"] = $aRow["opis"];
        $komp["aktivna"] = $aRow["aktivna"];
    }
    return $komp;

}

function updateKompanija($id, $ime, $telefon, $fax, $email, $adresa, $web, $grad, $delatnost, $opis, $aktivna)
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
    $aSQL = "UPDATE kompanije SET imeKompanije = '{$ime}', telefon = '{$telefon}', fax = '{$fax}', 
                    email = '{$email}', adresa = '{$adresa}', webadresa = '{$web}', grad = '{$grad}', 
                    delatnost = '{$delatnost}', opis = '{$opis}', aktivna = '{$aktivna}' WHERE id='{$id}'";

    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        $aResult = -1;
    }

    return $aResult;
}

function deleteKompanija($id, $ime, $telefon, $fax, $email, $adresa, $web, $grad, $delatnost, $opis){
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
    $aSQL = "DELETE FROM kompanije WHERE id='{$id}'";
    //brisi i komentare
    $aSQL2 = "DELETE FROM fr_komentar WHERE idk = '{$id}'";

    $rezultat = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $brisi_komentare = mysqli_query($aDBLink, $aSQL2) or die(sql_failure_handler($aSQL2, mysqli_error($aDBLink)));

    return true;

}


function noviKomentar($idc, $ide, $idk, $komentar, $tip, $datumUser=null)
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
	if (!empty($datumUser)) {
        $aSQL = "INSERT INTO fr_komentar SET idc = '{$idc}', ide = '{$ide}', idk = '{$idk}', datum = '{$datumUser}', komentar = '{$komentar}', tip = '{$tip}', dp = '{$flag}'";
	} else {
		$aSQL = "INSERT INTO fr_komentar SET idc = '{$idc}', ide = '{$ide}', idk = '{$idk}', datum = '{$datum}', komentar = '{$komentar}', tip = '{$tip}', dp = '{$flag}'";
	}
    $rezultat = mysqli_query($aDBLink, $aSQL);
    if ($rezultat) {
        $aResult = mysqli_insert_id($aDBLink);
    } else {
        return -1;
    }

    if ($flag != -1) {
        $aSQL = "SELECT DISTINCT idc FROM fr_zaduzenja WHERE idk = '{$idk}' AND ide = '{$ide}' AND dp = '{$flag}'";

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

//funkcija je ok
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

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'punopravni' ORDER BY  prezime, ime ";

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

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'beba' ORDER BY  prezime, ime ";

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

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'observer' ORDER BY  prezime, ime ";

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

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'alumni' ORDER BY  prezime, ime ";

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

    if ($uslov == 1) {

        $aSQL = "SELECT * FROM hr_clan WHERE status = 'neaktivan' ORDER BY  prezime, ime ";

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

    $aSQL = "SELECT * FROM fr_kontaktosoba WHERE idk='$idKompanije'";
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
    $aSQL = "SELECT * FROM fr_kontaktosoba WHERE id='$idOsobe'";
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

    $aSQL = "INSERT INTO fr_kontaktosoba (idk, ime, telefon, email, funkcija, napomena) VALUES ('$idk', '$ime', '$telefon', '$email', '$funkcija', '$napomena')";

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
    $aSQL = "UPDATE fr_kontaktosoba SET ime='{$ime}', telefon='{$telefon}', email='{$email}', funkcija='{$funkcija}', napomena='{$napomena}' WHERE id='{$id}';";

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

    $aSQL = "DELETE FROM fr_kontaktosoba WHERE id='{$id}';";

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

    $aSQL = "SELECT * FROM fr_komentar WHERE idk = '{$idk}' ORDER BY datum DESC";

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
        $aSQL = "SELECT * FROM fr_komentar WHERE ide = '{$ide}' AND dp = '{$dp}' AND idk = '{$idk}' ORDER BY datum DESC LIMIT {$od}, {$max}";
    } else {
        if(!empty($max)) {
            $aSQL = "SELECT * FROM fr_komentar WHERE idk = '{$idk}' ORDER BY datum DESC LIMIT {$od}, {$max}";
        } else {
            $aSQL = "SELECT * FROM fr_komentar WHERE idk = '{$idk}' ORDER BY datum DESC LIMIT {$od}. 20";
        }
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


    if($dp >= 0) {
        $select = "SELECT * FROM fr_komentar WHERE ide = '{$idE}' AND dp = '{$dp}'";
    } else {
        $select = "SELECT * FROM fr_komentar";
    }
    if(!empty($max)) {
        $order = " ORDER BY datum DESC LIMIT {$od}, {$max}";
    } else {
        $order = " ORDER BY datum DESC LIMIT {$od}, 20";
    }


    $aSQL = $select . $order;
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
        $aSQL = "SELECT COUNT(*) FROM fr_komentar WHERE ide = '{$idE}' AND dp = '{$dp}' ORDER BY datum DESC";
    } else {
        $aSQL = "SELECT COUNT(*) FROM fr_komentar ORDER BY datum DESC";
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

    $aSQL = "UPDATE fr_komentar SET komentar = '{$komentar}', tip = '{$tip}' WHERE id={$id}";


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

    $aSQL = "DELETE FROM fr_komentar WHERE id={$id}";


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

    $aSQL = "DELETE FROM fr_evkom WHERE ide='{$idE}' AND dp='{$dp}' ";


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

    $aSQL = "INSERT INTO fr_evkom SET idk = '{$idK}', ide = '{$idE}', dp = '{$dp}'";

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

    $aSQL = "SELECT COUNT(*) count FROM kompanije WHERE folder = '{$folder}'";

    $aQResult = mysqli_query($aDBLink, $aSQL);

    $aRow = mysqli_fetch_array($aQResult);

    $count = $aRow["count"];

    if ($count > 0) {
        return false;
    }

    $ime = urldecode($ime);
    $adresa = urldecode($adresa);
    $webadresa = urldecode($webadresa);
    $opis = urldecode($opis);

    $aSQL = "INSERT INTO kompanije SET imeKompanije = '{$ime}', telefon = '{$telefon}', fax = '{$fax}', email = '{$email}', adresa = '{$adresa}', webadresa = '{$webadresa}', folder = '{$folder}', grad = '{$grad}', delatnost = '{$delatnost}', opis = '{$opis}'";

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

    $grad = array();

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
    $aSQL = "INSERT INTO hr_poruke (ko, kome, poruka, datum) VALUES ('$ko', '$kome', '$poruka', '$datum')";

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

    $aSQL = "SELECT * FROM fr_delatnost ORDER BY naziv";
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

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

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

function checkFRatorAdmin($idc)
{
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);


    if ($idc == '250')
	return true;

    $idc = mysqli_real_escape_string($aDBLink, $idc);

    $aSQL = "SELECT * FROM hr_dogadjaj WHERE pocetak <= CURRENT_DATE AND kraj >= CURRENT_DATE AND fratori LIKE '%;{$idc};%';";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $rowcount = mysqli_num_rows($aQResult);

    if($rowcount !== 0) {
        return true;
    } else {
        $aSQL="SELECT * FROM frator_admin WHERE idClana LIKE '%{$idc}%';";
        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
        $rowcount = mysqli_num_rows($aQResult);
        if($rowcount !== 0) {
            return true;
        } else {
            return false;
        }
    }

}

function getAdmins() {
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM frator_admin";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $idCs = array();
    while ($row = mysqli_fetch_array($aQResult)) {
        $idCs = $row["idClana"];
    }

    if(!empty($idCs)) {
        /* formatiraj id clanova u niz */
        /* ulazni format: 223, 227, 443, 225 (itd. itd.)*/
        $formatted = explode(", ", $idCs);
        return $formatted;
    }

    return $idCs;

}

function addToAdminList($idc) {
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $idc = mysqli_real_escape_string($aDBLink, $idc);

    $aSQL = "SELECT * FROM frator_admin";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    /* sacuvaj postojece id-eve*/
    $idCs = array();
    while ($row = mysqli_fetch_array($aQResult)) {
        $idCs = $row["idClana"];
    }

    $pos = strpos($idCs, $idc);
    if ($pos !== false) {
        /* to znaci da je clan vec dodat */
        return true;
    }

    /* dodaj u string jos njih */
    $newidCs = $idCs . ", " . $idc;

    /* update-uj */
    $aSQL = "UPDATE frator_admin SET idClana = '{$newidCs}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    if ($aQResult)
        return true;

    return false;
}

function deleteFromAdminList($idc) {
    global $databaseHost;
    global $databaseName;
    global $databaseUser;
    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);
    encodmysqli($aDBLink);

    $idc = mysqli_real_escape_string($aDBLink, $idc);

    $aSQL = "SELECT * FROM frator_admin";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    /* sacuvaj postojece id-eve*/
    $idCs = array();
    while ($row = mysqli_fetch_array($aQResult)) {
        $idCs = $row["idClana"];
    }

    $newidCs = $idCs;
    $pattern = '/, ' . $idc . '/';
    $replace = '';
    $newidCs = preg_replace($pattern, $replace, $newidCs);

    /* update-uj */
    $aSQL = "UPDATE frator_admin SET idClana = '{$newidCs}'";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    if ($aQResult)
        return true;

    return false;
}
    ?>