<?php

    include("database.php");

    $ftp_host = "ftpcluster.loopia.se";

    $ftp_user = "jobfairnis.rs";

    $ftp_pass = "dfge3sf21dz21f";

    $ftp_base = "jobfairnis.rs/public_html/";

    $ftp_root = "portal/dokumenti/PR/Mediji";

    $ftp_top = "portal/dokumenti/PR/Mediji";

    

    $locked_folders = array();

    $locked_folders[0]["path"] = "FR";

    $locked_folders[0]["recursive"] = "false";

    $locked_folders[4]["path"] = "FR/Kompanije";

    $locked_folders[4]["recursive"] = "true";

    $locked_folders[1]["path"] = "IT";

    $locked_folders[1]["recursive"] = "false";

    $locked_folders[2]["path"] = "PR";

    $locked_folders[2]["recursive"] = "false";

    $locked_folders[3]["path"] = "HR";

    $locked_folders[3]["recursive"] = "false";

    $locked_folders[5]["path"] = "BEST_dokumenta";

    $locked_folders[5]["recursive"] = "true";

   

   function CheckLock($path)

   {

	global $ftp_root;

	global $locked_folders;

	

	for($i = 0; $i < count($locked_folders); $i++)

	{

	    

	    if($locked_folders[$i]["recursive"] == "true")

	    {

		$pos = stripos("#" . $path, $ftp_root . "/" . $locked_folders[$i]["path"]);

		//print("#" . $ftp_root . "/" . $locked_folders[$i]["path"] . " " . $pos . " " . $path . "<br>");

		

		if ($pos != FALSE)

		{

		    if($pos == 1)

		    {

			return false;

		    }

		}

	    }

	    else

	    {

		if ($path == $ftp_root . "/" . $locked_folders[$i]["path"])

		{

		    return false;

		}

	    }

	}

	

	return true;

   }

   //rekurzivna funkcija za brisanje folder zajedno sa svim sadrzajem

    //unutar istog

    function ftp_delete_folder(&$conn, $folder)

    {        

        $files = ftp_nlist($conn, $folder);

        if (sizeof($files) == 2)

        {

            ftp_rmdir($conn, $folder);

            ftp_log(99999, "Obrisan direktorijum: " . $folder);

            return;

        }

        foreach($files as $v)

        {

            if (ftp_size($conn, $folder.$v) == -1)

            {

                if ($v == "." || $v == "..")

                    continue;

                

                ftp_delete_folder($conn, $folder.$v."/");



                    

            }

            else

            {

                ftp_delete($conn, $folder . $v);

                ftp_log(99999, "Obrisan fajl: " . $folder . $v);

            }

        }

        

        $files = ftp_nlist($conn, $folder);

        if (sizeof($files) == 2)

        {

            ftp_rmdir($conn, $folder);

            ftp_log(99999, "Obrisan direktorijum: " . $folder);

            return;

        }

    }

    

    function find_parrent($folder)

    {

        $i = strrpos($folder, "/");

        return substr($folder, 0, $i);

    }

    

    function ftp_log($ko, $akcija)

    {

        global $databaseHost;

	global $databaseName;

	global $databaseUser;

	global $databasePassword;

        

	$aDBLink = mysqli_connect( $databaseHost, $databaseUser, $databasePassword,$databaseName );

	encodmysqli($aDBLink);

		$aSQL = "INSERT INTO hr_fr_ftplog (IDCLAN, AKCIJA, DATUM) VALUES ($ko, '$akcija', CURRENT_DATE)";

		$aSQL .= "";

		$rezultat = mysqli_query($aDBLink, $aSQL);

		if($rezultat) {
            $aResult = true;
        } else {
            $aResult = false;
        }

	return $aResult;
    }

    

    function make_dir(&$conn, $current, $folder)

    {

    	$new_folder = str_replace(" ", "_", $folder);

                    

        if(stripos($new_folder, "/") || stripos($new_folder, "\\") || stripos($new_folder, "'") || stripos($new_folder, "\""))

        {

            $msg = "Naziv direktorijuma ne sme sadržati specijalne karaktere!";

        }

        else

        {

            if (ftp_mkdir($conn, $current.$new_folder))

            {

            }



        }

    }

    

    function aasort (&$array, $key)

    {

        $sorter=array();

        $ret=array();

        reset($array);

        foreach ($array as $ii => $va) {

            $sorter[$ii]=$va[$key];

        }

        asort($sorter);

        foreach ($sorter as $ii => $va) {

            $ret[$ii]=$array[$ii];

        }

        $array=$ret;

    }

    

    function aarsort (&$array, $key)

    {

        $sorter=array();

        $ret=array();

        reset($array);

        foreach ($array as $ii => $va) {

            $sorter[$ii]=$va[$key];

        }

        arsort($sorter);

        foreach ($sorter as $ii => $va) {

            $ret[$ii]=$array[$ii];

        }

        $array=$ret;

    }

?>
