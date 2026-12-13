<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-05 19:59:18
         compiled from "tpl/badges.tpl" */ ?>
<?php /*%%SmartyHeaderCode:113358536754eb1d8d8c1cb6-78154979%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ba9f5e9d962a04c579e63207523b8ba86e1c7d67' => 
    array (
      0 => 'tpl/badges.tpl',
      1 => 1428065463,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '113358536754eb1d8d8c1cb6-78154979',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54eb1d8d925885_63280528',
  'variables' => 
  array (
    'znacke' => 0,
    'z' => 0,
    'admin' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54eb1d8d925885_63280528')) {function content_54eb1d8d925885_63280528($_smarty_tpl) {?><br><br><br><h2>Bedževi:</h2><br><center>    <?php  $_smarty_tpl->tpl_vars['z'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['z']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['znacke']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['z']->key => $_smarty_tpl->tpl_vars['z']->value) {
$_smarty_tpl->tpl_vars['z']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['z']->key;
?>        <div style="float:left;width:74px;margin-bottom:4px">            <img src="<?php echo $_smarty_tpl->tpl_vars['z']->value['putanja'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['z']->value['opis'];?>
" <?php if ($_smarty_tpl->tpl_vars['admin']->value=="true") {?> class="badgeIcon"            onclick="DeleteBadgeFromMember(<?php echo $_smarty_tpl->tpl_vars['z']->value['id'];?>
)"<?php }?>/>        </div>    <?php } ?></center><br><br><br><?php }} ?>
