<?php /* Smarty version Smarty-3.1.21-dev, created on 2024-03-24 22:03:44
         compiled from "tpl/adminListaFetch.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23400279266009530507e26-68796507%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b58c82c703774de4b54178563ff649806f7412b9' => 
    array (
      0 => 'tpl/adminListaFetch.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23400279266009530507e26-68796507',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'admini' => 0,
    'adminClan' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_66009530537a77_77469381',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_66009530537a77_77469381')) {function content_66009530537a77_77469381($_smarty_tpl) {?><ul>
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
