<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-04 02:34:33
         compiled from "tpl/glasanje.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12930301205f791899d09856-18690172%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '14ad51ca9adac9f0b4645f0958676f5a9210a764' => 
    array (
      0 => 'tpl/glasanje.tpl',
      1 => 1601473264,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12930301205f791899d09856-18690172',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'pom' => 0,
    'glasanja' => 0,
    'mycount' => 0,
    'gl' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f791899d23024_30271403',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f791899d23024_30271403')) {function content_5f791899d23024_30271403($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <?php if ($_smarty_tpl->tpl_vars['pom']->value==3) {?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>Uspesno ste glasali !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php } elseif ($_smarty_tpl->tpl_vars['pom']->value==2) {?>                <?php $_smarty_tpl->tpl_vars["mycount"] = new Smarty_variable(count($_smarty_tpl->tpl_vars['glasanja']->value), null, 0);?>                <?php if ($_smarty_tpl->tpl_vars['mycount']->value>0) {?>                    <h2><b>Aktuelna glasanja:</b></h2>                    <font size="+1"><p>                            <?php  $_smarty_tpl->tpl_vars['gl'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['gl']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['glasanja']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['gl']->key => $_smarty_tpl->tpl_vars['gl']->value) {
$_smarty_tpl->tpl_vars['gl']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['gl']->key;
?>                                <a href="glasaj.php?idg=<?php echo $_smarty_tpl->tpl_vars['gl']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['gl']->value['ime'];?>
</a>                                <br>                            <?php } ?>                        </p></font>                <?php } else { ?>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <center><h2>Nema aktivnih glasanja !!!</h2></center>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                <?php }?>            <?php }?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
