<?php /*%%SmartyHeaderCode:161208666054ef74a5322765-75875285%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1afa5a318c6b3f45fca07b8c68a21f6da84d9b55' => 
    array (
      0 => 'tpl/clanDogadjaji.tpl',
      1 => 1424373425,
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
  'nocache_hash' => '161208666054ef74a5322765-75875285',
  'variables' => 
  array (
    'dogadjaji' => 0,
    'dogadjaj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74a541d4c3_85435586',
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74a541d4c3_85435586')) {function content_54ef74a541d4c3_85435586($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>    <script type="text/javascript" src="js/jquery-2.1.3.min.js"></script>    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>    <script type="text/javascript" src="jquery/js/watermark.js"></script>    <script type="text/javascript" src="script.js"></script></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div><div id="content">    <div id="page">        <div class="innerpage">            <center>                <br>                <h3>Izaberite dogadjaj koji želite da pogledate:</h3> <br>                <form method="post" action="pogledajDogadjaj.php">                    <select name="dogadjaji" size="20">                                                    <option value="24">JobFair15</option>                                                    <option value="23">BESTWeek14</option>                                                    <option value="22">Kulturna razmena - CE2014</option>                                                    <option value="21">Summer Course 2014</option>                                                    <option value="20">EBEC Balkan 2014</option>                                                    <option value="18">Job Fair 2014</option>                                                    <option value="19">EBEC Local 2014</option>                                                    <option value="17">saRMa 2013</option>                                                    <option value="16">TEDxNis 2013</option>                                                    <option value="12">Cultural Exchange 2013</option>                                                    <option value="13">Summer Course 2013</option>                                                    <option value="14">BEST week 2013</option>                                                    <option value="15">EBEC 2013</option>                                                    <option value="11">Job Fair 2013</option>                                                    <option value="10">beMORE</option>                                                    <option value="9">Summer Course 2012</option>                                                    <option value="8">Job Fair 2012</option>                                                    <option value="7">Summer Course 2011</option>                                                    <option value="6">Local Engineering Competition 2011</option>                                                    <option value="5">Cultural Exchange 2011</option>                                                    <option value="4">Job Fair 2010</option>                                                    <option value="1">RM Undergoround 2010</option>                                                    <option value="2">Summer Course 2010</option>                                                    <option value="3">Local Engineering Competition 2010</option>                                            </select> <br>                    <input type="submit" value="Izaberi" style="margin: 40px 100px" class="formbutton" name="submit">                </form>                <script>                    $(function () {                        var dates = $("#from, #to").datepicker({                            defaultDate: "+1w",                            changeMonth: true,                            changeYear: true,                            numberOfMonths: 1,                            dateFormat: 'dd-mm-yy',                            onSelect: function (selectedDate) {                                var option = this.id == "from" ? "minDate" : "maxDate",                                        instance = $(this).data("datepicker"),                                        date = $.datepicker.parseDate(                                                instance.settings.dateFormat ||                                                $.datepicker._defaults.dateFormat,                                                selectedDate, instance.settings);                                dates.not(this).datepicker("option", option, date);                                $("#" + this.id).css("color", "#000000");                                $("#" + ("from" ? "to" : "from")).Watermark(("from" ? "Do" : "Od"));                            }                        });                        $("#from").Watermark("Od");                        $("#to").Watermark("Do");                    });                </script>                <form method="post" action="clandogadjaji.php">                    <center>                        <input type="text" id="from" name="from" size='30'/>                        -                        <input type="text" id="to" name="to" size='30'/>                        <input type="submit" value="Promeni period" style="margin: 0px 10px" class="formbutton"                               name="submit">                </form>            </center>        </div>    </div>    <div id="sidebar">        <ul>
    <li><a href="menuClan.php" >Početna</a></li>
    <li><a href="podaciClan.php" >Lični podaci</a></li>
    <li><a href="listaClanova.php" >Lista Članova</a></li>
    <li><a href="glasanje.php" >Glasanja</a></li>
        <li><a href="pogledPoruke.php" >Poruke</a></li>
    <li><a href="opisZaduzenja.php" >Opis zadataka</a></li>
    <li><a href="odobriOpise.php" >Odobravanje opisa zadataka</a>
    </li>
    <li><a href="dodajIzvestaj.php" >Napiši (M/P) izveštaj</a></li>
    <li><a href="clandogadjaji.php"  class="selected">Pogledaj događaje</a></li>
    <li><a href="clanprojekti.php" >Pogledaj projekte</a></li>
    <li><a href="dokumenta.php" >Dokumenta</a></li>
    <li><a href="promenaLozinke.php" >Promeni lozinku</a></li>
    <li><a href="frator/index.php" class="frapp">FR aplikacija</a></li>
    <li><a href="index.php?mode=logout">Odjavi Se</a></li>
</ul>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><div class="hr-Feedback">    <div id="fb-labelDiv"><label id="fb-title">F<br/>E<br/>E<br/>D<br/>B<br/>A<br/>C<br/>K</label></div>    <div id="fb-inputDiv">        <table>            <tr>                <td>                    <span style="font-weight: bold; font-family: Arial;">Tip:</span>                    <select id="fb-select" name="feedback">                        <option value="Bug">Bug</option>                        <option value="Primedba">Primedba</option>                        <option value="Ideja">Ideja</option>                    </select>                </td>            </tr>            <tr>                <td>                    <textarea id="fb-text" name="feedback" cols="40" rows="5">Imate da nam porucite nesto?!</textarea>                </td>            </tr>            <tr>                <td>                    <span id="fb-message"></span>                    <input role="button" id="fb-send" type="button"                           class="ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only"                           value="Posalji"/>                </td>            </tr>        </table>    </div></div><?php }} ?>
