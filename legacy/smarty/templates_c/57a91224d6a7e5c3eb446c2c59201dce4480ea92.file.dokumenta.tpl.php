<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-11-30 18:56:16
         compiled from "tpl/dokumenta.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19642295366b0dc6d01742e9-59024681%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '57a91224d6a7e5c3eb446c2c59201dce4480ea92' => 
    array (
      0 => 'tpl/dokumenta.tpl',
      1 => 1796048801,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '19642295366b0dc6d01742e9-59024681',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'admin' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6b0dc6d0179bf8_49709227',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6b0dc6d0179bf8_49709227')) {function content_6b0dc6d0179bf8_49709227($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content">
    <div id="page">
        <div id="innerpage" class="innerpage">
            <?php echo $_smarty_tpl->getSubTemplate ("dokumentaTable.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

        </div>
    </div>
    <div id="sidebar">
        <?php if ($_smarty_tpl->tpl_vars['admin']->value=="true") {?>
            <ul>
                <li><a href="menu.php">Home</a></li>
                <li><a href="dodajClan.php">Dodaj Člana </a></li>
                <li><a href="editClan.php">Promeni Člana</a></li>
                <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>
                <li><a href="dogadjaji.php">Izmeni Događaj</a></li>
                <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>
                <li><a href="projekti.php">Izmeni Projekat</a></li>
                <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>
                <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>
                <li><a href="dodajZnacke.php">Bedževi</a></li>
                <li><a href="dokumenta.php">Dokumenta</a></li>
                <li><a href="dodajVest.php">Dodaj vest</a></li>
                <li><a href="index.php?mode=logout">Odjavi Se</a></li>
            </ul>
        <?php } else { ?>
            <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

        <?php }?>

    </div>
    <div class="clear"></div>
</div>

<div id="footer">
    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p>
</div>
</div>

</body>
</html>

<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
