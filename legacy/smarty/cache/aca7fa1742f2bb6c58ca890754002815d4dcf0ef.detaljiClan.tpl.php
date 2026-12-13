<?php /*%%SmartyHeaderCode:159917716754ef763a764bc5-14204103%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aca7fa1742f2bb6c58ca890754002815d4dcf0ef' => 
    array (
      0 => 'tpl/detaljiClan.tpl',
      1 => 1424373425,
      2 => 'file',
    ),
    '52ff55f5e001588dab7481bfb6b4e47da03394dd' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1424527242,
      2 => 'file',
    ),
    'ba9f5e9d962a04c579e63207523b8ba86e1c7d67' => 
    array (
      0 => 'tpl/badges.tpl',
      1 => 1424373424,
      2 => 'file',
    ),
    '9f0bf62ac0d043c2917698fdd5005c882960970b' => 
    array (
      0 => 'tpl/feedback.tpl',
      1 => 1424373429,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '159917716754ef763a764bc5-14204103',
  'variables' => 
  array (
    'days' => 0,
    'status' => 0,
    'clanarina' => 0,
    'slika' => 0,
    'nadimak' => 0,
    'ime' => 0,
    'prezime' => 0,
    'fax' => 0,
    'tim' => 0,
    'napomena' => 0,
    'datumR' => 0,
    'datumU' => 0,
    'mail' => 0,
    'mob' => 0,
    'brBeba' => 0,
    'bebe' => 0,
    'beba' => 0,
    'roditelj' => 0,
    'znacke' => 0,
    'brDogadjaja' => 0,
    'dogadjaji' => 0,
    'dog' => 0,
    'brProjekta' => 0,
    'projekti' => 0,
    'proj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef763aa63ef1_81016953',
  'cache_lifetime' => 7200,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef763aa63ef1_81016953')) {function content_54ef763aa63ef1_81016953($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div><div id="content">    <div id="page">        <div class="innerpage">            U BEST-u je: <b>744</b><label> dana!</label><br>                                                <label style="color:#990000">Nije platio članarinu!</label>                                        <br><br>            <table>                <tr>                    <td align="left" width="120px">                        <div id="pozSlika">                                                            <img src="slike/clanovi/suzana92esn@gmail.com1992-09-04.jpg" id="clanSlika"/>                                                    </div>                    </td>                    <td align="left">                                                    <b><label>Nadimak: </label></b>                            Suza                            <br>                                                <b><label>Ime: </label></b> Suzana<br>                        <b><label>Prezime:</label></b> Đelić<br>                        <br>                        <b><label>Fakultet:</label></b> Ekonomski fakultet<br>                        <b><label>Status:</label></b> punopravni<br>                        <b><label>Tim:</label></b> PR, FR, HR<br>                                                    <b><label>Napomena:</label></b>                                                         <br>                                                <br>                        <b><label>Rodjendan:</label></b> 04-09-1992<br>                        <b><label>Datum uclanjenja:</label></b> 12-02-2013<br>                        <b><label>E-mail:</label></b>suzana92esn@gmail.com<br>                        <b><label>Broj Mobilnog:</label></b>062 409 779                    </td>                </tr>            </table>                                                                                <br><br><br><h2>Bedževi:</h2><br><center>            <div style="float:left;width:74px;margin-bottom:4px">            <img src="slike/badges/Money maker.png" title="Prvi izFRovani novci!" />        </div>    </center><br><br><br>                        <div style="clear:both">                                    <br>                    <h2>Dogadjaji:</h2>                    <br>                                            <b>Summer Course 2014</b>                        , uloga: Academia Responsible                        <br>                                                                                        </div>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuClan.php">Početna</a></li>            <li><a href="podaciClan.php">Lični podaci</a></li>            <li><a href="listaClanova.php" class="selected">Lista Članova</a></li>            <li><a href="glasanje.php">Glasanja</a></li>            <li><a href="pogledPoruke.php">Poruke</a></li>            <li><a href="opisZaduzenja.php">Opis zadataka</a></li>            <li><a href="odobriOpise.php">Odobravanje opisa zadataka</a></li>            <li><a href="dodajIzvestaj.php">Napiši (M/P) izveštaj</a></li>            <li><a href="clandogadjaji.php">Pogledaj događaje</a></li>            <li><a href="clanprojekti.php">Pogledaj projekte</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="pretragaClanK.php">Pretraga</a></li>            <li><a href="promenaLozinke.php">Promeni lozinku</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
