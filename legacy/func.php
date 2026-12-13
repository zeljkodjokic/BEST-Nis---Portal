<?php

include("database.php");

function encod()

{

    mysql_query("SET NAMES utf8");

    mysql_query("SET CHARACTER SET utf8");

    mysql_query("SET COLLATION_CONNECTION='utf8_general_ci'");


}

function encodmysqli($aDBLink)
{
    mysqli_set_charset($aDBLink, "utf8");
}


function sql_failure_handler($query, $error)
{
    return $error;
}


/**
 * @param $username
 * @return bool
 */
function setupAdmin($username)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_admin WHERE user='{$username}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aRow = mysqli_fetch_array($aQResult);

    switch ($aRow["user"]) {
    	case 'blagajnik':
    	    $_SESSION["blagajnik"]["user"] = $aRow["user"];
        	$_SESSION["blagajnik"]["pass"] = $aRow["pass"];
	        $_SESSION["blagajnik"]["id"] = $aRow["id"];
	        break;
    	case 'hr':
        	$_SESSION["hr"]["user"] = $aRow["user"];
        	$_SESSION["hr"]["pass"] = $aRow["pass"];
    	    $_SESSION["hr"]["id"] = $aRow["id"];
    	    break;
    	case 'admin':
            $_SESSION["admin"]["user"] = $aRow["user"];
        	$_SESSION["admin"]["pass"] = $aRow["pass"];
			$_SESSION["admin"]["id"] = $aRow["id"];
			break;
    	default:
    		return false;
    }

    return true;

}


function loginAdmin($username, $password, $save) //koristim za prijavu admina

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    if (get_magic_quotes_gpc()) {

        $username = stripslashes($username);


    }

    $username = mysqli_real_escape_string($aDBLink, $username);


    if (get_magic_quotes_gpc()) {

        $password = stripslashes($password);


    }

    $password = mysqli_real_escape_string($aDBLink, $password);


    $aSQL = "SELECT * FROM hr_admin WHERE user='{$username}' AND pass='{$password}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aRow = mysqli_fetch_array($aQResult);

    switch ($aRow["user"]) {
    	case 'blagajnik':
    	    if ($save == 1) {
            	$expire = time() + 60 * 60 * 24 * 180;
            	setcookie("admin", "blagajnik", $expire);
        	}
    	    $_SESSION["blagajnik"]["user"] = $aRow["user"];
        	$_SESSION["blagajnik"]["pass"] = $aRow["pass"];
	        $_SESSION["blagajnik"]["id"] = $aRow["id"];
	        break;
    	case 'hr':
	        if ($save == 1) {
	            $expire = time() + 60 * 60 * 24 * 180;
    	        setcookie("admin", "hr", $expire);
            }
        	$_SESSION["hr"]["user"] = $aRow["user"];
        	$_SESSION["hr"]["pass"] = $aRow["pass"];
    	    $_SESSION["hr"]["id"] = $aRow["id"];
    	    break;
    	case 'admin':
        	if ($save == 1) {
            	$expire = time() + 60 * 60 * 24 * 180;
            	setcookie("admin", "admin", $expire);
            }
            $_SESSION["admin"]["user"] = $aRow["user"];
        	$_SESSION["admin"]["pass"] = $aRow["pass"];
			$_SESSION["admin"]["id"] = $aRow["id"];
			break;
    	default:
    		return false;
    }

    return true;

}

function loginUser($username, $password, $save) //koristim za prijavu korisnika

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    if ($aDBLink)
        echo "works";
    else
        echo "doesnt work";

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $username = stripslashes($username);


    }

    //$username = mysqli_real_escape_string($aDBLink, $username);

    if (get_magic_quotes_gpc()) {

        $password = stripslashes($password);


    }

    $password = mysqli_real_escape_string($aDBLink, $password);


    $hashedPass=hash('sha512',$password);



    $aSQL = "SELECT * FROM hr_clan WHERE eMail='{$username}' AND lozinka='{$hashedPass}' AND status != 'neaktivan' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    print_r($aQResult);

    $aRow = mysqli_fetch_array($aQResult);

    if (empty($aRow))

        return false;


    /*

                $_SESSION["korisnik"]["user"] = $aRow["eMail"];

                $_SESSION["korisnik"]["pass"] = $aRow["lozinka"];

                $_SESSION["korisnik"]["id"] = $aRow["id"];

				*/

    if ($save == 1) {

        $expire = time() + 60 * 60 * 24 * 180;

        setcookie("korisnik", $aRow["eMail"], $expire);

    }


    $_SESSION["korisnik"]["user"] = $aRow["eMail"];

    $_SESSION["korisnik"]["pass"] = $aRow["lozinka"];

    $_SESSION["korisnik"]["id"] = $aRow["id"];

    $_SESSION["korisnik"]["ime"] = $aRow["ime"] . " " . $aRow["prezime"];

    return true;

}


function nadjiKorisnikaPoEmail($mail)  //podaci o clanu na osnovu ID korisnika

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $id = stripslashes($mail);


    }

    $id = mysqli_real_escape_string($aDBLink, $mail);


    $aSQL = "SELECT * FROM hr_clan WHERE eMail='{$id}'  AND status != 'neaktivan'";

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

        $korisnik1["pass"] = $aRow["lozinka"];

    }

    return $korisnik1;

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

// funckija za poredjenje koja se koristi da sortira punopravne clanove po datumu uclanjenja
function cmp($a, $b)
{
    return ($a["datumUcla"] > $b["datumUcla"]);
}
function cmpAlumni($a, $b)
{
    return ($a["datumUcla"] < $b["datumUcla"]);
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

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'punopravni' ORDER BY  prezime DESC, ime DESC";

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
    usort($korisnik,"cmp");

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'beba' ORDER BY  prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnikBeba=array();
    $i=0;

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $korisnikBeba[$i]["id"] = $aRow["id"];

        $korisnikBeba[$i]["ime"] = $aRow["ime"];

        $korisnikBeba[$i]["prezime"] = $aRow["prezime"];

        $korisnikBeba[$i]["nadimak"] = $aRow["nadimak"];

        $korisnikBeba[$i]["datumRodj"] = $aRow["datumRodj"];

        $korisnikBeba[$i]["datumUcla"] = $aRow["datumUcla"];

        $korisnikBeba[$i]["eMail"] = $aRow["eMail"];

        $korisnikBeba[$i]["brMobil"] = $aRow["brMobil"];

        $korisnikBeba[$i]["fakultet"] = $aRow["fakultet"];

        $korisnikBeba[$i]["status"] = $aRow["status"];

        $korisnikBeba[$i]["tim"] = $aRow["tim"];

        $korisnikBeba[$i]["slika"] = $aRow["slika"];

        $korisnikBeba[$i]["napomena"] = $aRow["napomena"];

        $i++;

    }
    usort($korisnikBeba,"cmp");
    $korisnik=array_merge($korisnik,$korisnikBeba);

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'observer' ORDER BY  prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnikObzerver=array();
    $i=0;

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $korisnikObzerver[$i]["id"] = $aRow["id"];

        $korisnikObzerver[$i]["ime"] = $aRow["ime"];

        $korisnikObzerver[$i]["prezime"] = $aRow["prezime"];

        $korisnikObzerver[$i]["nadimak"] = $aRow["nadimak"];

        $korisnikObzerver[$i]["datumRodj"] = $aRow["datumRodj"];

        $korisnikObzerver[$i]["datumUcla"] = $aRow["datumUcla"];

        $korisnikObzerver[$i]["eMail"] = $aRow["eMail"];

        $korisnikObzerver[$i]["brMobil"] = $aRow["brMobil"];

        $korisnikObzerver[$i]["fakultet"] = $aRow["fakultet"];

        $korisnikObzerver[$i]["status"] = $aRow["status"];

        $korisnikObzerver[$i]["tim"] = $aRow["tim"];

        $korisnikObzerver[$i]["slika"] = $aRow["slika"];

        $korisnikObzerver[$i]["napomena"] = $aRow["napomena"];

        $i++;

    }
    usort($korisnikObzerver,"cmp");
    $korisnik=array_merge($korisnik,$korisnikObzerver);

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'alumni' ORDER BY  prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnikAlumni=array();
    $i=0;

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $korisnikAlumni[$i]["id"] = $aRow["id"];

        $korisnikAlumni[$i]["ime"] = $aRow["ime"];

        $korisnikAlumni[$i]["prezime"] = $aRow["prezime"];

        $korisnikAlumni[$i]["nadimak"] = $aRow["nadimak"];

        $korisnikAlumni[$i]["datumRodj"] = $aRow["datumRodj"];

        $korisnikAlumni[$i]["datumUcla"] = $aRow["datumUcla"];

        $korisnikAlumni[$i]["eMail"] = $aRow["eMail"];

        $korisnikAlumni[$i]["brMobil"] = $aRow["brMobil"];

        $korisnikAlumni[$i]["fakultet"] = $aRow["fakultet"];

        $korisnikAlumni[$i]["status"] = $aRow["status"];

        $korisnikAlumni[$i]["tim"] = $aRow["tim"];

        $korisnikAlumni[$i]["slika"] = $aRow["slika"];

        $korisnikAlumni[$i]["napomena"] = $aRow["napomena"];

        $i++;

    }
    usort($korisnikAlumni,"cmpAlumni");
    $korisnik=array_merge($korisnik,$korisnikAlumni);

    if ($uslov == 1) {

        $aSQL = "SELECT * FROM hr_clan WHERE status = 'neaktivan' ORDER BY  prezime, ime ";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $korisnikNeaktivni=array();
        $i=0;

        while ($aRow = mysqli_fetch_array($aQResult)) {


            $korisnikNeaktivni[$i]["id"] = $aRow["id"];

            $korisnikNeaktivni[$i]["ime"] = $aRow["ime"];

            $korisnikNeaktivni[$i]["prezime"] = $aRow["prezime"];

            $korisnikNeaktivni[$i]["nadimak"] = $aRow["nadimak"];

            $korisnikNeaktivni[$i]["datumRodj"] = $aRow["datumRodj"];

            $korisnikNeaktivni[$i]["datumUcla"] = $aRow["datumUcla"];

            $korisnikNeaktivni[$i]["eMail"] = $aRow["eMail"];

            $korisnikNeaktivni[$i]["brMobil"] = $aRow["brMobil"];

            $korisnikNeaktivni[$i]["fakultet"] = $aRow["fakultet"];

            $korisnikNeaktivni[$i]["status"] = $aRow["status"];

            $korisnikNeaktivni[$i]["tim"] = $aRow["tim"];

            $korisnikNeaktivni[$i]["slika"] = $aRow["slika"];

            $korisnikNeaktivni[$i]["napomena"] = $aRow["napomena"];

            $i++;

        }
        usort($korisnikNeaktivni,"cmp");
        $korisnik=array_merge($korisnik,$korisnikNeaktivni);

    }


    return $korisnik;


}


