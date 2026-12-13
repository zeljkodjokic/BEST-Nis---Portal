<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-19 22:16:11
         compiled from "tpl/izmeniUlogeDogadjaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:195711122754fd9484a8a6d3-20893588%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e007c12991f2449689e8860d458bf1da01344d96' => 
    array (
      0 => 'tpl/izmeniUlogeDogadjaj.tpl',
      1 => 1428065471,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '195711122754fd9484a8a6d3-20893588',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54fd9484c9baf5_11004265',
  'variables' => 
  array (
    'projekat' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'veze' => 0,
    'ucesnik' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54fd9484c9baf5_11004265')) {function content_54fd9484c9baf5_11004265($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <center>                <h3> <?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
 </h3>                <form method="post" action="uspesnaizmenadogadjaja.php">                    <input type="hidden" name="idP" value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
">                    <table>                        <tr>                            <td><label> Član </label></td>                            <td><label> Uloga </label></td>                        </tr>                        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                            <input type="hidden" name="idC[]" value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
">                            <tr>                                <td><label><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</label></td>                                <td><INPUT type="text" name="uloga[]" <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['veze']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?> <?php if ($_smarty_tpl->tpl_vars['ucesnik']->value['idClana']==$_smarty_tpl->tpl_vars['clan']->value['id']) {?> value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['uloga'];?>
" <?php }?>                                    <?php } ?> />                                    <INPUT type="hidden" name="opisC[]" <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['veze']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?> <?php if ($_smarty_tpl->tpl_vars['ucesnik']->value['idClana']==$_smarty_tpl->tpl_vars['clan']->value['id']) {?> value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['opis'];?>
" <?php }?>                                    <?php } ?> />                                    <INPUT type="hidden"                                           name="napomena[]" <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['veze']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?> <?php if ($_smarty_tpl->tpl_vars['ucesnik']->value['idClana']==$_smarty_tpl->tpl_vars['clan']->value['id']) {?> value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['napomena'];?>
" <?php }?>                                    <?php } ?> />                                </td>                            </tr>                        <?php } ?>                        <input type="hidden" name="idP" value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
">                    </table>                    <input type="submit" value="Potvrdi" style="margin: 40px 100px" class="formbutton" name="submit">                </form>            </center>            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php" class="selected">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
