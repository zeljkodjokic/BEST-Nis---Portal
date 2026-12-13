<?php /*%%SmartyHeaderCode:9182312254ef74a9a735d9-50338463%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e8b5c19194cdd995dfceee42cd76167bc20d032c' => 
    array (
      0 => 'tpl/promenaLozinke.tpl',
      1 => 1424373435,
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
  'nocache_hash' => '9182312254ef74a9a735d9-50338463',
  'variables' => 
  array (
    'izmena' => 0,
    'p' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74a9d79f06_41530016',
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74a9d79f06_41530016')) {function content_54ef74a9d79f06_41530016($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div><div id="content">    <div id="page">        <div class="innerpage">            <br>            <center>                                    <div style="margin: 40px 100px"> Unesite vašu staru i vašu novu lozinku i kliknite na potvrdi !                    </div>                                        <form method="post" action="promenaLozinke.php">                        <input type="hidden" name="mode" value="updatelogin">                        <b>Stara lozinka: </b><INPUT type="password" name="lozinkaStara" maxlength="50"/><br><br>                        <b>Nova lozinka: </b><INPUT type="password" name="lozinka" maxlength="50"/><br>                        <input type="submit" value="Potvrdi" style="margin: 40px 100px" name="submit"                               class="formbutton">                    </form>                            </center>        </div>    </div>    <div id="sidebar">        <ul>
    <li><a href="menuClan.php" >Početna</a></li>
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
    <li><a href="promenaLozinke.php"  class="selected">Promeni lozinku</a></li>
    <li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><html><head>    <title> Promena lozinke </title></head><body></body></html><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
