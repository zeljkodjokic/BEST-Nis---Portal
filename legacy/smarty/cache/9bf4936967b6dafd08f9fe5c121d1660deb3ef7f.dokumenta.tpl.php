<?php /*%%SmartyHeaderCode:97649007154ef74a78ea387-67283397%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9bf4936967b6dafd08f9fe5c121d1660deb3ef7f' => 
    array (
      0 => 'tpl/dokumenta.tpl',
      1 => 1424373427,
      2 => 'file',
    ),
    '52ff55f5e001588dab7481bfb6b4e47da03394dd' => 
    array (
      0 => 'tpl/header.tpl',
      1 => 1424527242,
      2 => 'file',
    ),
    '95d23253e8f2a9f69cec51e5ffbe4d8dca23757c' => 
    array (
      0 => 'tpl/dokumentaTable.tpl',
      1 => 1424373428,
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
  'nocache_hash' => '97649007154ef74a78ea387-67283397',
  'variables' => 
  array (
    'admin' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74a7b82164_95070527',
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74a7b82164_95070527')) {function content_54ef74a7b82164_95070527($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div>

<div id="content">
    <div id="page">
        <div id="innerpage" class="innerpage">
            <form action="" method="POST" name="add">    <link>    Napravi novi direktorijum:</ling><br><input type="text" id="addfolder" name="addfolder">    <input type="button" onclick="ftp_mkdir('portal/dokumenti')" class="formbutton" value="Napravi" name="submit"></form><br><form action=dokumenta.php method="post" enctype="multipart/form-data" onsubmit="CheckFtpFileForm()">    <input type="hidden" name="folder" value="portal/dokumenti">    <link>    Dodaj novu datoteku (max 25 Mb):</link><br><input type="file" id="newfile" name="new_file">    <input type="submit" name="submit" value="Dodaj" class="formbutton"></form><br><br><table id="ftp_table" style="width:100%" frame="border">    <tr>        <th>            Tip                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("ext_sort", "portal/dokumenti")'/>                    </th>        <th>            Naziv                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("name_sort", "portal/dokumenti")'/>                    </th>        <th>            Veličina [Kb]                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("size_sort", "portal/dokumenti")'/>                    </th>            </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/Aktuelni_događaji')">Aktuelni_događaji        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/BEST_dokumenta')">BEST_dokumenta        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/Best_International')">Best_International        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/FR')">FR        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/HR')">HR        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/IT')">IT        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/Izveštaji')">Izveštaji        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/PP')">PP        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/PR')">PR        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/PROBA')">PROBA        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/Prezentacije')">Prezentacije        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/folder.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti/Realizovani_događaji')">Realizovani_događaji        </td>    <td style="text-align:right">            </td>        </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/file.png"/>        </td>    <td style="width:75%">                <a href='../portal/dokumenti/MITA_ZA_ALUMNOG.txt'>MITA_ZA_ALUMNOG.txt</a>        </td>    <td style="text-align:right">        0    </td>        </tr>    </table><br>
        </div>
    </div>
    <div id="sidebar">
                    <ul>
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
    <li><a href="dokumenta.php"  class="selected">Dokumenta</a></li>
    <li><a href="promenaLozinke.php" >Promeni lozinku</a></li>
    <li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>

        
    </div>
    <div class="clear"></div>
</div>

<div id="footer">
    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>
</div>
</div>

</body>
</html>

<div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
