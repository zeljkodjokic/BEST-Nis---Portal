<?php /* Smarty version Smarty-3.1.21-dev, created on 2023-09-07 17:44:01
         compiled from "tpl/menuHR.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4272130464f9efc18dc371-24268816%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cd40df1a2d0a52a5583342b8b3c1bd7db81f3813' => 
    array (
      0 => 'tpl/menuHR.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '4272130464f9efc18dc371-24268816',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'BrrodjendanciDanas' => 0,
    'rodjendanciDanas' => 0,
    'clan' => 0,
    'BrrodjendanciSutra' => 0,
    'rodjendanciSutra' => 0,
    'Brprojekti' => 0,
    'projekti' => 0,
    'projekat' => 0,
    'Brdogadjaji' => 0,
    'dogadjaji' => 0,
    'dogadjaj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_64f9efc18f6075_05717919',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_64f9efc18f6075_05717919')) {function content_64f9efc18f6075_05717919($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br> <br>            <h2><b> Današnji rodendani</b></h2><br>            <?php if ($_smarty_tpl->tpl_vars['BrrodjendanciDanas']->value==0) {?>                <h3> danas nema slavljenika </h3>            <?php } else { ?>                <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['rodjendanciDanas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                    <h3> <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
 </h3>                <?php } ?>            <?php }?>            <br>            <h3><b> Sutrašnji rodendani</b></h3>            <br>            <?php if ($_smarty_tpl->tpl_vars['BrrodjendanciSutra']->value==0) {?>                <h3> sutra nema slavljenika </h3>            <?php } else { ?>                <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['rodjendanciSutra']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                    <h4> <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
 </h4>                <?php } ?>            <?php }?>            <br><br>            <h2><b> Aktuelni projekti</b></h2><br>            <?php if ($_smarty_tpl->tpl_vars['Brprojekti']->value==0) {?>                <h3> nema aktuelnih projekata </h3>            <?php } else { ?>                <?php  $_smarty_tpl->tpl_vars['projekat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['projekat']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['projekat']->key => $_smarty_tpl->tpl_vars['projekat']->value) {
$_smarty_tpl->tpl_vars['projekat']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['projekat']->key;
?>                    <h3> <?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
 </h3>                <?php } ?>            <?php }?>            <br><br>            <h2><b> Aktuelni dogadaji</b></h2><br>            <?php if ($_smarty_tpl->tpl_vars['Brdogadjaji']->value==0) {?>                <h3> nema aktuelnih dogadaja </h3>            <?php } else { ?>                <?php  $_smarty_tpl->tpl_vars['dogadjaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dogadjaj']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dogadjaj']->key => $_smarty_tpl->tpl_vars['dogadjaj']->value) {
$_smarty_tpl->tpl_vars['dogadjaj']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['dogadjaj']->key;
?>                    <h3> <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
 </h3>                <?php } ?>            <?php }?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuHR.php" class="selected">Home</a></li>            <li><a href="pogledajIzvestaji.php">Pogledaj izveštaje</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. BEST Niš. Developed by: Ivca, Aki & Boža - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
