<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-05-10 20:32:51
         compiled from "tpl/sidebarNews.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13191069205628be3c4e5292-53832420%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3e16dbfc4e166fb089dceab06dc3bd44e1991f6f' => 
    array (
      0 => 'tpl/sidebarNews.tpl',
      1 => 1462905151,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13191069205628be3c4e5292-53832420',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628be3c514d90_00259631',
  'variables' => 
  array (
    'newsMax' => 0,
    'dogadjaji' => 0,
    'event' => 0,
    'projekti' => 0,
    'event1' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628be3c514d90_00259631')) {function content_5628be3c514d90_00259631($_smarty_tpl) {?><div class="sidebar">
	<div class="lineSidebarMobileView"></div>
	<div class="lineSidebarMobileView"></div>
	<h4 style="float: left">Izaberi dešavanja:</h4>
	<br>
	&nbsp;
	&nbsp;
		<select name="eventi"  id="eventi" onchange="FilterComments(this.value, '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')" class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" style="float: right">
			<option value="sva">Sva dešavanja</option>
			<optgroup label="Dogadjaji">
			<?php  $_smarty_tpl->tpl_vars['event'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event']->key => $_smarty_tpl->tpl_vars['event']->value) {
$_smarty_tpl->tpl_vars['event']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['event']->key;
?>
				<option value="d<?php echo $_smarty_tpl->tpl_vars['event']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['event']->value['naziv'];?>
</option>
			<?php } ?>
			</optgroup>
			<optgroup label="Projekti">
			<?php  $_smarty_tpl->tpl_vars['event1'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event1']->_loop = false;
 $_smarty_tpl->tpl_vars['i1'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event1']->key => $_smarty_tpl->tpl_vars['event1']->value) {
$_smarty_tpl->tpl_vars['event1']->_loop = true;
 $_smarty_tpl->tpl_vars['i1']->value = $_smarty_tpl->tpl_vars['event1']->key;
?>
				<option value="p<?php echo $_smarty_tpl->tpl_vars['event1']->value['id'];?>
" ><?php echo $_smarty_tpl->tpl_vars['event1']->value['naziv'];?>
</option>
			<?php } ?>
			</optgroup>
		</select>
	<br><br>
	<label>Kompanija:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
</div><?php }} ?>
