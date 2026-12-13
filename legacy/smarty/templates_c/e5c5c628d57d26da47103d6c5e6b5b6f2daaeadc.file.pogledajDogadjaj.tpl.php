<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-12-01 10:24:32
         compiled from "tpl/pogledajDogadjaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11588384826b0ea060364170-77461586%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e5c5c628d57d26da47103d6c5e6b5b6f2daaeadc' => 
    array (
      0 => 'tpl/pogledajDogadjaj.tpl',
      1 => 1796048801,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11588384826b0ea060364170-77461586',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dogadjaj' => 0,
    'brUcesnika' => 0,
    'ucesnici' => 0,
    'ucesnik' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6b0ea060373b78_86685261',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6b0ea060373b78_86685261')) {function content_6b0ea060373b78_86685261($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<div id="content">

    <div id="page">

        <div class="innerpage">


            <br>

            <h2><?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
</h2><br>

            Organizator: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['organizator'];?>
<br>

            Datum pocetka: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['datumPocetak'];?>
<br>

            Datum zavrsetka: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['datumKraj'];?>
<br>

            Mesto: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['mesto'];?>
<br>

            Opis dogadjaja: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['opis'];?>
<br>

            <br>

            <?php if ($_smarty_tpl->tpl_vars['brUcesnika']->value!=0) {?>
                <h3>Učesnici:</h3>
                <br>
                <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['ucesnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?>
                    <a href="podaci.php?idC=<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['id'];?>
"><b><?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['prezime'];?>
</b></a>
                    , uloga: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['uloga'];?>

                    <br>
                    <?php if ($_smarty_tpl->tpl_vars['ucesnik']->value['napomena']=="DA") {?>

                        Opis: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['opis'];?>

                        <br>
                    <?php }?>
                    <br>
                <?php } ?>

            <?php }?>


        </div>

    </div>

    <div id="sidebar">

        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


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
