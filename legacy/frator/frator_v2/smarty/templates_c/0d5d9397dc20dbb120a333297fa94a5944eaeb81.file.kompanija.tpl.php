<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-24 12:38:48
         compiled from "tpl/kompanija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13430002105fe47dc8105689-84290857%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0d5d9397dc20dbb120a333297fa94a5944eaeb81' => 
    array (
      0 => 'tpl/kompanija.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13430002105fe47dc8105689-84290857',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dodeljeneKompanije' => 0,
    'kompanija' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fe47dc8174d27_47338191',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe47dc8174d27_47338191')) {function content_5fe47dc8174d27_47338191($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php if ($_smarty_tpl->tpl_vars['dodeljeneKompanije']->value=="Trenutno nemate dodeljenih kompanija!") {?>
		<h3><?php echo $_smarty_tpl->tpl_vars['dodeljeneKompanije']->value;?>
</h3><br>
	<?php } elseif ($_smarty_tpl->tpl_vars['dodeljeneKompanije']->value!='') {?>
		<h3>Trenutno dodeljene kompanije:</h3><br>
		<?php  $_smarty_tpl->tpl_vars['kompanija'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['kompanija']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dodeljeneKompanije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['kompanija']->key => $_smarty_tpl->tpl_vars['kompanija']->value) {
$_smarty_tpl->tpl_vars['kompanija']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['kompanija']->key;
?>
			<div class="canClick" onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['id'];?>
')">Kompanija: <i><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
</i></div><br>
		<?php } ?>
	<?php } else { ?>
	<?php echo $_smarty_tpl->getSubTemplate ('kompanijaDetails.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	<?php }?>
</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php }} ?>
