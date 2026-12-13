<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-05-25 00:17:20
         compiled from "tpl/obrisiGlasanje.tpl" */ ?>
<?php /*%%SmartyHeaderCode:142131096454fa5a3d201428-20625010%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1a9268460c7daf18c7cb853692b64b01da0288b4' => 
    array (
      0 => 'tpl/obrisiGlasanje.tpl',
      1 => 1428065473,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '142131096454fa5a3d201428-20625010',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54fa5a3d2a57b3_89641698',
  'variables' => 
  array (
    'glasanje' => 0,
    'g' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54fa5a3d2a57b3_89641698')) {function content_54fa5a3d2a57b3_89641698($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <h2>Glasanja:</h2><br>            <?php  $_smarty_tpl->tpl_vars['g'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['g']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['glasanje']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['g']->key => $_smarty_tpl->tpl_vars['g']->value) {
$_smarty_tpl->tpl_vars['g']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['g']->key;
?>                <b><?php echo $_smarty_tpl->tpl_vars['g']->value['ime'];?>
</b>                - <?php echo $_smarty_tpl->tpl_vars['g']->value['datumP'];?>
                <form action="obrisiGlasanje.php" id="g<?php echo $_smarty_tpl->tpl_vars['g']->value['id'];?>
" method="post" style="display: none;">                    <input type="hidden" name="glasanje" value="<?php echo $_smarty_tpl->tpl_vars['g']->value['id'];?>
"/>                </form>                <a href="javascript:" onclick="document.getElementById('g<?php echo $_smarty_tpl->tpl_vars['g']->value['id'];?>
').submit()">Obriši</a>                <br>                <br>            <?php } ?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php" class="selected">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
