<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-07 15:38:11
         compiled from "tpl/dogadjaji.tpl" */ ?>
<?php /*%%SmartyHeaderCode:85293907854f736349909e6-65224204%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd1e45ed7df9fc378ad1d441e829915edaa98fb9f' => 
    array (
      0 => 'tpl/dogadjaji.tpl',
      1 => 1428065468,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '85293907854f736349909e6-65224204',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54f73634a30006_27021349',
  'variables' => 
  array (
    'dogadjaji' => 0,
    'dogadjaj' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54f73634a30006_27021349')) {function content_54f73634a30006_27021349($_smarty_tpl) {?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head>    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>    <title>BEST Niš - Portal</title>    <link rel="stylesheet" href="styles.css" type="text/css"/>    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/></head><body><div id="wrap">    <div id="header">        <div id="innerheader">            <div id="title">                <h1>BEST Niš - Portal</h1>                <h2>Board of European Students of Technology</h2>            </div>        </div>    </div>    <div id="content">        <div id="page">            <div class="innerpage">                <center>                    <h3> Izaberite dogadjaj koji zelite da izmenite: </h3> <br>                    <form method="post" action="izmenidogadjaj.php">                        <select name="dogadjaji" size="20">                            <?php  $_smarty_tpl->tpl_vars['dogadjaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dogadjaj']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dogadjaj']->key => $_smarty_tpl->tpl_vars['dogadjaj']->value) {
$_smarty_tpl->tpl_vars['dogadjaj']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['dogadjaj']->key;
?>                                <option value="<?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
</option>                            <?php } ?>                        </select> <br>                        <br>                        <input type="submit" value="Potvrdi" style="width:150px" class="formbutton" name="submit">                    </form>                </center>            </div>        </div>        <div id="sidebar">            <ul>                <li><a href="menu.php">Home</a></li>                <li><a href="dodajClan.php">Dodaj Člana </a></li>                <li><a href="editClan.php">Promeni Člana</a></li>                <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>                <li><a href="dogadjaji.php" class="selected">Izmeni Događaj</a></li>                <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>                <li><a href="projekti.php">Izmeni Projekat</a></li>                <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>                <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>                <li><a href="dodajZnacke.php">Bedževi</a></li>                <li><a href="dokumenta.php">Dokumenta</a></li>                <li><a href="dodajVest.php">Dodaj vest</a></li>                <li><a href="index.php?mode=logout">Odjavi Se</a></li>            </ul>        </div>        <div class="clear"></div>    </div>    <div id="footer">        <p>&copy; 2009. bestorg.eu/nis Developed by: Ivča, Aki & Boža</p>    </div></div></body></html><?php }} ?>
