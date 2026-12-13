<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-03 11:44:00
         compiled from "tpl/kojekakoglasao.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5078063775fa1347055cf52-64130491%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '93f698e8064d1a5f680c130c9ae18066af699d9b' => 
    array (
      0 => 'tpl/kojekakoglasao.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5078063775fa1347055cf52-64130491',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'glasanje' => 0,
    'opcije' => 0,
    'op' => 0,
    'idO' => 0,
    'clanovi' => 0,
    'clanoviI' => 0,
    'clan' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa134705c0c82_54306203',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa134705c0c82_54306203')) {function content_5fa134705c0c82_54306203($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <h2>Rezultati glasanja</h2>            <br>            <label><?php echo $_smarty_tpl->tpl_vars['glasanje']->value['ime'];?>
</label> - <?php echo $_smarty_tpl->tpl_vars['glasanje']->value['datumk'];?>
<br> <br>            Opcije: <br>            <?php  $_smarty_tpl->tpl_vars['op'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['op']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['opcije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['op']->key => $_smarty_tpl->tpl_vars['op']->value) {
$_smarty_tpl->tpl_vars['op']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['op']->key;
?>                <b><?php echo $_smarty_tpl->tpl_vars['op']->value['ime'];?>
 </b>                <br>                <?php $_smarty_tpl->tpl_vars["idO"] = new Smarty_variable($_smarty_tpl->tpl_vars['op']->value['id'], null, 0);?>                <?php $_smarty_tpl->tpl_vars["clanoviI"] = new Smarty_variable($_smarty_tpl->tpl_vars['clanovi']->value[$_smarty_tpl->tpl_vars['idO']->value], null, 0);?>                <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanoviI']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                    <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
;                <?php } ?>                <br>                <br>            <?php } ?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuClan.php">Home</a></li>            <li><a href="podaciClan.php">Lični podaci</a></li>            <li><a href="listaClanova.php">Lista Članova</a></li>            <li><a href="glasanje.php" class="selected">Glasanja</a></li>            <ul style="margin: 7px 0px 7px 15px">                <li><a href="glasanje.php">Aktivna glasanja</a></li>                <li><a href="rezultatiGlasanja.php" class="selected">Rezultati glasanja</a></li>            </ul>            <li><a href="opisZaduzenja.php">Opis zadataka</a></li>            <li><a href="odobriOpise.php">Odobravanje opisa zadataka</a></li>            <li><a href="dodajIzvestaj.php">Napiši (M/P) izveštaj</a></li>            <li><a href="clandogadjaji.php">Pogledaj događaje</a></li>            <li><a href="clanprojekti.php">Pogledaj projekte</a></li>            <li><a href="dokumenti.php">Dokumenti</a></li>            <li><a href="pretragaClanK.php">Pretraga</a></li>            <li><a href="promenaLozinke.php">Promeni lozinku</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