function sviAktivniKorisnici()  // svi clanovi u bazi


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_clan WHERE status != 'alumni'  AND status != 'neaktivan' ORDER BY status DESC, prezime, ime";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["nadimak"] = $aRow["nadimak"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["slika"] = $aRow["slika"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $korisnik;
}


function nadjiBebe($idRod)  // nalazi bebe za zadati ID roditelja


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idRod = stripslashes($idRod);


    }

    $idRod = mysqli_real_escape_string($aDBLink, $idRod);


    $aSQL = "SELECT * FROM hr_mapdodnos WHERE idRod='{$idRod}' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


    $bebaID = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $bebaID[$aRow["id"]]["id"] = $aRow["idBebe"];


    }


    $bebe = array();

    $redBr = 1;

    foreach ($bebaID as $key => $value) {


        $aSQL = "SELECT * FROM hr_clan WHERE id='{$value["id"]}' ";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


        while ($aRow = mysqli_fetch_array($aQResult)) {

            $bebe[$aRow["id"]]["id"] = $aRow["id"];


            $bebe[$aRow["id"]]["ime"] = $aRow["ime"];

            $bebe[$aRow["id"]]["prezime"] = $aRow["prezime"];

            $bebe[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

            $bebe[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

            $bebe[$aRow["id"]]["eMail"] = $aRow["eMail"];

            $bebe[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

            $bebe[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

            $bebe[$aRow["id"]]["status"] = $aRow["status"];

            $bebe[$aRow["id"]]["tim"] = $aRow["tim"];

            $bebe[$aRow["id"]]["napomena"] = $aRow["napomena"];

            $bebe[$aRow["id"]]["redBr"] = $redBr;

            $redBr++;


        }


    }


    return $bebe;

}

function deletebebe($IdRod)  // brise sve bebe za zadati ID roditelja

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);


    $aSQL = "DELETE FROM hr_mapdodnos WHERE idRod='$IdRod'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }

}

function dodajMasPad($idRod, $idBebe, $datum, $napomena)
{  // dodaje vezu izmedju bebe i roditelja


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idRod = stripslashes($idRod);

        $idBebe = stripslashes($idBebe);

        $datum = stripslashes($datum);

        $napomena = stripslashes($napomena);


    } else {

        $idRod = mysqli_real_escape_string($aDBLink, $idRod);

        $idBebe = mysqli_real_escape_string($aDBLink, $idBebe);

        $datum = mysqli_real_escape_string($aDBLink, $datum);

        $napomena = mysqli_real_escape_string($aDBLink, $napomena);


    }

    $aSQL = "INSERT INTO hr_mapdodnos ( idRod, idBebe, datum, ";

    $aSQL .= "napomena ) values ( '{$idRod}',  '{$idBebe}', ";

    $aSQL .= "'{$datum}',  '{$napomena}' )";


    if ($idRod == NULL) {
        return -1;
    }

    if ($idBebe == NULL) {
        return -1;
    }

    if ($datum == NULL) {
        return -1;
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);


    return $aResult;

}

function sveBebe() // nalazi sve bebe u bazi podataka


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_clan WHERE status='beba' ORDER BY  prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }
    usort($korisnik,"cmp");

    return $korisnik;
}

function podaciOMasPadOdnosu($idRod, $idBebe) //nalazi podatke o master padawan odnosu za zadatog rofditelja i sve bebe


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idRod = stripslashes($idRod);

        $idBebe = stripslashes($idBebe);

    }

    $idRod = mysqli_real_escape_string($aDBLink, $idRod);

    $idBebe = mysqli_real_escape_string($aDBLink, $idBebe);


    $aSQL = "SELECT * FROM hr_mapdodnos WHERE idRod='{$idRod}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $odnos = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $odnos[$aRow["id"]]["id"] = $aRow["id"];


        $odnos[$aRow["id"]]["idRod"] = $aRow["idRod"];

        $odnos[$aRow["id"]]["idBebe"] = $aRow["idBebe"];


        $godina = substr($aRow["datum"], 0, 4);

        $mesec = substr($aRow["datum"], 5, 2);

        $dan = substr($aRow["datum"], 8, 2);


        $odnos[$aRow["id"]]["dan"] = $dan;

        $odnos[$aRow["id"]]["mesec"] = $mesec;

        $odnos[$aRow["id"]]["godina"] = $godina;

        $odnos[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $odnos;

}

function nadjiodnosPoIDBebe($idBebe)  //podaci o odnosu na osnovu ID bebe


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idBebe = stripslashes($idBebe);


    }

    $idBebe = mysqli_real_escape_string($aDBLink, $idBebe);


    $aSQL = "SELECT * FROM hr_mapdodnos WHERE idBebe='{$idBebe}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


    $odnos = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $odnos["id"] = $aRow["id"];


        $odnos["idRod"] = $aRow["idRod"];

        $odnos["idBebe"] = $aRow["idBebe"];


        $godina = substr($aRow["datum"], 0, 4);

        $mesec = substr($aRow["datum"], 5, 2);

        $dan = substr($aRow["datum"], 8, 2);


        $odnos["dan"] = $dan;

        $odnos["mesec"] = $mesec;

        $odnos["godina"] = $godina;

        $odnos["napomena"] = $aRow["napomena"];

    }

    return $odnos;
}

function sviMasteri() // nalazi sve mastere u bazi podataka


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_clan WHERE status = 'punopravni' ORDER BY  prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $korisnik;


}

function deleteroditelj($IdBebe)  // brise roditelja za zadati ID bebe

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $aSQL = "DELETE FROM hr_mapdodnos WHERE idBebe='$IdBebe'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }
}

