<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-23 04:08:59
         compiled from "tpl/izmeniUlogeDogadjaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10733074385f923b3bb6b9c4-39684978%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '88ac97f08efcb7f220b33dbee073956094946080' => 
    array (
      0 => 'tpl/izmeniUlogeDogadjaj.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10733074385f923b3bb6b9c4-39684978',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'projekat' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'veze' => 0,
    'ucesnik' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f923b3bb89ff5_38449171',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f923b3bb89ff5_38449171')) {function content_5f923b3bb89ff5_38449171($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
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
