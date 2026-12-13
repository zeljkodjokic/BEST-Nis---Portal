<?php /*%%SmartyHeaderCode:140412112054ef756d247068-08299277%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5bedb2c23e275ad039f36f9a479272256c4084b5' => 
    array (
      0 => 'tpl/projekti.tpl',
      1 => 1424373435,
      2 => 'file',
    ),
    '52ff55f5e001588dab7481bfb6b4e47da03394dd' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1424527242,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '140412112054ef756d247068-08299277',
  'variables' => 
  array (
    'projekti' => 0,
    'projekat' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef756d320ba0_37568103',
  'cache_lifetime' => 7200,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef756d320ba0_37568103')) {function content_54ef756d320ba0_37568103($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div><div id="content">    <div id="page">        <div class="innerpage">            <center>                <h3> Izaberite projekat koji zelite da izmenite </h3> <br><br><br>                <form method="post" action="izmeniprojekat.php">                    <select name="projekti" size="20">                                                    <option value="1">BEST žurka </option>                                                    <option value="2">BEST Niš - Portal</option>                                                    <option value="3">Motivacioni vikend MOVES</option>                                                    <option value="4">Rođendan LBG Niš</option>                                                    <option value="5">MW "Ovoliki crnac"</option>                                                    <option value="6">FR aplikacija</option>                                                    <option value="7">Cube Party</option>                                                    <option value="8">Žurka </option>                                                    <option value="9">CV Aplikacija</option>                                                    <option value="10">CV Book</option>                                            </select>                    <br>                    <input type="submit" value="Potvrdi" style="margin: 40px 100px" class="formbutton" name="submit">                </form>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php" class="selected">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. bestorg.eu/nis Developed by: Ivča, Aki & Boža</p></div></div></body></html><?php }} ?>