function dodajProjekat($naziv, $organizator, $datump, $datumk, $mesto, $opis, $napomena, $odgovoran, $fratori)
{  // dodaje projekat


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $naziv = stripslashes($naziv);

        $organizator = stripslashes($organizator);

        $datump = stripslashes($datump);

        $datumk = stripslashes($datumk);

        $mesto = stripslashes($mesto);

        $opis = stripslashes($opis);

        $napomena = stripslashes($napomena);

        $odgovoran = stripslashes($odgovoran);

        $fratori = stripslashes($fratori);


    } else {

        $naziv = mysqli_real_escape_string($aDBLink, $naziv);

        $organizator = mysqli_real_escape_string($aDBLink, $organizator);

        $datump = mysqli_real_escape_string($aDBLink, $datump);

        $datumk = mysqli_real_escape_string($aDBLink, $datumk);

        $mesto = mysqli_real_escape_string($aDBLink, $mesto);

        $opis = mysqli_real_escape_string($aDBLink, $opis);

        $napomena = mysqli_real_escape_string($aDBLink, $napomena);

        $odgovoran = mysqli_real_escape_string($aDBLink, $odgovoran);

        $fratori = mysqli_real_escape_string($aDBLink, $fratori);

    }


    $aSQL = "INSERT INTO hr_projekat ( naziv, organizator, pocetak, ";

    $aSQL .= "kraj, mesto, opis, napomena, odgovoran, fratori ) values ( '{$naziv}',  '{$organizator}', ";

    $aSQL .= " '{$datump}',  '{$datumk}',  '{$mesto}',  '{$opis}',  '{$napomena}', '{$odgovoran}', '{$fratori}' )";


    if ($naziv == NULL) {
        return -1;
    }
    if ($organizator == NULL) {
        return -1;
    }
    if ($datump == NULL) {
        return -1;
    }
    if ($datumk == NULL) {
        return -1;
    }

    if ($mesto == NULL) {
        return -1;
    }
    if ($opis == NULL) {
        return -1;
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);


    return $aResult;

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

        $projekat["fratori"] = $aRow["fratori"];

        $projekat["odgovorni"] = $aRow["odgovoran"];


        $godinap = substr($aRow["pocetak"], 0, 4);

        $mesecp = substr($aRow["pocetak"], 5, 2);

        $danp = substr($aRow["pocetak"], 8, 2);


        $projekat["datump"] = $danp . "-" . $mesecp . "-" . $godinap;


        $godinak = substr($aRow["kraj"], 0, 4);

        $meseck = substr($aRow["kraj"], 5, 2);

        $dank = substr($aRow["kraj"], 8, 2);


        $projekat["datumk"] = $dank . "-" . $meseck . "-" . $godinak;


    }

    return $projekat;

}

function dodajClanProj($idClana, $idDog, $uloga, $napomena, $opis)
{  // dodaje vezu izmedju bebe i roditelja


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idClana = stripslashes($idClana);

        $idDog = stripslashes($idDog);

        $uloga = stripslashes($uloga);

        $napomena = stripslashes($napomena);

        $opis = stripslashes($opis);


    } else {

        $idClana = mysqli_real_escape_string($aDBLink, $idClana);

        $idDog = mysqli_real_escape_string($aDBLink, $idDog);

        $uloga = mysqli_real_escape_string($aDBLink, $uloga);

        $napomena = mysqli_real_escape_string($aDBLink, $napomena);

        $opis = mysqli_real_escape_string($aDBLink, $opis);


    }

    $aSQL = "INSERT INTO hr_clanprojveza ( idClana, idProjek, uloga, ";

    $aSQL .= "napomena, opis ) values ( '{$idClana}',  '{$idDog}', ";

    $aSQL .= " '{$uloga}',  '{$napomena}', '{$opis}' )";


    if ($idClana == NULL) {
        return -1;
    }
    if ($idDog == NULL) {
        return -1;
    }
    if ($uloga == NULL) {
        return -1;
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);


    return $aResult;

}

//$fratori sluzi i za PRatore
function dodajDogadjaj($naziv, $organizator, $datump, $datumk, $mesto, $opis, $napomena, $odgovorni, $fratori)

{  // dodaje dogadja   

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $naziv = stripslashes($naziv);

        $organizator = stripslashes($organizator);

        $datump = stripslashes($datump);

        $datumk = stripslashes($datumk);

        $mesto = stripslashes($mesto);

        $opis = stripslashes($opis);

        $napomena = stripslashes($napomena);

        $odgovorni = stripslashes($odgovorni);

        $fratori = stripcslashes($fratori);


    } else {

        $naziv = mysqli_real_escape_string($aDBLink, $naziv);

        $organizator = mysqli_real_escape_string($aDBLink, $organizator);

        $datump = mysqli_real_escape_string($aDBLink, $datump);

        $datumk = mysqli_real_escape_string($aDBLink, $datumk);

        $mesto = mysqli_real_escape_string($aDBLink, $mesto);

        $opis = mysqli_real_escape_string($aDBLink, $opis);

        $napomena = mysqli_real_escape_string($aDBLink, $napomena);

        $odgovorni = mysqli_real_escape_string($aDBLink, $odgovorni);

        $fratori = mysqli_real_escape_string($aDBLink, $fratori);

    }


    $aSQL = "INSERT INTO hr_dogadjaj ( naziv, organizator, pocetak, ";

    $aSQL .= "kraj, mesto, opis, napomena, odgovoran, fratori ) values ( '{$naziv}',  '{$organizator}', ";

    $aSQL .= " '{$datump}',  '{$datumk}',  '{$mesto}',  '{$opis}',  '{$napomena}', '{$odgovorni}', '{$fratori}')";

    if ($naziv == NULL)
        return -1;
    if ($organizator == NULL)
        return -1;
    if ($datump == NULL)
        return -1;
    if ($datumk == NULL)
        return -1;
    if ($mesto == NULL)
        return -1;
    /*if ($opis == NULL) {
        return -1;
    }*/
    //ljudi mozda ne dodaju opis. On u svakom slucaju daje NULL za string ""
    if ($opis == NULL)
        $opis = "Nije dodat opis";


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));
    $aResult = mysqli_insert_id($aDBLink);
    return $aResult;

}

function dodajDogadjajNew($naziv, $organizator, $datump, $datumk, $mesto, $opis, $odgovoran)
{  // dodaje projekat


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $naziv = stripslashes($naziv);

        $organizator = stripslashes($organizator);

        $datump = stripslashes($datump);

        $datumk = stripslashes($datumk);

        $mesto = stripslashes($mesto);

        $opis = stripslashes($opis);

        $odgovoran = stripslashes($odgovoran);


    } else {

        $naziv = mysqli_real_escape_string($aDBLink, $naziv);

        $organizator = mysqli_real_escape_string($aDBLink, $organizator);

        $datump = mysqli_real_escape_string($aDBLink, $datump);

        $datumk = mysqli_real_escape_string($aDBLink, $datumk);

        $mesto = mysqli_real_escape_string($aDBLink, $mesto);

        $opis = mysqli_real_escape_string($aDBLink, $opis);

        $odgovoran = mysqli_real_escape_string($aDBLink, $odgovoran);


    }


    $aSQL = "INSERT INTO hr_dogadjaj ( naziv, organizator, pocetak, ";

    $aSQL .= "kraj, mesto, opis, odgovoran ) values ( '{$naziv}',  '{$organizator}', ";

    $aSQL .= " '{$datump}',  '{$datumk}',  '{$mesto}',  '{$opis}',  '{$odgovoran}' )";


    if ($naziv == NULL) {
        return -1;
    }
    if ($organizator == NULL) {
        return -1;
    }
    if ($datump == NULL) {
        return -1;
    }
    if ($datumk == NULL) {
        return -1;
    }

    if ($mesto == NULL) {
        return -1;
    }
    if ($opis == NULL) {
        return -1;
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);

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
        //var_dump($aRow["pocetak"]);
        //var_dump($aRow["kraj"]);

        $godinap = substr($aRow["pocetak"], 0, 4);

        $mesecp = substr($aRow["pocetak"], 5, 2);

        $danp = substr($aRow["pocetak"], 8, 2);


        $dogadjaj["datumPocetak"] = $danp . "-" . $mesecp . "-" . $godinap;


        $godinak = substr($aRow["kraj"], 0, 4);

        $meseck = substr($aRow["kraj"], 5, 2);

        $dank = substr($aRow["kraj"], 8, 2);


        $dogadjaj["datumKraj"] = $dank . "-" . $meseck . "-" . $godinak;


        $dogadjaj["mesto"] = $aRow["mesto"];

        $dogadjaj["opis"] = $aRow["opis"];

        $dogadjaj["napomena"] = $aRow["napomena"];

        $dogadjaj["odgovorni"] = $aRow["odgovoran"]; //niz id-eva svih odgovrnih

        $dogadjaj["fratori"] = $aRow["fratori"];


    }

    return $dogadjaj;

}

function dodajClanDog($idClana, $idDog, $uloga, $napomena, $opis)
{  // dodaje vezu izmedju bebe i roditelja


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idClana = stripslashes($idClana);

        $idDog = stripslashes($idDog);

        $uloga = stripslashes($uloga);

        $napomena = stripslashes($napomena);

        $opis = stripslashes($opis);


    } else {

        $idClana = mysqli_real_escape_string($aDBLink, $idClana);

        $idDog = mysqli_real_escape_string($aDBLink, $idDog);

        $uloga = mysqli_real_escape_string($aDBLink, $uloga);

        $napomena = mysqli_real_escape_string($aDBLink, $napomena);

        $opis = mysqli_real_escape_string($aDBLink, $opis);


    }

    $aSQL = "INSERT INTO hr_clandogveza ( idClana, idDogadj, uloga, ";

    $aSQL .= "napomena, opis ) values ( '{$idClana}',  '{$idDog}', ";

    $aSQL .= " '{$uloga}',  '{$napomena}', '{$opis}' )";


    if ($idClana == NULL) {
        return -1;
    }
    if ($idDog == NULL) {
        return -1;
    }
    if ($uloga == NULL) {
        return -1;
    }


    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);


    return $aResult;

}

