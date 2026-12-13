<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 18:21:19
         compiled from "tpl/rezultatiGlasanja.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11545971295f87257f58e9c9-89080554%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'df7049d9c97559cbff22ebe2b67a00a4d7506a40' => 
    array (
      0 => 'tpl/rezultatiGlasanja.tpl',
      1 => 1601473264,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11545971295f87257f58e9c9-89080554',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'glasanja' => 0,
    'gl' => 0,
    'opcije' => 0,
    'glasaloUkupno' => 0,
    'op' => 0,
    'procenat' => 0,
    'procenat2' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f87257f60b712_11575284',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f87257f60b712_11575284')) {function content_5f87257f60b712_11575284($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <h2>Rezultati glasanja</h2>            <br>            <?php  $_smarty_tpl->tpl_vars['gl'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['gl']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['glasanja']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['gl']->key => $_smarty_tpl->tpl_vars['gl']->value) {
$_smarty_tpl->tpl_vars['gl']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['gl']->key;
?>                <label><?php echo $_smarty_tpl->tpl_vars['gl']->value['ime'];?>
</label><?php if ($_smarty_tpl->tpl_vars['gl']->value['datumk']!="gotovo") {?><br><?php echo $_smarty_tpl->tpl_vars['gl']->value['datumk'];
}?>                <br>                <?php $_smarty_tpl->tpl_vars["opcije"] = new Smarty_variable($_smarty_tpl->tpl_vars['gl']->value['opcije'], null, 0);?>                <?php $_smarty_tpl->tpl_vars["glasaloUkupno"] = new Smarty_variable(0, null, 0);?>                <?php  $_smarty_tpl->tpl_vars['op'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['op']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['opcije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['op']->key => $_smarty_tpl->tpl_vars['op']->value) {
$_smarty_tpl->tpl_vars['op']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['op']->key;
?>                    <?php $_smarty_tpl->tpl_vars["glasaloUkupno"] = new Smarty_variable($_smarty_tpl->tpl_vars['glasaloUkupno']->value+$_smarty_tpl->tpl_vars['op']->value['id'], null, 0);?>                <?php } ?>                <?php  $_smarty_tpl->tpl_vars['op'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['op']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['opcije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['op']->key => $_smarty_tpl->tpl_vars['op']->value) {
$_smarty_tpl->tpl_vars['op']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['op']->key;
?>                    <?php $_smarty_tpl->tpl_vars["procenat"] = new Smarty_variable($_smarty_tpl->tpl_vars['op']->value['id']/$_smarty_tpl->tpl_vars['gl']->value['suma']*100, null, 0);?>                    <?php $_smarty_tpl->tpl_vars["procenat2"] = new Smarty_variable($_smarty_tpl->tpl_vars['procenat']->value*4, null, 0);?>                    <?php echo $_smarty_tpl->tpl_vars['op']->value['ime'];?>
                    <br>                    <img src="slike/red-vote.jpg" style="width:<?php echo sprintf('%.0f',$_smarty_tpl->tpl_vars['procenat2']->value);?>
px; height:15px"></img>                    <?php echo $_smarty_tpl->tpl_vars['op']->value['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['glasaloUkupno']->value;?>
 (                    <strong><?php echo sprintf("%.0f",$_smarty_tpl->tpl_vars['procenat']->value);?>
%</strong>                    )                    <br>                <?php } ?>                <?php if ($_smarty_tpl->tpl_vars['gl']->value['kokako']=='da') {?>                    <br>                    <form ENCTYPE="multipart/form-data" action="kojekakoglasao.php" method="POST">                        <input type="hidden" name="idGlasanja" value="<?php echo $_smarty_tpl->tpl_vars['gl']->value['id'];?>
">                        <input type="submit" name="submit" value="Ko je kako glasao" class="formbutton">                    </form>                <?php }?>                <br>                <br>            <?php } ?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
