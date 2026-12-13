<?php /*%%SmartyHeaderCode:93586158854ef748fbc1968-52093514%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6043b0bf320e9a606b4c9500863bac2d0628f1f3' => 
    array (
      0 => 'tpl/menuClan.tpl',
      1 => 1424373432,
      2 => 'file',
    ),
    '52ff55f5e001588dab7481bfb6b4e47da03394dd' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1424527242,
      2 => 'file',
    ),
    '19f27d6cf714fb621882190f05a74441eeac7296' => 
    array (
      0 => 'tpl/sidebar.tpl',
      1 => 1424373436,
      2 => 'file',
    ),
    '9f0bf62ac0d043c2917698fdd5005c882960970b' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1424373429,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '93586158854ef748fbc1968-52093514',
  'variables' => 
  array (
    'korisnik' => 0,
    'vesti' => 0,
    'djendan' => 0,
    'brojNeProcitanihPoruka' => 0,
    'BrrodjendanciDanas' => 0,
    'rodjendanciDanas' => 0,
    'clan' => 0,
    'BrrodjendanciSutra' => 0,
    'rodjendanciSutra' => 0,
    'Brdogadjaji' => 0,
    'dogadjaji' => 0,
    'dogadjaj' => 0,
    'glasanja' => 0,
    'mycount' => 0,
    'gl' => 0,
    'Brprojekti' => 0,
    'projekti' => 0,
    'projekat' => 0,
    'pstate' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74900a02c0_60743541',
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74900a02c0_60743541')) {function content_54ef74900a02c0_60743541($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div><div id="content">    <div id="page">        <div class="innerpage">            <div id="dobrodosli"><h2><b>Dobrodošli</b> - Dusan Knezević -</div>            <br>            <div align="center"><FONT color="#333333" size="+1">                    <MARQUEE bgcolor="#FFFFFF" direction="left" loop="70" width="99%"><STRONG> < < < < < Glasanje "Izbor hosta RM-a" je objavljeno! < < < < < Glasanje "Glasanje za datum održavanja skupštine" je objavljeno! < < < < < Glasanje "Glasanje za datum održavanja skupštine" je objavljeno! < < < < < Glasanje "Glasanje za termin sastanka članstva " je objavljeno! < < < < < Glasanje "Glasanje za termin sastanka članstva " je objavljeno! < < < < < Glasanje "Dizajn logoa za JF15" je objavljeno! < < < < < Glasanje "Logo JF15" je objavljeno! < < < < < Flickr account
username: bestnis
password: devetibord < < < < < Glasanje "Glasanje za akcioni plan 2014/15" je objavljeno! < < < < < Glasanje "Glasanje za datum održavanja skupštine" je objavljeno!</STRONG>                    </MARQUEE>                </FONT></DIV>                        <br>            <br>            <table style="width:100%; padding-right:10px">                <tr>                    <td style="min-width:300px; vertical-align:top">                                                <h2><b>Rodjendani:</b></h2>                        <font size="+1"><p>                                                                    Danas nema slavljenika...                                    <br>                                                                                                    Sutra nema slavljenika...                                    <br>                                                                <br>                            </p></font>                        <h2><b>Aktuelni događaji:</b></h2>                        <font size="+1"><p>                                                                                            <form action="pogledajDogadjaj.php" id="d24" method="post"                                  style="display: none;">                                <input type="hidden" name="dogadjaji" value="24"/>                            </form>                            <a href="javascript:"                               onclick="document.getElementById('d24').submit()">JobFair15</a>                            <br>                                                                                    <br>                            </p></font>                                                                        <br>                        <h2><b>Aktuelni projekti:</b></h2>                        <font size="+1"><p>                                                                Nema aktuelnih projekata...<br>                                                            </p></font>        </div>        </td>        <td style="width:150px; vertical-align:top">                            <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">                    <label>Poruka za administratora:</label><br>                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>                    <center><input type="submit" name="submitA" value="Pošalji poruku" class="formbutton"></center>                </form>                        <br>                            <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">                    <label>Poruka za developere:</label><br>                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>                    <center><input type="submit" name="submitW" value="Pošalji poruku" class="formbutton"></center>                </form>                    </td>        </tr></table>    </div></div><div id="sidebar">    <ul>
    <li><a href="menuClan.php"  class="selected">Početna</a></li>
    <li><a href="podaciClan.php" >Lični podaci</a></li>
    <li><a href="listaClanova.php" >Lista Članova</a></li>
    <li><a href="glasanje.php" >Glasanja</a></li>
        <li><a href="pogledPoruke.php" >Poruke</a></li>
    <li><a href="opisZaduzenja.php" >Opis zadataka</a></li>
    <li><a href="odobriOpise.php" >Odobravanje opisa zadataka</a>
    </li>
    <li><a href="dodajIzvestaj.php" >Napiši (M/P) izveštaj</a></li>
    <li><a href="clandogadjaji.php" >Pogledaj događaje</a></li>
    <li><a href="clanprojekti.php" >Pogledaj projekte</a></li>
    <li><a href="dokumenta.php" >Dokumenta</a></li>
    <li><a href="promenaLozinke.php" >Promeni lozinku</a></li>
    <li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
</div><div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