function sviProjekti()  // svi projekti u bazi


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

        $projekat[$aRow["id"]]["odgovorni"] = $aRow["odgovoran"];

        $projekat[$aRow["id"]]["fratori"] = $aRow["fratori"];

    }

    return $projekat;

}


function sviProjektiZaDatum($datumP, $datumK)  // svi projekti u bazi


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_projekat WHERE kraj <= '$datumK' AND kraj >= '$datumP' ";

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


    $aSQL = "SELECT * FROM hr_dogadjaj ORDER BY kraj DESC";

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

        $dogadjaj[$aRow["id"]]["odgovorni"] = $aRow["odgovoran"];

        $dogadjaj[$aRow["id"]]["fratori"] = $aRow["fratori"];

    }

    return $dogadjaj;
}


function sviDogadjajiZaDatum($datumP, $datumK)  // svi dogadjaji u bazi

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_dogadjaj WHERE kraj <= '$datumK' AND kraj >= '$datumP' ";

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


function sviUcesniciProjekta($id)  // id-ovi clanova koji ucestvuju na projektu 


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


    $aSQL = "SELECT * FROM hr_clanprojveza WHERE idProjek='{$id}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $veza = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $veza[$aRow["id"]]["id"] = $aRow["id"];

        $veza[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $veza[$aRow["id"]]["uloga"] = $aRow["uloga"];

        $veza[$aRow["id"]]["napomena"] = $aRow["napomena"];

        $veza[$aRow["id"]]["opis"] = $aRow["opis"];


    }

    return $veza;

}


function sviUcesniciDogadjaja($id)  // id-ovi clanova koji ucestvuju na dogadjaju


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


    $aSQL = "SELECT * FROM hr_clandogveza WHERE idDogadj='{$id}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $veza = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $veza[$aRow["id"]]["id"] = $aRow["id"];

        $veza[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $veza[$aRow["id"]]["uloga"] = $aRow["uloga"];

        $veza[$aRow["id"]]["napomena"] = $aRow["napomena"];

        $veza[$aRow["id"]]["opis"] = $aRow["opis"];


    }

    return $veza;
}

function izmeniProjekat($id, $naziv, $organizator, $datump, $datumk, $mesto, $opis, $odgovoran, $fratori)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_projekat set naziv='$naziv',organizator='$organizator',pocetak='$datump',kraj='$datumk',mesto='$mesto',opis='$opis',odgovoran='$odgovoran', fratori='$fratori' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}

function izmeniDogadjaj($id, $naziv, $organizator, $datump, $datumk, $mesto, $opis, $odgovoran, $fratori)

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_dogadjaj set naziv='$naziv',organizator='$organizator', pocetak='$datump',kraj='$datumk',mesto='$mesto',opis='$opis',odgovoran='$odgovoran', fratori='$fratori' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}

function nadjiPodatkeUcesnikaProjekta($idC, $idP)  //podaci o radu na projektu odredjenog ucesnika na osnovu njegovog id-a i id-a projekta


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idC = stripslashes($idC);

        $idP = stripslashes($idP);


    }

    $idC = mysqli_real_escape_string($aDBLink, $idC);

    $idP = mysqli_real_escape_string($aDBLink, $idP);

    $aSQL = "SELECT * FROM hr_clanprojveza WHERE idClana='{$idC}' AND idProjek='{$idP}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $podaci = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $podaci["id"] = $aRow["id"];

        $podaci["uloga"] = $aRow["uloga"];

        $podaci["napomena"] = $aRow["napomena"];


    }

    return $podaci;
}


function nadjiPodatkeUcesnikaDogadjaja($idC, $idP)  //podaci o dogadjaju odredjenog ucesnika na osnovu njegovog id-a i id-a dogadjaja


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $idC = stripslashes($idC);

        $idP = stripslashes($idP);


    }

    $idC = mysqli_real_escape_string($aDBLink, $idC);

    $idP = mysqli_real_escape_string($aDBLink, $idP);

    $aSQL = "SELECT * FROM hr_clandogveza WHERE idClana='{$idC}' AND idDogadj='{$idP}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $podaci = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $podaci["id"] = $aRow["id"];

        $podaci["uloga"] = $aRow["uloga"];

        $podaci["napomena"] = $aRow["napomena"];


    }

    return $podaci;

}

function obrisiUcesnikaProjekta($IdC, $IdP)  // brise vezu izmedju ucesnika i projekta na osnovu njihovih id-jeva

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $aSQL = "DELETE FROM hr_clanprojveza WHERE idClana='$IdC' AND idProjek='$IdP'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }

}


function obrisiUcesnikaDogadjaja($IdC, $IdD)  // brise vezu izmedju ucesnika i dogadjaja na osnovu njihovih id-jeva

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);


    $aSQL = "DELETE FROM hr_clandogveza WHERE idClana='$IdC' AND idDogadj='$IdD'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }

}

function proveraUnosaDodajClan($mail)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $aSQL = "SELECT COUNT(*) br FROM hr_clan WHERE eMail = '$mail' ";

    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $row = mysqli_fetch_array($rezultat);

        if ($row["br"] > 0)

            return false;

        else

            return true;

    }

}


function DodajClan($ime, $prezime, $nadimak, $email, $brMob, $fakultet, $tim, $status, $datumR, $datumC, $slika, $napomena)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $lozinka=hash('sha512',$email);

    $aSQL = "INSERT INTO hr_clan (lozinka, ime, prezime, nadimak, eMail, brMobil, ";

    $aSQL .= "fakultet, status, tim, datumRodj, datumUcla, slika, napomena) ";

    $aSQL .= "VALUES ('$lozinka', '$ime', '$prezime', '$nadimak', '$email', '$brMob', '$fakultet', ";

    $aSQL .= "'$status', '$tim', '$datumR', '$datumC', '$slika', '$napomena')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }


    return $aResult;

}


function getClanId($email)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);


    $aSQL = "SELECT id FROM hr_clan WHERE eMail = '$email' "; //popravljen typo - Duka

    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $id = mysqli_fetch_array($rezultat);

        return $id;

    }

}

function updatePhoneAndEmail($id, $email, $brMob)
{

}


function updateClan($id, $ime, $prezime, $nadimak, $email, $brMob, $fakultet, $tim, $status, $datumR, $datumC, $slika, $napomena)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "UPDATE hr_clan SET ime = '$ime', prezime = '$prezime', nadimak='$nadimak', eMail = '$email', brMobil = '$brMob', ";

    $aSQL .= "fakultet = '$fakultet', status = '$status', tim = '$tim', datumRodj = '$datumR', datumUcla = '$datumC', slika = '$slika', napomena = '$napomena' WHERE id=$id";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }

    return $aResult;

}


function parseDate($datum)

{

    $niz = array();

    $niz[0] = strtok($datum, '-');

    $niz[1] = strtok('-');

    $niz[2] = strtok('-');

    return $niz;

}

function dodajIzvestaj($idKO, $idOKOME, $tip, $program_ocena, $odnos_ocena, $kom_ocena, $vodjstvo_ocena, $prez_savet_ocena, $tip_pomoc_ocena, $org_briz_ocena, $zadatak_opis,

                       $zadatak_ocena, $odnos_plus_opis, $promena_opis)

{

    $datum = date('Y-n-j');


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "INSERT INTO hr_izvestaj (idKoPise, idOKome, tip, datum, program_ocena,";

    $aSQL .= "odnos_ocena, kom_ocena, vodjstvo_ocena, prez_savet_ocena, tip_pomoc_ocena, ";

    $aSQL .= "org_briz_ocena, zadatak_opis, zadatak_ocena, odnos_plus_opis, promena_opis) ";

    $aSQL .= "VALUES ('$idKO', '$idOKOME', '$tip', '$datum', '$program_ocena', '$odnos_ocena',";

    $aSQL .= "'$kom_ocena', '$vodjstvo_ocena', '$prez_savet_ocena', '$tip_pomoc_ocena', '$org_briz_ocena', ";

    $aSQL .= "'$zadatak_opis', '$zadatak_ocena', '$odnos_plus_opis', '$promena_opis')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }

    return $aResult;

}


function jeRoditelj($id)

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $aSQL = "SELECT COUNT(*) FROM hr_mapdodnos WHERE idRod = $id";

    $rezultat = mysqli_query($aDBLink, $aSQL);


    if ($rezultat) {


        $test = mysqli_fetch_array($rezultat);


        if ($test[0] != 0)

            return 1;

        else

            return 0;

    }

}

