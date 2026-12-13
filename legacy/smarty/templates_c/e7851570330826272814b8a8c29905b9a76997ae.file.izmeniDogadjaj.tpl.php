<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-19 22:14:35
         compiled from "tpl/izmeniDogadjaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:203075002054f7363ab9a2f5-79594172%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e7851570330826272814b8a8c29905b9a76997ae' => 
    array (
      0 => 'tpl/izmeniDogadjaj.tpl',
      1 => 1428065470,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '203075002054f7363ab9a2f5-79594172',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54f7363acff3f4_44291862',
  'variables' => 
  array (
    'projekat' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'ucesnici' => 0,
    'ucesnik' => 0,
    'odgovorni' => 0,
    'odgovoran' => 0,
    'fratori' => 0,
    'frator' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54f7363acff3f4_44291862')) {function content_54f7363acff3f4_44291862($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <center><h3> Podaci o dogadjaju </h3> <br></center>            <INPUT type="hidden" name="idP" class="safeSpace" id="idP" size='30'                   value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
"/>            <table style="width:100%">                <tr>                    <td class="formTable15">Naziv:</td>                    <td><INPUT type="text" name="naziv" class="safeSpace" id="eventName" size='30'                               value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
"/></td>                </tr>                <tr>                    <td class="formTable15">Organizator:</td>                    <td><INPUT type="text" name="organizator" class="safeSpace" id="organizer" size='30'                               value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['organizator'];?>
"/></td>                </tr>                <tr>                    <?php echo '<script'; ?>
>                        $(function () {                            var dates = $("#from, #to").datepicker({                                defaultDate: "+1w",                                changeMonth: true,                                numberOfMonths: 3,                                dateFormat: 'dd-mm-yy',                                onSelect: function (selectedDate) {                                    var option = this.id == "from" ? "minDate" : "maxDate",                                            instance = $(this).data("datepicker"),                                            date = $.datepicker.parseDate(                                                    instance.settings.dateFormat ||                                                    $.datepicker._defaults.dateFormat,                                                    selectedDate, instance.settings);                                    dates.not(this).datepicker("option", option, date);                                    $("#" + this.id).css("color", "#000000");                                    $("#" + ("from" ? "to" : "from")).Watermark(("from" ? "Do" : "Od"));                                }                            });                            $("#from").Watermark("Od");                            $("#to").Watermark("Do");                        });                    <?php echo '</script'; ?>
>                    <td class="formTable15">Datum (od-do)</td>                    <td>                        <input type="text" id="from" name="from" size='30' value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['datump'];?>
"/>                        -                        <input type="text" id="to" name="to" size='30' value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['datumk'];?>
"/>                    </td>                </tr>                <tr>                    <td class="formTable15">Mesto:</td>                    <td><input name="mesto" type="text" id="eventPlace" size='30'                               value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['mesto'];?>
"/></td>                </tr>                <tr>                    <td class="formTable15">Opis:</td>                    <td><textarea rows="5" cols="40" name="opis" id="eventDesc"><?php echo $_smarty_tpl->tpl_vars['projekat']->value['opis'];?>
</textarea></td>                </tr>            </table>            <br>            <div>                <?php echo '<script'; ?>
>                    ClanAutocomplete();                    $(function () {                        $("#clanovi").combobox();                        $("#toggle").click(function () {                            $("#clanovi").toggle();                        });                    });                <?php echo '</script'; ?>
>                <div class="ui-widget">                    <select name="clanovi" id="clanovi">                        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                        <?php } ?>                    </select>                </div>                <table style="width:100%">                    <tr>                        <td style="width:33%">                            <div>                                <select name="ucesnici" id="partBox" MULTIPLE size="10">                                    <option disabled value="-1">---------- Učesnici ----------</option>                                    <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['ucesnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['prezime'];?>
</option>                                    <?php } ?>                                </select>                            </div>                            <div>                                <img class="hoverimg" src="images/add.png" onclick="AddMemberToList('partBox')"/>                                <img class="hoverimg" src="images/remove.png"                                     onclick="RemoveMemberFromList('partBox')"/>                            </div>                        </td>                        <td style="width:33%">                            <div>                                <select name="organizatori" id="orgBox" MULTIPLE size="10">                                    <option disabled value="-1">-------- Organzator(i) --------</option>                                    <?php  $_smarty_tpl->tpl_vars['odgovoran'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['odgovoran']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['odgovorni']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['odgovoran']->key => $_smarty_tpl->tpl_vars['odgovoran']->value) {
$_smarty_tpl->tpl_vars['odgovoran']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['odgovoran']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['odgovoran']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['odgovoran']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['odgovoran']->value['prezime'];?>
</option>                                    <?php } ?>                                </select>                            </div>                            <div>                                <img class="hoverimg" src="images/add.png" onclick="AddMemberToList('orgBox')"/>                                <img class="hoverimg" src="images/remove.png" onclick="RemoveMemberFromList('orgBox')"/>                            </div>                        </td>                        <td style="width:33%">                            <div>                                <select name="frovci" id="frBox" MULTIPLE size="10">                                    <option disabled value="-1">-------- FR i PR odgovorni --------</option>                                    <?php  $_smarty_tpl->tpl_vars['frator'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['frator']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['fratori']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['frator']->key => $_smarty_tpl->tpl_vars['frator']->value) {
$_smarty_tpl->tpl_vars['frator']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['frator']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['frator']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['frator']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['frator']->value['prezime'];?>
</option>                                    <?php } ?>                                </select>                            </div>                            <div>                                <img class="hoverimg" src="images/add.png" onclick="AddMemberToList('frBox')"/>                                <img class="hoverimg" src="images/remove.png" onclick="RemoveMemberFromList('frBox')"/>                            </div>                        </td>                    </tr>                </table>            </div>            <br><br>            <br><br>            <br><br>            <center><input type="button" value="Potvrdi" style="width:150px" id="dugme" name="submit"                           class="templatebutton" onclick="SaveEventData()"></center>            <!--</form> -->            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php" class="selected">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div>    <div id="footer">        <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>    </div></div></body></html><?php }} ?>
