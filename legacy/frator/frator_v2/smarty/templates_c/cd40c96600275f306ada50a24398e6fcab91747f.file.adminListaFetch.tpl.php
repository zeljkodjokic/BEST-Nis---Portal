<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-05-10 20:36:20
         compiled from "tpl/adminListaFetch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2976041065730b1146c10c7-64873215%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cd40c96600275f306ada50a24398e6fcab91747f' => 
    array (
      0 => 'tpl/adminListaFetch.tpl',
      1 => 1462905375,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2976041065730b1146c10c7-64873215',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5730b11470c3d5_79923793',
  'variables' => 
  array (
    'admini' => 0,
    'adminClan' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5730b11470c3d5_79923793')) {function content_5730b11470c3d5_79923793($_smarty_tpl) {?><ul>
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
