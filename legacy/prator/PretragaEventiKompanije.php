<?php
include("database.php");
 include("func.php");
global $databaseHost;
	global $databaseName ;
	global $databaseUser ;
	global $databasePassword ;


$idE=$_GET['ide'];

$flag=$_GET['flag'];  // da ne bi pisao dva fajla za dve stranice ovaj fleg mi govori da li listu punim svim kompanijama pa samo selektujem koje treba ili 

//listu punim samo kompanijama koje se fruju za event :D

$tipEventa=substr($idE,0,1);
		if ($tipEventa=="d")
		$dp=0;
		else
		$dp=1;
		
		$idE=substr($idE,1);
		
		$FRovaneKompanije=proveriDaLiSeKompanijaFRujeZaEvent($idE,$dp);
$kompanije=sveKompanije();

		  if($flag ==1)
		  {
				foreach($kompanije as $k)
				{	
						 echo "<option value='" . $k["id"] . "'"; 
						  foreach($FRovaneKompanije as $fkomp) { 
						  
						  if($fkomp["idk"]==$k["id"]) 
						  
						  echo"selected=true ";  } 
						  
						  echo" >" . $k["ime"] . "</option>";
				}
						  
		 }
		 else
		 {
				 if(count($FRovaneKompanije) == 0) echo "<option value='-1'> nema kompanija </option>";
				 
				 foreach($FRovaneKompanije as $fkomp1) {
				 
				  echo "<option value='" . $fkomp1["idk"] . " '>" . $fkomp1["ime"] . " </option>";
				  
				  }
		}



?>