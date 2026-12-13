<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:35:03
         compiled from "tpl/menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:90567786954ef7567659230-09745620%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9149820c1ba0641c2085b8d75d3ad2667db46c1d' => 
    array (
      0 => 'tpl/menu.tpl',
      1 => 1424373431,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '90567786954ef7567659230-09745620',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'poruke' => 0,
    'p' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef7567799567_07130125',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef7567799567_07130125')) {function content_54ef7567799567_07130125($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <h2>Poruke:</h2>            <?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['poruke']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value) {
$_smarty_tpl->tpl_vars['p']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['p']->key;
?>                <b><?php echo $_smarty_tpl->tpl_vars['p']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['p']->value['prezime'];?>
</b>                - <?php echo $_smarty_tpl->tpl_vars['p']->value['datum'];?>
                <form action="menu.php" id="p<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
" method="post" style="display: none;">                    <input type="hidden" name="poruka" value="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
"/>                </form>                <a href="javascript:" onclick="document.getElementById('p<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
').submit()">Obriši</a>                <br>                <?php echo $_smarty_tpl->tpl_vars['p']->value['poruka'];?>
                <br>                <br>            <?php } ?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php" class="selected">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
