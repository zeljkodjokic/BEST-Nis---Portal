<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-08-23 18:29:18
         compiled from "tpl/adminListaFetch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:26339929157322d8e4f6023-41209896%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3109b344304c2f0ed7d0c4ef9a39aa4d9d2c083c' => 
    array (
      0 => 'tpl/adminListaFetch.tpl',
      1 => 1471968404,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '26339929157322d8e4f6023-41209896',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_57322d8e53b4f0_21062477',
  'variables' => 
  array (
    'admini' => 0,
    'adminClan' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57322d8e53b4f0_21062477')) {function content_57322d8e53b4f0_21062477($_smarty_tpl) {?><ul>
<?php  $_smarty_tpl->tpl_vars['adminClan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['adminClan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['admini']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['adminClan']->key => $_smarty_tpl->tpl_vars['adminClan']->value) {
$_smarty_tpl->tpl_vars['adminClan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['adminClan']->key;
?>
        <li><?php echo $_smarty_tpl->tpl_vars['adminClan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['adminClan']->value['prezime'];?>
 - <?php echo $_smarty_tpl->tpl_vars['adminClan']->value['nadimak'];?>

            <input type="button" style="float: right" value="Obriši admina" onclick="deleteFromAdminList(<?php echo $_smarty_tpl->tpl_vars['adminClan']->value['id'];?>
)">
        </li>
<?php } ?>
</ul><?php }} ?>
