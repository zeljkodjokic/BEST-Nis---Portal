<?php /* Smarty version Smarty-3.1.21-dev, created on 2022-01-17 13:34:59
         compiled from "tpl/ulogeProjekat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:131759107161e562734d3827-00643188%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5af13554e1577ebb2cad2a49cb5f46704f8bcb70' => 
    array (
      0 => 'tpl/ulogeProjekat.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '131759107161e562734d3827-00643188',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'projekat' => 0,
    'ucesnici' => 0,
    'clan' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_61e5627352d5b0_23651956',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_61e5627352d5b0_23651956')) {function content_61e5627352d5b0_23651956($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <center><h3> <?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
 </h3>                <form method="post" action="ulogeProjekat.php">                    <table>                        <tr>                            <td><label>Član:</label></td>                            <td><label>Uloga:</label></td>                        </tr>                        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['ucesnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                            <input type="hidden" name="idC[]" value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
">                            <tr>                                <td><label><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</label></td>                                <td><INPUT type="text" name="uloga[]"/></td>                            </tr>                        <?php } ?>                    </table>                    <br>                    <input type="hidden" name="idP" value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
">                    <input type="submit" value="Potvrdi" style="width:150px" class="formbutton" name="submit">                </form>            </center>            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php" class="selected">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