function ulogeUprojektu($id) //nalazi sve uloge i napomene clana na svim njegovim projektima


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


    $aSQL = "SELECT * FROM hr_clanprojveza WHERE idClana='{$id}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $odnos = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $odnos[$aRow["id"]]["id"] = $aRow["id"];


        $odnos[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $odnos[$aRow["id"]]["idProjek"] = $aRow["idProjek"];

        $odnos[$aRow["id"]]["uloga"] = $aRow["uloga"];

        $odnos[$aRow["id"]]["napomena"] = $aRow["napomena"];

        $odnos[$aRow["id"]]["opis"] = $aRow["opis"];


    }

    return $odnos;
}

function ulogeUdogadjaju($id) //nalazi sve uloge i napomene clana na svim njegovim dagadjajima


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

    $aSQL = "SELECT * FROM hr_clandogveza WHERE idClana='{$id}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $odnos = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $odnos[$aRow["id"]]["id"] = $aRow["id"];


        $odnos[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $odnos[$aRow["id"]]["idDogadj"] = $aRow["idDogadj"];

        $odnos[$aRow["id"]]["uloga"] = $aRow["uloga"];

        $odnos[$aRow["id"]]["napomena"] = $aRow["napomena"];

        $odnos[$aRow["id"]]["opis"] = $aRow["opis"];


    }

    return $odnos;
}

function proveriSifru($username, $password) //proveri sifru

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    if (get_magic_quotes_gpc()) {

        $username = stripslashes($username);


    }

    $username = mysqli_real_escape_string($aDBLink, $username);


    if (get_magic_quotes_gpc()) {

        $password = stripslashes($password);


    }

    $password = mysqli_real_escape_string($aDBLink, $password);


    $aSQL = "SELECT * FROM hr_clan WHERE eMail='{$username}' AND lozinka='{$password}'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aRow = mysqli_fetch_array($aQResult);

    if (empty($aRow)) {
        return false;
    }


    return true;

}

function izmeniLozinku($id, $lozinka)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_clan set lozinka='$lozinka' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);


    mysqli_select_db($databaseName, $aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}

function rodjendani($datum)  // nalzi clanove koji su rodjeni $datuma


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_clan WHERE datumRodj LIKE '%-$datum' AND not status = 'neaktivan'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $korisnik;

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


// aki i boza

function sviClanovi()  // svi clanovi u bazi osim obzervera

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_clan WHERE status != 'neaktivan' ORDER BY ime, prezime";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        if ($aRow["status"] != "observer") {

            $korisnik[$aRow["id"]]["id"] = $aRow["id"];


            $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

            $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

            $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

            $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

            $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

            $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

            $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

            $korisnik[$aRow["id"]]["status"] = $aRow["status"];

            $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

            $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

        }

    }



    return $korisnik;
}


// aki i boza

function  nadjiIzvestaje($id, $datum, $pom) // vraca niz u specijalnom formatu, sadrzi ko pise, o kome i datum

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $niz = array();

    if ($pom) {

        $aSQL = "SELECT id, idKoPise, idOKome, datum ,tip, program_ocena,";

        $aSQL .= "odnos_ocena, kom_ocena, vodjstvo_ocena, prez_savet_ocena, tip_pomoc_ocena, ";

        $aSQL .= "org_briz_ocena, zadatak_opis, zadatak_ocena, odnos_plus_opis, promena_opis ";

        $aSQL .= "FROM hr_izvestaj WHERE datum >= '$datum' and idKoPise='$id'";

    } else {

        $aSQL = "SELECT id, idKoPise, idOKome, datum ,tip, program_ocena,";

        $aSQL .= "odnos_ocena, kom_ocena, vodjstvo_ocena, prez_savet_ocena, tip_pomoc_ocena, ";

        $aSQL .= "org_briz_ocena, zadatak_opis, zadatak_ocena, odnos_plus_opis, promena_opis ";

        $aSQL .= "FROM hr_izvestaj WHERE datum >= '$datum' and idOKome='$id'";

    }

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        $datum = parseDate($aRow["datum"]);

        $niz[$aRow["id"]]["tip"] = $aRow["tip"];

        $niz[$aRow["id"]]["program_ocena"] = $aRow["program_ocena"];

        $niz[$aRow["id"]]["odnos_ocena"] = $aRow["odnos_ocena"];

        $niz[$aRow["id"]]["kom_ocena"] = $aRow["kom_ocena"];

        $niz[$aRow["id"]]["vodjstvo_ocena"] = $aRow["vodjstvo_ocena"];

        $niz[$aRow["id"]]["prez_savet_ocena"] = $aRow["prez_savet_ocena"];

        $niz[$aRow["id"]]["tip_pomoc_ocena"] = $aRow["tip_pomoc_ocena"];

        $niz[$aRow["id"]]["org_briz_ocena"] = $aRow["org_briz_ocena"];

        $niz[$aRow["id"]]["zadatak_opis"] = $aRow["zadatak_opis"];

        $niz[$aRow["id"]]["zadatak_ocena"] = $aRow["zadatak_ocena"];

        $niz[$aRow["id"]]["odnos_plus_opis"] = $aRow["odnos_plus_opis"];

        $niz[$aRow["id"]]["promena_opis"] = $aRow["promena_opis"];

        $niz[$aRow["id"]]["datum"] = $datum[2] . '/' . $datum[1] . '/' . $datum[0];


        $aSQL = "SELECT ime, prezime FROM hr_clan WHERE id='" . $aRow["idKoPise"] . "'";

        $aQResult1 = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $aClan = mysqli_fetch_array($aQResult1);

        $niz[$aRow["id"]]["ko"] = $aClan["ime"] . " " . $aClan["prezime"];


        $aSQL = "SELECT ime, prezime FROM hr_clan WHERE id='" . $aRow["idOKome"] . "'";

        $aQResult1 = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $aClan = mysqli_fetch_array($aQResult1);

        $niz[$aRow["id"]]["oKome"] = $aClan["ime"] . " " . $aClan["prezime"];


    }

    return $niz;

}


function nadjiKorisnikaIme($ime)  //podaci o clanu na osnovu imena i prezimena


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $ime = stripslashes($ime);


    }

    $ime = mysqli_real_escape_string($aDBLink, $ime);


    $aSQL = "SELECT * FROM hr_clan WHERE ime LIKE'{$ime}%' OR prezime LIKE'{$ime}%' OR nadimak LIKE'{$ime}%' AND status != 'neaktivan' order by  status DESC, prezime, ime ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {


        if ($aRow["status"] != "neaktivan") {
            $korisnik[$aRow["id"]]["id"] = $aRow["id"];


            $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

            $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

            $korisnik[$aRow["id"]]["nadimak"] = $aRow["nadimak"];

            $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

            $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

            $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

            $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

            $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

            $korisnik[$aRow["id"]]["status"] = $aRow["status"];

            $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

            $korisnik[$aRow["id"]]["slika"] = $aRow["slika"];

            $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

        }

    }

    return $korisnik;

}

function nadjiKorisnikaEmail($email)  //podaci o clanu na osnovu email-a


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $email = stripslashes($email);


    }

    $email = mysqli_real_escape_string($aDBLink, $email);


    $aSQL = "SELECT * FROM hr_clan WHERE eMail LIKE '%{$email}%' AND status != 'neaktivan' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["nadimak"] = $aRow["nadimak"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["slika"] = $aRow["slika"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $korisnik;

}

function nadjiKorisnikaBrTel($brTel)  //podaci o clanu na osnovu email-a


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    if (get_magic_quotes_gpc()) {

        $brTel = stripslashes($brTel);


    }

    $brTel = mysqli_real_escape_string($aDBLink, $brTel);


    $aSQL = "SELECT id, lozinka, ime, prezime, nadimak, datumRodj, datumUcla, fakultet,  eMail, brM as brMobil, status, tim, slika, napomena FROM (SELECT id, lozinka, ime, prezime, nadimak, datumRodj, datumUcla, fakultet,  eMail, napomena, REPLACE(brMobil,' ','') as brM, status, tim, slika FROM hr_clan) cl WHERE cl.brM LIKE '%{$brTel}%'  AND cl.status != 'neaktivan' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $korisnik = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $korisnik[$aRow["id"]]["id"] = $aRow["id"];


        $korisnik[$aRow["id"]]["ime"] = $aRow["ime"];

        $korisnik[$aRow["id"]]["prezime"] = $aRow["prezime"];

        $korisnik[$aRow["id"]]["nadimak"] = $aRow["nadimak"];

        $korisnik[$aRow["id"]]["datumRodj"] = $aRow["datumRodj"];

        $korisnik[$aRow["id"]]["datumUcla"] = $aRow["datumUcla"];

        $korisnik[$aRow["id"]]["eMail"] = $aRow["eMail"];

        $korisnik[$aRow["id"]]["brMobil"] = $aRow["brMobil"];

        $korisnik[$aRow["id"]]["fakultet"] = $aRow["fakultet"];

        $korisnik[$aRow["id"]]["status"] = $aRow["status"];

        $korisnik[$aRow["id"]]["tim"] = $aRow["tim"];

        $korisnik[$aRow["id"]]["slika"] = $aRow["slika"];

        $korisnik[$aRow["id"]]["napomena"] = $aRow["napomena"];

    }

    return $korisnik;

}

