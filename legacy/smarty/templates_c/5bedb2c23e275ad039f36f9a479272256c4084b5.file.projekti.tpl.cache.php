<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:35:09
         compiled from "tpl/projekti.tpl" */ ?>
<?php /*%%SmartyHeaderCode:140412112054ef756d247068-08299277%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5bedb2c23e275ad039f36f9a479272256c4084b5' => 
    array (
      0 => 'tpl/projekti.tpl',
      1 => 1424373435,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '140412112054ef756d247068-08299277',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'projekti' => 0,
    'projekat' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef756d302890_86566342',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef756d302890_86566342')) {function content_54ef756d302890_86566342($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <h3> Izaberite projekat koji zelite da izmenite </h3> <br><br><br>                <form method="post" action="izmeniprojekat.php">                    <select name="projekti" size="20">                        <?php  $_smarty_tpl->tpl_vars['projekat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['projekat']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['projekat']->key => $_smarty_tpl->tpl_vars['projekat']->value) {
$_smarty_tpl->tpl_vars['projekat']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['projekat']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
</option>                        <?php } ?>                    </select>                    <br>                    <input type="submit" value="Potvrdi" style="margin: 40px 100px" class="formbutton" name="submit">                </form>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php" class="selected">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. bestorg.eu/nis Developed by: Ivča, Aki & Boža</p></div></div></body></html><?php }} ?>
