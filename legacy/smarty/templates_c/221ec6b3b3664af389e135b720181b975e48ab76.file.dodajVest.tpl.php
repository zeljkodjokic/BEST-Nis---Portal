<?php /* Smarty version Smarty-3.1.21-dev, created on 2021-11-03 15:24:08
         compiled from "tpl/dodajVest.tpl" */ ?>
<?php /*%%SmartyHeaderCode:202577328461829b888c8e07-86128057%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '221ec6b3b3664af389e135b720181b975e48ab76' => 
    array (
      0 => 'tpl/dodajVest.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '202577328461829b888c8e07-86128057',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'klik' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_61829b88970b98_21552999',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_61829b88970b98_21552999')) {function content_61829b88970b98_21552999($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <?php if ($_smarty_tpl->tpl_vars['klik']->value==1) {?>                <form ENCTYPE="multipart/form-data" action="dodajVest.php" method="POST">                    <label>Napiši tekst vesti:</label><br>                    <textarea rows="5" cols="40" name="vest"></textarea><br><br>                    <input type="submit" name="submit" value="Objavi vest" class="formbutton">                </form>            <?php } else { ?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>Vest objavljena !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php }?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php" class="selected">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