function daoClanarinu($idClana, $datum) //platio clanarinu

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $aSQL = "SELECT * FROM hr_clanarina WHERE idClana='{$idClana}' AND datumKraj >= '$datum' AND datum <= '$datum' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aRow = mysqli_fetch_array($aQResult);

    if (empty($aRow))

        return false;

    return true;

}

function dodajClanarinu($idClana, $datumP, $datumK, $iznos)
{  // dodaje clanarinu


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "INSERT INTO hr_clanarina ( idClana, datum, datumKraj, iznos)";

    $aSQL .= " values ( '{$idClana}',  '{$datumP}', '{$datumK}', '{$iznos}') ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aResult = mysqli_insert_id($aDBLink);


    return $aResult;

}


function aktuelneClanarine($datum, $d)  // nalzi aktuelne clanarine


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    if ($d != 0) {

        $datum = date('Y-m-d', strtotime("+10 days"));

    }

    $aSQL = "SELECT * FROM hr_clanarina WHERE datumKraj >= '$datum'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $clanarina = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $clanarina[$aRow["id"]]["id"] = $aRow["id"];

        $clanarina[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $clanarina[$aRow["id"]]["datum"] = $aRow["datum"];

        $clanarina[$aRow["id"]]["datumKraj"] = $aRow["datumKraj"];

        $clanarina[$aRow["id"]]["iznos"] = $aRow["iznos"];


    }

    return $clanarina;

}


function ClanarinaClana($datum, $d)  // nalzi aktuelnu clanarinu clana


{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "SELECT * FROM hr_clanarina WHERE datumKraj >= '$datum' AND idClana = '$d' ";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $clanarina = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $clanarina[$aRow["id"]]["id"] = $aRow["id"];

        $clanarina[$aRow["id"]]["idClana"] = $aRow["idClana"];

        $clanarina[$aRow["id"]]["datum"] = $aRow["datum"];

        $clanarina[$aRow["id"]]["datumKraj"] = $aRow["datumKraj"];


    }

    return $clanarina;
}

function obrisiClanarinu($id)

{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aSQL = "DELETE FROM hr_clanarina WHERE id='$id'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));


    if ($aQResult) {
        return true;
    } else {
        return false;
    }


}

function editujPOpis($id, $opis)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_clanprojveza set opis='$opis', napomena='XX' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    mysqli_select_db($databaseName, $aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}


function editujDOpis($id, $opis)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_clandogveza set opis='$opis', napomena='XX' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    mysqli_select_db($databaseName, $aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}

function editujPNapomena($id, $napomena)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_clanprojveza set napomena='$napomena' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    mysqli_select_db($databaseName, $aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}


function nadjiProjekatZaOdgovoran($id)  //podaci o projektu na osnovu ID projekta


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


    $aSQL = "SELECT * FROM hr_projekat WHERE odgovoran LIKE '%;{$id};%'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $projekat = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $datum = date($aRow["kraj"]);

        $datum = date("Y-m-d", strtotime("+10 day", strtotime($datum)));

        $danas = date('Y-m-d');

        if ($datum < $danas) {

            $projekat[$aRow["id"]]["id"] = $aRow["id"];

            $projekat[$aRow["id"]]["naziv"] = $aRow["naziv"];

            $projekat[$aRow["id"]]["organizator"] = $aRow["organizator"];

            $projekat[$aRow["id"]]["pocetak"] = $aRow["pocetak"];

            $projekat[$aRow["id"]]["opis"] = $aRow["opis"];

            $projekat[$aRow["id"]]["napomena"] = $aRow["napomena"];

            $projekat[$aRow["id"]]["fratori"] = $aRow["fratori"];

            $projekat[$aRow["id"]]["odgovorni"] = $aRow["odgovoran"];


            $godinap = substr($aRow["pocetak"], 0, 4);

            $mesecp = substr($aRow["pocetak"], 5, 2);

            $danp = substr($aRow["pocetak"], 8, 2);


            $projekat[$aRow["id"]]["datump"] = $danp . "-" . $mesecp . "-" . $godinap;


            $godinak = substr($aRow["kraj"], 0, 4);

            $meseck = substr($aRow["kraj"], 5, 2);

            $dank = substr($aRow["kraj"], 8, 2);


            $projekat[$aRow["id"]]["datumk"] = $dank . "-" . $meseck . "-" . $godinak;

        }


    }

    return $projekat;

}

function ulogeZaProjekte($projekti) //nalazi sve uloge i napomene clana na svim njegovim projektima


{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $id = "";

    if (get_magic_quotes_gpc()) {

        $id = stripslashes($id);

    }

    $id = mysqli_real_escape_string($aDBLink, $id);

    foreach ($projekti as $p) {

        $pID = $p["id"];

        $aSQL = "SELECT * FROM hr_clanprojveza WHERE idProjek='{$pID}'";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $odnos = array();

        $clan = array();

        while ($aRow = mysqli_fetch_array($aQResult)) {

            if ($aRow["napomena"] == "XX") {

                $odnos[$aRow["idClana"]]["id"] = $aRow["id"];

                $clan = nadjiKorisnikaPoID($aRow["idClana"]);

                $odnos[$aRow["idClana"]]["ime"] = $clan["ime"];

                $odnos[$aRow["idClana"]]["prezime"] = $clan["prezime"];

                $odnos[$aRow["idClana"]]["idClana"] = $aRow["idClana"];

                $odnos[$aRow["idClana"]]["uloga"] = $aRow["uloga"];

                $odnos[$aRow["idClana"]]["napomena"] = $aRow["napomena"];

                $odnos[$aRow["idClana"]]["opis"] = $aRow["opis"];

            }

        }

        $projekti[$pID]["ucesnici"] = $odnos;

    }

    return $projekti;

}

function editujDNapomena($id, $napomena)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_clandogveza set napomena='$napomena' where id='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    mysqli_select_db($databaseName, $aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);
}

function dodajDoc($naziv, $opis, $lok)
{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    // select the MySQL database

    if (mysqli_select_db($databaseName, $aDBLink)) {

        $aSQL = "INSERT INTO hr_dokumenti (naziv, opis, lokacija)";

        $aSQL .= "VALUES ('$naziv', '$opis', '$lok')";


        $rezultat = mysqli_query($aDBLink, $aSQL);

        if ($rezultat) {

            $aResult = mysqli_insert_id($aDBLink);

        } else {

            $aResult = -1;

        }

    }

    $tekst = 'Dokument "' . $naziv . '" je postavljen na portal!';

    $danas = date('Y-m-d');

    $aSQL = "INSERT INTO hr_vesti (vest, datum)";

    $aSQL .= "VALUES ('$tekst', '$danas')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }


    return $aResult;

}


function dodajVest($vest)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $danas = date('Y-m-d');

    $aSQL = "INSERT INTO hr_vesti (vest, datum)";

    $aSQL .= "VALUES ('$vest', '$danas')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }


    return $aResult;

}


function nadjiDokumente()

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $id = "";

    if (get_magic_quotes_gpc()) {

        $id = stripslashes($id);

    }

    $id = mysqli_real_escape_string($aDBLink, $id);


    $aSQL = "SELECT * FROM hr_dokumenti ORDER BY naziv ASC";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $dokumenti = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $dokumenti[$aRow["id"]]["id"] = $aRow["id"];

        $dokumenti[$aRow["id"]]["naziv"] = $aRow["naziv"];

        $dokumenti[$aRow["id"]]["opis"] = $aRow["opis"];

        $dokumenti[$aRow["id"]]["loc"] = $aRow["lokacija"];

    }

    return $dokumenti;

}

