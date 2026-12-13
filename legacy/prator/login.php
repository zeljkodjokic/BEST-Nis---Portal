  <?php

	include("func.php");
	include("MySmarty.php");

    
 
	session_start();
	$smarty = new MySmarty();
	
	if(isset($_SESSION["nlogin"]))
	{
		unset($_SESSION["nlogin"]);
		$smarty->assign("nlogin", "true");
	}
	else
	{
		$smarty->assign("nlogin", "false");
	}
	
	if (isset($_REQUEST["mode"]))
	{
		if ($_REQUEST["mode"] == "logout")
		{
			unset($_SESSION["korisnik"]);
			unset($_SESSION["admin"]);
			unset($_SESSION["blagajnik"]);
			unset($_SESSION["hr"]);
			setcookie("korisnik", "", time()-3600);
			setcookie("admin", "", time()-3600);
			setcookie("blagajnik", "", time()-3600);
			setcookie("hr", "", time()-3600);
			$smarty->display("login.tpl");
		}	
		else if ($_REQUEST["mode"] == "updatelogin")
		{
			$username = $_REQUEST["korisnickoime"];
			$password = $_REQUEST["lozinka"];		

			if (loginUser($username, $password, $_REQUEST["zapamti"]))
			{			
				header( 'Location: index.php' ) ; //menuClan.php
			}
			else if (loginAdmin($username, $password, $_REQUEST["zapamti"]))
			{
				if($username=='blagajnik')
				{
					header( 'Location: menuBlagajnik.php' );
				}
				else if ($username=='hr')
				{
					header( 'Location: menuHR.php' );
				}
				else
				{
					header( 'Location: menu.php' );
				}
			}
			else
			{
				$smarty->assign("oldUsername", $_REQUEST["korisnickoime"]);
				$smarty->assign("error", "Loši podaci !!!");
				$smarty->display("login.tpl");
			}
		}	
	}
	else 
	{
		print("bla");
		$smarty->display("login.tpl");
		
	}
?>