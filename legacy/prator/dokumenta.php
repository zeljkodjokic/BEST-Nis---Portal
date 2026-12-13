<?php
    include "ftp.php";
    include "func.php";
    include("MySmarty.php");
    

    session_start();
    if	(isset($_SESSION["korisnik"]))
	{
		$smarty = new MySmarty();
			
		global $ftp_host;
		global $ftp_pass;
		global $ftp_user;
		global $ftp_root;
		global $ftp_top;
		global $ftp_base;
		$conn_id = ftp_connect($ftp_host);
		$admin = "false";
		$msg = "";
    
		/*if (isset($_COOKIE["korisnik"]) || empty($_SESSION["korisnik"]) || isset($_COOKIE["admin"]) || empty($_SESSION["admin"]))
		{
			if (empty($_SESSION["admin"]) && !(isset($_COOKIE["korisnik"]) || isset($_SESSION["korisnik"])))
			{
				setupAdmin($_COOKIE["admin"]);
			}
			if(!empty($_SESSION["admin"]) || !empty($_COOKIE["admin"]))
			{
				$admin = "true";
			}*/
        
        $admin = "false";

		
        
        if ($conn_id)
        {
            $login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
             
            if ($login_result)
            {
                //ftp_pasv($conn_id, true);
                //postavlja trenutni folder 
                if (isset($_REQUEST["folder"]))
                {
                    $current_folder = $_REQUEST["folder"];
                    
                    
                    //postavlja top folder za folder trenutne kompanije
                    $pom = substr($current_folder, strlen($ftp_top));
                    
                    $i = stripos(substr($pom, 1), "/");
                    if($i)
                    {
                    	$ftp_top .=  substr($pom, 0, $i);
                    }
                    else
                    {
                    	$ftp_top .=  $pom;
                    }
                }
                else    //prvi put current je root
                {
                
                    $current_folder = $ftp_root;
                }
                
                //brisu se fajlovi ako je kliknuto na delete file
                if (isset($_REQUEST["delete_file"]) && $admin == "true")
                {
                    if(ftp_delete($conn_id, $ftp_base . $_REQUEST["delete_file"]))
                    {
                        $msg = "Fajl uspešno obrisan!";
                        

                        ftp_log(99999, "Obrisan fajl: " . $_REQUEST["delete_file"]);

                    }
                    else
                    {
                        $msg = "Greška pri brisanju, fajl nije obrisan!";
                        ftp_log(99999, "Greska pri brisanju fajla: " . $_REQUEST["delete_file"]);
                    }
                }
                
                //brise se folder
                if (isset($_REQUEST["delete_folder"]) && $admin == "true")
                {
                    //pise se u log u funkciji ftp_delete_folder
                    ftp_delete_folder($conn_id, $ftp_base . $_REQUEST["delete_folder"] ."/");
                }
                
                if (isset($_REQUEST["make_dir"]))
                {
                	make_dir($conn_id, $ftp_base . $current_folder . "/", $_REQUEST["make_dir"]);
                }
                
                
                //uploaduje se fajl
                if (isset ($_REQUEST["submit"]))
                {
                    $file_upload = true;
                    if($_FILES['new_file']['size'] > 1)
                    {
                        if ($_FILES['new_file']['size'] > 25000000)
                        {
                            $msg = "Veličina fajla je veća od dozvoljene (max 25 Mb)!";
                            $file_upload=false;
                        }
                        
                        
                        if ($file_upload)
                        {
                            /*$pos =  stripos($current_folder, "/");
                            if($pos)
                                $pos += 1;
                            else
                                $pos = strlen($current_folder);
                                
                            $length = strlen($current_folder) - $pos;
                            $addfolder = substr($current_folder, $pos, $length) . "/";*/
                            print($current_folder);
                            $addfolder = $current_folder . "/";
                            //print($addfolder);
                            
                            if(ftp_put($conn_id, $ftp_base . $addfolder . basename($_FILES['new_file']['name']), $_FILES['new_file']['tmp_name'], FTP_BINARY))
                            //print($addfolder . basename($_FILES['new_file']['name']));
                            //if(move_uploaded_file($_FILES['new_file']['tmp_name'], $ftp_base . $addfolder . basename($_FILES['new_file']['name'])))
                            {

                                $msg = "Fajl je uspešno dodat!";
                                $poruka = "Dodat novi fajl: " . $addfolder . basename($_FILES['new_file']['name']);
                                
                                /*if(isset($_SESSION["korisnik"]))
                                {
                                    posaljiPoruku($_SESSION["korisnik"]["id"], "99999", $poruka);
                                    ftp_log($_SESSION["korisnik"]["id"], $poruka);
                                }
                                else
                                {
                                    ftp_log(99999, $poruka);
                                }*/
                            }
                            else
                            {
                                $msg = "Fajl nije poslat na server!";
                                //ftp_log(99999, "Greska pri dodavanju fajla: " . $addfolder . basename($_FILES['new_file']['name']));
                            }
                        }
                    }
                }
                

                $ftp_nlist = ftp_nlist($conn_id, $ftp_base . $current_folder);
                sort($ftp_nlist);
                
                
                

                ftp_chdir($conn_id, $ftp_base . $current_folder);
                 
                $folders = array();
                if(!empty($ftp_nlist))
                {
                    if($current_folder != $ftp_top)
                    {
                        $tmpfolder = find_parrent($current_folder);
                        $folders[0]['ime'] = "[UP]";
                        $folders[0]['link'] =  "dokumenta.php?folder=" . $tmpfolder;
                        $folders[0]['ext'] = "up";
                    }
                    $i = 1;
                    //folders
                    foreach($ftp_nlist as $v)
                    {
                       
                        if(ftp_size($conn_id, $v) == -1)
                        {
                            if ($v == ".")
                                continue;
                            
    
                            if ($v == "..")
                            {
                                continue;
                            }
                            
                            $folders[$i]['ime'] = $v;
                            $folders[$i]['link'] = "dokumenta.php?folder=" . $current_folder . "/".$v;
                            $folders[$i]['ext'] = "fold";  
                            
                            
                            $folders[$i]['size'] = "";
                            //print ($current_folder . "/". $v . "<br>");
                            if(isset($_SESSION["admin"]) && CheckLock($current_folder . "/". $v))
                            {
                                $folders[$i]['delete'] = "dokumenta.php?folder=" . $current_folder . "&delete_folder=" . $current_folder . "/". $v;
                            }
                            else
                            {
                                 $folders[$i]['delete'] = "";
                            }
                            
                            if($v == "..")
                            {
                                $folders[$i]['delete'] = "";
                            }
                            
                        }
                        
                        $i++;
                    }
                    
                    $i = 0;
                    
                    //files
                    $files = array();
                    foreach($ftp_nlist as $v)
                    {
                        $size = ftp_size($conn_id, $v);
                        if($size != -1)
                        {
                            $files[$i]['ime'] = $v;
                            $files[$i]['link'] = "../".$current_folder . "/". $v;
                            
                            $j = strpos($v, '.');
                            $files[$i]['ext'] = substr($v, $j, 4);
                            $files[$i]['size'] = round($size / 1024);
                            
                            if(isset($_SESSION["admin"]))
                            {
                                $files[$i]['delete'] = "dokumenta.php?folder=" . $current_folder . "&delete_file=" . $current_folder . "/". $v;
                            }
                            else
                            {
                                 $files[$i]['delete'] = "";
                            }
                        }
                        $i++;
                    }
                    
                    if(isset($_SESSION["sortOrderExt"]))
                    {
                        $sortOrderExt = $_SESSION["sortOrderExt"];
                    }
                    else
                    {
                        $_SESSION["sortOrderExt"] = "asc";
                        $sortOrderExt = "asc";
                    }
                    
                    if(isset($_SESSION["sortOrderName"]))
                    {
                        $sortOrderName = $_SESSION["sortOrderName"];
                    }
                    else
                    {
                        $_SESSION["sortOrderName"] = "asc";
                        $sortOrderName = "asc";
                    }
                    
                    if(isset($_SESSION["sortOrderSize"]))
                    {
                        $sortOrderSize = $_SESSION["sortOrderSize"];
                    }
                    else
                    {
                        $_SESSION["sortOrderSize"] = "asc";
                        $sortOrderSize = "asc";
                    }
                    
                    if ($files != null)
                    {
                        if(isset($_REQUEST["ext_sort"]))
                        {
                            if($sortOrderExt == "asc")
                            {
                                aasort($files, "ext");
                                $sortOrderExt = "desc";
                            }
                            else
                            {
                                aarsort($files, "ext");
                                $sortOrderExt = "asc";
                            }
                        }
                        elseif(isset($_REQUEST["name_sort"]))
                        {
                            if($sortOrderName == "asc")
                            {
                                aasort($files, "ime");
                                $sortOrderName = "desc";
                            }
                            else
                            {
                                 aarsort($files, "ime");
                                 $sortOrderName = "asc";
                            }
                        }
                        elseif(isset($_REQUEST["size_sort"]))
                        {
                            if($sortOrderSize == "asc")
                            {
                                aasort($files, "size");
                                $sortOrderSize = "desc";
                            }
                            else
                            {
                                 aarsort($files, "size");
                                 $sortOrderSize = "asc";
                            }
                        }
                    }
                    
                    $_SESSION["sortOrderExt"] = $sortOrderExt;
                    $_SESSION["sortOrderName"] = $sortOrderName;
                    $_SESSION["sortOrderSize"] = $sortOrderSize;
                    
                    foreach($folders as $folder)
                    {
                        $all[$i++] = $folder;
                    }
                    
                    if ($files != null)
                    {
                        foreach($files as $file)
                        {
                            $all[$i++] = $file;
                        }
                    }
                }
                else
                {
                    if ($current_folder != $ftp_top)
                    {
                        $tmpfolder = find_parrent($current_folder);
                        $all[0]['ime'] = "[UP]";
                        $all[0]['link'] =  "dokumenta.php?folder=" . $tmpfolder;
                       $all[0]['ext'] = "up";
                    }
                }
                
                ftp_close($conn_id);
                
                
            }
            else
            {
                echo "Greska pri logovanju na ftp server!";  
            }
        }
        else
        {
            echo "Greska pri konektovanju na ftp server '$ftp_host'!";
        }
        
		if (isset($all))
			$smarty->assign(array('files' => $all));
        $smarty->assign('admin', $admin);
        $smarty->assign('msg', $msg);
        $smarty->assign('current', $current_folder);
        $smarty->assign("sortOrderExt", $sortOrderExt);
        $smarty->assign("sortOrderName", $sortOrderName);
        $smarty->assign("sortOrderSize", $sortOrderSize);
		
		if (isset($_REQUEST["ime"]))
			$smarty->assign('ime', $_REQUEST["ime"]);
		else
			$smarty->assign('ime', $current_folder);	
        $smarty->assign('idk', $_SESSION["frator"]["kompanija"]);
        if (isset($_REQUEST['folder']) && !isset($_REQUEST['submit']))
        {
           $data =  $smarty->fetch('dokumenta.tpl');
            echo $data;
        }
        else
        {
            $smarty->display('dokumenta.tpl');
        }
	}
	else
	{
		header( 'Location: ../index.php' ) ;	
	}
    
?>