function nadjiDogadjajeZaOdgovoran($id)  //podaci o projektu na osnovu ID projekta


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


    $aSQL = "SELECT * FROM hr_dogadjaj WHERE odgovoran LIKE '%;{$id};%'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $projekat = array();


    while ($aRow = mysqli_fetch_array($aQResult)) {

        $datum = date($aRow["kraj"]);

        $datum = date("Y-m-d", strtotime("+10 day", strtotime($datum)));

        $danas = date('Y-m-d');

        if ($datum < $danas) {

            $projekat[$aRow["id"]]["id"] = $aRow["id"];

            $projekat[$aRow["id"]]["naziv"] = $aRow["naziv"];

            $projekat[$aRow["id"]]["organizator"] = $aRow["organizator"];

            $projekat[$aRow["id"]]["pocetak"] = $aRow["pocetak"];

            $projekat[$aRow["id"]]["opis"] = $aRow["opis"];

            $projekat[$aRow["id"]]["napomena"] = $aRow["napomena"];

            $projekat[$aRow["id"]]["fratori"] = $aRow["fratori"];

            $projekat[$aRow["id"]]["odgovorni"] = $aRow["odgovoran"];


            $godinap = substr($aRow["pocetak"], 0, 4);

            $mesecp = substr($aRow["pocetak"], 5, 2);

            $danp = substr($aRow["pocetak"], 8, 2);


            $projekat[$aRow["id"]]["datump"] = $danp . "-" . $mesecp . "-" . $godinap;


            $godinak = substr($aRow["kraj"], 0, 4);

            $meseck = substr($aRow["kraj"], 5, 2);

            $dank = substr($aRow["kraj"], 8, 2);


            $projekat[$aRow["id"]]["datumk"] = $dank . "-" . $meseck . "-" . $godinak;


        }


    }

    return $projekat;

}

function ulogeZaDogadjaje($projekti) //nalazi sve uloge i napomene clana na svim njegovim projektima


{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $id = "";

    if (get_magic_quotes_gpc()) {

        $id = stripslashes($id);

    }

    $id = mysqli_real_escape_string($aDBLink, $id);

    foreach ($projekti as $p) {

        $pID = $p["id"];

        $aSQL = "SELECT * FROM hr_clandogveza WHERE idDogadj='{$pID}'";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        $odnos = array();

        $clan = array();

        while ($aRow = mysqli_fetch_array($aQResult)) {

            if ($aRow["napomena"] == "XX") {

                $odnos[$aRow["idClana"]]["id"] = $aRow["id"];

                $clan = nadjiKorisnikaPoID($aRow["idClana"]);

                $odnos[$aRow["idClana"]]["ime"] = $clan["ime"];

                $odnos[$aRow["idClana"]]["prezime"] = $clan["prezime"];

                $odnos[$aRow["idClana"]]["idClana"] = $aRow["idClana"];

                $odnos[$aRow["idClana"]]["uloga"] = $aRow["uloga"];

                $odnos[$aRow["idClana"]]["napomena"] = $aRow["napomena"];

                $odnos[$aRow["idClana"]]["opis"] = $aRow["opis"];

            }

        }

        $projekti[$pID]["ucesnici"] = $odnos;

    }

    return $projekti;
}


function prvihDesetVesti()

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $vesti = "";

    $aSQL = "SELECT * FROM (SELECT * FROM hr_vesti ORDER BY datum DESC) vesti LIMIT 10";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        $vesti = $vesti . " < < < < < " . $aRow["vest"];

    }

    return $vesti;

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


function porukeProcitane($id)
{


    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aSQL = "update hr_poruke set status=2 where kome='$id'";


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return 1;

    } else {
        return 0;
    }


    mysqli_close($aDBLink);


}


function brojNeProcitanihPoruka($id)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $poruka = array();

    $i = 0;

    $aSQL = "SELECT COUNT(*) AS broj FROM hr_poruke where kome = '$id' AND status=1 order by id desc";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        return $aRow["broj"];

    }


}


function nadjiPorukeZaId($id)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $poruka = array();

    $i = 0;

    $aSQL = "SELECT * FROM hr_poruke where kome = '$id' order by id desc";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $poruka[$i]["id"] = $aRow["id"];

        $poruka[$i]["ko"] = $aRow["ko"];

        $poruka[$i]["kome"] = $aRow["kome"];

        $poruka[$i]["poruka"] = $aRow["poruka"];

        $poruka[$i]["datum"] = $aRow["datum"];

        $poruka[$i]["status"] = $aRow["status"];

        $i++;

    }

    for ($j = 0; $j < $i; $j++) {

        $korisnik = nadjiKorisnikaPoID($poruka[$j]["ko"]);

        $poruka[$j]["ime"] = $korisnik["ime"];

        $poruka[$j]["prezime"] = $korisnik["prezime"];

    }

    return $poruka;


}

function obrisiPoruku($id)  // brise roditelja za zadati ID bebe

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $aSQL = "DELETE FROM hr_poruke WHERE id='$id'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }


}


function dodajGlasanje($ime, $pocetak, $kraj, $koglasa, $tip, $opis, $prekraja, $kokako)

{

    $aResult = 0;

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $tekst = 'Glasanje "' . $ime . '" je objavljeno!';

    $danas = date('Y-m-d');

    $aSQL = "INSERT INTO hr_vesti (vest, datum)";

    $aSQL .= "VALUES ('$tekst', '$danas')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }

    $datum = date('Y-m-d');

    $aSQL = "INSERT INTO hr_glasanje (ime, datumP, datumK, koglasa, tip, idv, opis, prekraja, kokako)";

    $aSQL .= "VALUES ('$ime', '$pocetak', '$kraj', '$koglasa', '$tip', '$aResult', '$opis', '$prekraja', '$kokako')";




    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {


        $aResult1 = mysqli_insert_id($aDBLink);


        $to = 'nikola33@gmail.com';

        $name = 'Best Nis - Portal';

        $subject = '[BEST Nis][Portal]Glasanje: "' . $ime . '" je postavljeno";';

        $message = 'Opis glasanja: ' . $opis;

        $headers = 'From: nis.members@best.eu.org';


        //mail($to, $subject, $message, $headers);


    } else {

        $aResult1 = -1;

    }

    return $aResult1;

}


function dodajOpcije($idg, $ime)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $datum = date('Y-m-d');

    $aSQL = "INSERT INTO hr_opcije (idg , ime)";

    $aSQL .= "VALUES ('$idg', '$ime')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }

    return $aResult;

}

function obrisiGlasanje($id)  // brise roditelja za zadati ID bebe

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    $glasanje = nadjiGlasanjaZaId($id);

    $idv = $glasanje["idv"];

    $aSQL = "DELETE FROM hr_vest WHERE id='$idv'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    $aSQL = "DELETE FROM hr_glasanje WHERE id='$id'";


    // execute the SELECT query

    $aQResult = mysqli_query($aDBLink, $aSQL);


    if ($aQResult) {

        return true;

    } else {

        print("Query failed<br>");

        return false;

    }


}


function nadjiGlasanja()

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasanje = array();

    $i = 0;

    $aSQL = "SELECT * FROM hr_glasanje ORDER BY id DESC";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        $glasanje[$i]["id"] = $aRow["id"];

        $glasanje[$i]["ime"] = $aRow["ime"];

        $glasanje[$i]["datump"] = $aRow["datump"];

        $glasanje[$i]["datumk"] = $aRow["datumk"];

        $glasanje[$i]["tip"] = $aRow["tip"];

        $glasanje[$i]["koglasa"] = $aRow["koglasa"];

        $glasanje[$i]["opis"] = $aRow["opis"];

        $glasanje[$i]["idv"] = $aRow["idv"];

        $i++;

    }

    return $glasanje;

}


function nadjiAktuelnaGlasanja($datumk) //nalazi glasanja koja jos uvek traju

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasanje = array();

    $i = 0;

    $aSQL = "SELECT * FROM hr_glasanje  WHERE datumk >= '$datumk'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $glasanje[$i]["id"] = $aRow["id"];

        $glasanje[$i]["ime"] = $aRow["ime"];

        $glasanje[$i]["datump"] = $aRow["datump"];

        $glasanje[$i]["datumk"] = $aRow["datumk"];

        $glasanje[$i]["tip"] = $aRow["tip"];

        $glasanje[$i]["koglasa"] = $aRow["koglasa"];

        $glasanje[$i]["opis"] = $aRow["opis"];

        $glasanje[$i]["idv"] = $aRow["idv"];

        $i++;

    }

    return $glasanje;

}

function nadjiGlasanjaZaId($id)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasanje = array();


    $aSQL = "SELECT * FROM hr_glasanje where id = '$id'";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $glasanje["id"] = $aRow["id"];

        $glasanje["ime"] = $aRow["ime"];

        $glasanje["datump"] = $aRow["datump"];

        $glasanje["datumk"] = $aRow["datumk"];

        $glasanje["tip"] = $aRow["tip"];

        $glasanje["koglasa"] = $aRow["koglasa"];

        $glasanje["idv"] = $aRow["idv"];

        $glasanje["opis"] = $aRow["opis"];


        $opcije = array();

        $pom = $glasanje["id"];

        $k = 0;

        $aSQL = "SELECT id, ime FROM hr_opcije WHERE idg = '$pom'";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        while ($aRow = mysqli_fetch_array($aQResult)) {

            $opcije[$k]["id"] = $aRow["id"];

            $opcije[$k]["ime"] = $aRow["ime"];

            $k++;

        }

        $glasanje["opcije"] = $opcije;


    }

    return $glasanje;

}


