<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:38:34
         compiled from "tpl/detaljiClan.tpl" */ ?>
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
  ),
  'nocache_hash' => '159917716754ef763a764bc5-14204103',
  'function' => 
  array (
  ),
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
  'unifunc' => 'content_54ef763a9d10d8_76899158',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef763a9d10d8_76899158')) {function content_54ef763a9d10d8_76899158($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            U BEST-u je: <b><?php echo $_smarty_tpl->tpl_vars['days']->value;?>
</b><label> dana!</label><br>            <?php if ($_smarty_tpl->tpl_vars['status']->value=="punopravni"||$_smarty_tpl->tpl_vars['status']->value=="beba") {?>                <?php if ($_smarty_tpl->tpl_vars['clanarina']->value!=null) {?>                    <b style="color:#009900">Članarina važi do: <?php echo $_smarty_tpl->tpl_vars['clanarina']->value;?>
</b>                <?php } else { ?>                    <label style="color:#990000">Nije platio članarinu!</label>                <?php }?>            <?php }?>            <br><br>            <table>                <tr>                    <td align="left" width="120px">                        <div id="pozSlika">                            <?php if ($_smarty_tpl->tpl_vars['slika']->value=='') {?>                                <img src="slike/clanovi/noImage.jpg" id="clanSlika"/>                            <?php } else { ?>                                <img src="<?php echo $_smarty_tpl->tpl_vars['slika']->value;?>
" id="clanSlika"/>                            <?php }?>                        </div>                    </td>                    <td align="left">                        <?php if ($_smarty_tpl->tpl_vars['nadimak']->value!='') {?>                            <b><label>Nadimak: </label></b>                            <?php echo $_smarty_tpl->tpl_vars['nadimak']->value;?>
                            <br>                        <?php }?>                        <b><label>Ime: </label></b> <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
<br>                        <b><label>Prezime:</label></b> <?php echo $_smarty_tpl->tpl_vars['prezime']->value;?>
<br>                        <br>                        <b><label>Fakultet:</label></b> <?php echo $_smarty_tpl->tpl_vars['fax']->value;?>
<br>                        <b><label>Status:</label></b> <?php echo $_smarty_tpl->tpl_vars['status']->value;?>
<br>                        <b><label>Tim:</label></b> <?php echo $_smarty_tpl->tpl_vars['tim']->value;?>
<br>                        <?php if ($_smarty_tpl->tpl_vars['napomena']->value!='') {?>                            <b><label>Napomena:</label></b>                            <?php echo $_smarty_tpl->tpl_vars['napomena']->value;?>
                            <br>                        <?php }?>                        <br>                        <b><label>Rodjendan:</label></b> <?php echo $_smarty_tpl->tpl_vars['datumR']->value;?>
<br>                        <b><label>Datum uclanjenja:</label></b> <?php echo $_smarty_tpl->tpl_vars['datumU']->value;?>
<br>                        <b><label>E-mail:</label></b><?php echo $_smarty_tpl->tpl_vars['mail']->value;?>
<br>                        <b><label>Broj Mobilnog:</label></b><?php echo $_smarty_tpl->tpl_vars['mob']->value;?>
                    </td>                </tr>            </table>            <?php if ($_smarty_tpl->tpl_vars['status']->value=="punopravni") {?>                <?php if ($_smarty_tpl->tpl_vars['brBeba']->value!=0) {?>                    <b><label>Bebe:</label></b>                    <br>                    <?php  $_smarty_tpl->tpl_vars['beba'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['beba']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['bebe']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['beba']->key => $_smarty_tpl->tpl_vars['beba']->value) {
$_smarty_tpl->tpl_vars['beba']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['beba']->key;
?>                        <?php echo $_smarty_tpl->tpl_vars['beba']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['beba']->value['prezime'];
if ($_smarty_tpl->tpl_vars['beba']->value['redBr']!=$_smarty_tpl->tpl_vars['brBeba']->value) {?>                        ,                    <?php }?>                    <?php } ?>                <?php }?>            <?php }?>            <?php if ($_smarty_tpl->tpl_vars['status']->value=="beba") {?>                <b>Roditelj: </b>                <?php echo $_smarty_tpl->tpl_vars['roditelj']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['roditelj']->value['prezime'];?>
            <?php }?>            <?php if (isset($_smarty_tpl->tpl_vars['znacke']->value)) {?>                <?php echo $_smarty_tpl->getSubTemplate ("badges.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
            <?php } else { ?>                <br>            <?php }?>            <div style="clear:both">                <?php if ($_smarty_tpl->tpl_vars['brDogadjaja']->value!=0) {?>                    <br>                    <h2>Dogadjaji:</h2>                    <br>                    <?php  $_smarty_tpl->tpl_vars['dog'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dog']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dog']->key => $_smarty_tpl->tpl_vars['dog']->value) {
$_smarty_tpl->tpl_vars['dog']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['dog']->key;
?>                        <b><?php echo $_smarty_tpl->tpl_vars['dog']->value['naziv'];?>
</b>                        , uloga: <?php echo $_smarty_tpl->tpl_vars['dog']->value['uloga'];?>
                        <br>                        <?php if ($_smarty_tpl->tpl_vars['dog']->value['napomena']=="DA") {?>                            Opis: <?php echo $_smarty_tpl->tpl_vars['dog']->value['opisUloge'];?>
                            <br>                        <?php }?>                    <?php } ?>                <?php }?>                <?php if ($_smarty_tpl->tpl_vars['brProjekta']->value!=0) {?>                    <br>                    <h2>Projekti:</h2>                    <br>                    <?php  $_smarty_tpl->tpl_vars['proj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['proj']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['proj']->key => $_smarty_tpl->tpl_vars['proj']->value) {
$_smarty_tpl->tpl_vars['proj']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['proj']->key;
?>                        <b><?php echo $_smarty_tpl->tpl_vars['proj']->value['naziv'];?>
</b>                        , uloga: <?php echo $_smarty_tpl->tpl_vars['proj']->value['uloga'];?>
                        <br>                        <?php if ($_smarty_tpl->tpl_vars['proj']->value['napomena']=="DA") {?>                            Opis: <?php echo $_smarty_tpl->tpl_vars['proj']->value['opisUloge'];?>
                            <br>                        <?php }?>                    <?php } ?>                <?php }?>            </div>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuClan.php">Početna</a></li>            <li><a href="podaciClan.php">Lični podaci</a></li>            <li><a href="listaClanova.php" class="selected">Lista Članova</a></li>            <li><a href="glasanje.php">Glasanja</a></li>            <li><a href="pogledPoruke.php">Poruke</a></li>            <li><a href="opisZaduzenja.php">Opis zadataka</a></li>            <li><a href="odobriOpise.php">Odobravanje opisa zadataka</a></li>            <li><a href="dodajIzvestaj.php">Napiši (M/P) izveštaj</a></li>            <li><a href="clandogadjaji.php">Pogledaj događaje</a></li>            <li><a href="clanprojekti.php">Pogledaj projekte</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="pretragaClanK.php">Pretraga</a></li>            <li><a href="promenaLozinke.php">Promeni lozinku</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