function nadjiOpcijeZaIdGlasanja($id)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $opcije = array();

    $i = 0;

    $aSQL = "SELECT * FROM hr_opcije where idg = '$id';";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $opcije[$i]["id"] = $aRow["id"];

        $opcije[$i]["ime"] = $aRow["ime"];


        $i++;

    }

    return $opcije;

}

function dodajGlas($idc, $ido)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $datum = date('Y-m-d');

    $aSQL = "INSERT INTO hr_glas (idc , ido)";

    $aSQL .= "VALUES ('$idc', '$ido')";


    $rezultat = mysqli_query($aDBLink, $aSQL);

    if ($rezultat) {

        $aResult = mysqli_insert_id($aDBLink);

    } else {

        $aResult = -1;

    }

    return $aResult;

}

function nadjiGlasZaIdOpcije($ido, $idc)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasovi = array();


    $aSQL = "SELECT * FROM hr_glas where ido = '$ido' and idc = '$idc';";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $glasovi["id"] = $aRow["id"];


    }

    return $glasovi;

}


function zavrsenaGlasanja()

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasanja = array();

    $i = 0;

    $danas = date("Y-m-d H:i:s");


    $aSQL = "SELECT * FROM hr_glasanje WHERE datumk < '$danas' or prekraja = 'da' order by datumk desc LIMIT 10";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        $glasanja[$i]["id"] = $aRow["id"];

        $glasanja[$i]["ime"] = $aRow["ime"];

        $glasanja[$i]["datump"] = $aRow["datump"];

        $glasanja[$i]["datumk"] = $aRow["datumk"];


        $sada = date("Y-m-d H:m:s");

        if (strtotime($sada) < strtotime($aRow["datumk"])) {

            $dif = date_diff2($sada, $aRow["datumk"]);

            //$sada . " # " . $aRow["datumk"] . "<br>" .

            $glasanja[$i]["datumk"] = $dif["days"] . " dan(a), " . $dif["hours"] . " sat(i), " . $dif["minutes"] . " minut(a) i " . $dif["seconds"] . " sekund(i) do kraja";

        } else {

            $glasanja[$i]["datumk"] = "gotovo";

        }


        $glasanja[$i]["tip"] = $aRow["tip"];

        $glasanja[$i]["koglasa"] = $aRow["koglasa"];

        $glasanja[$i]["opis"] = $aRow["opis"];

        $glasanja[$i]["idv"] = $aRow["idv"];

        $glasanja[$i]["prekraja"] = $aRow["prekraja"];

        $glasanja[$i]["kokako"] = $aRow["kokako"];

        $i++;

    }


    for ($j = 0; $j < $i; $j++) {

        $k = 0;

        $suma = 0;

        $opcije = array();

        $pom = $glasanja[$j]["id"];

        $aSQL = "select count(ido) as id, ime from hr_opcije op, hr_glas gl where op.id = gl.ido and op.idg = '$pom' group by ime order by id";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        while ($aRow = mysqli_fetch_array($aQResult)) {

            $opcije[$k]["id"] = $aRow["id"];

            $opcije[$k]["ime"] = $aRow["ime"];

            $suma = $suma + $aRow["id"];

            $k++;

        }

        $glasanja[$j]["opcije"] = $opcije;

        $glasanja[$j]["suma"] = $suma;

    }

    return $glasanja;

}


function date_diff2($d1, $d2)

{

    $d1 = (is_string($d1) ? strtotime($d1) : $d1);

    $d2 = (is_string($d2) ? strtotime($d2) : $d2);


    $diff_secs = abs($d1 - $d2);

    $base_year = min(date("Y", $d1), date("Y", $d2));


    $diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);


    return array(

        "years" => date("Y", $diff) - $base_year,

        "months_total" => (date("Y", $diff) - $base_year) * 12 + date("n", $diff) - 1,

        "months" => date("n", $diff) - 1,

        "days_total" => floor($diff_secs / (3600 * 24)),

        "days" => date("j", $diff) - 1,

        "hours_total" => floor($diff_secs / 3600),

        "hours" => date("G", $diff),

        "minutes_total" => floor($diff_secs / 60),

        "minutes" => (int)date("i", $diff),

        "seconds_total" => $diff_secs,

        "seconds" => (int)date("s", $diff)

    );

}


function neZavrsenaGlasanja($idC, $status)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);

    $glasanja = array();

    $i = 0;
    /*
    $danas = date("Y-m-d H:i:s");
    $aSQL = "SELECT * FROM hr_glasanje WHERE datumk >= '$danas' and id not in (SELECT distinct gl.id FROM hr_glasanje gl, hr_opcije op, hr_glas gla WHERE op.idg = gl.id and op.id = gla.ido and gla.idc = '$idC') order by datumk desc";
    */
    $aSQL = "SELECT * FROM hr_glasanje WHERE datumk >= CURRENT_DATE and id not in (SELECT distinct gl.id FROM hr_glasanje gl, hr_opcije op, hr_glas gla WHERE op.idg = gl.id and op.id = gla.ido and gla.idc = '$idC') order by datumk desc";
    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {

        if ($status != "punopravni") {

            if ($aRow["koglasa"] == "svi") {

                $glasanja[$i]["id"] = $aRow["id"];

                $glasanja[$i]["ime"] = $aRow["ime"];

                $glasanja[$i]["datump"] = $aRow["datump"];

                $glasanja[$i]["datumk"] = $aRow["datumk"];

                $glasanja[$i]["tip"] = $aRow["tip"];

                $glasanja[$i]["koglasa"] = $aRow["koglasa"];

                $glasanja[$i]["opis"] = $aRow["opis"];

                $glasanja[$i]["idv"] = $aRow["idv"];

                $i++;

            }

        } else {

            $glasanja[$i]["id"] = $aRow["id"];

            $glasanja[$i]["ime"] = $aRow["ime"];

            $glasanja[$i]["datump"] = $aRow["datump"];

            $glasanja[$i]["datumk"] = $aRow["datumk"];

            $glasanja[$i]["tip"] = $aRow["tip"];

            $glasanja[$i]["koglasa"] = $aRow["koglasa"];

            $glasanja[$i]["opis"] = $aRow["opis"];

            $glasanja[$i]["idv"] = $aRow["idv"];

            $i++;

        }

    }


    for ($j = 0; $j < $i; $j++) {

        $k = 0;

        $suma = 0;

        $opcije = array();

        $pom = $glasanja[$j]["id"];

        $aSQL = "SELECT id, ime FROM hr_opcije WHERE idg = '$pom'";

        $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

        while ($aRow = mysqli_fetch_array($aQResult)) {

            $opcije[$k]["id"] = $aRow["id"];

            $opcije[$k]["ime"] = $aRow["ime"];

            $k++;

        }

        $glasanja[$j]["opcije"] = $opcije;

    }

    return $glasanja;


}


function testGlasanje($idC, $idg)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $glasanja = array();

    $i = 0;

    $danas = date("Y-m-d H:i:s");

    $aSQL = "SELECT count(*) C FROM hr_glasanje WHERE datumk >= '$danas' and id not in (SELECT distinct gl.id FROM hr_glasanje gl, hr_opcije op, hr_glas gla WHERE op.idg = gl.id and op.id = gla.ido and gla.idc = '$idC') AND id = '$idg' order by datumk desc";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    $aRow = mysqli_fetch_array($aQResult);

    if ($aRow["C"] > 0) {

        return true;

    } else {

        return false;

    }


}


function SviGlasoviZaIdOpcije($ido)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;

    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $glasovi = array();


    $i = 0;


    $aSQL = "SELECT * FROM hr_glas where ido = '$ido';";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die(sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    while ($aRow = mysqli_fetch_array($aQResult)) {


        $glasovi[$i]["id"] = $aRow["id"];

        $glasovi[$i]["idc"] = $aRow["idc"];


        $i++;


    }

    return $glasovi;


}


function giveFeedback($app, $type, $feedback)

{

    global $databaseHost;

    global $databaseName;

    global $databaseUser;

    global $databasePassword;


    $aDBLink = mysqli_connect($databaseHost, $databaseUser, $databasePassword, $databaseName);

    encodmysqli($aDBLink);


    $aResult = 0;


    $app = mysqli_real_escape_string($aDBLink, $app);

    $type = mysqli_real_escape_string($aDBLink, $type);

    $feedback = mysqli_real_escape_string($aDBLink, $feedback);

    $aSQL = "INSERT INTO hr_fr_feedback (app, type, feedback) VALUES ('{$app}', '{$type}', '{$feedback}')";

    $aQResult = mysqli_query($aDBLink, $aSQL) or die (sql_failure_handler($aSQL, mysqli_error($aDBLink)));

    if ($aQResult) {

        $aResult = 1;

    } else {

        $aResult = -1;

    }


    return $aResult;

}

?>
