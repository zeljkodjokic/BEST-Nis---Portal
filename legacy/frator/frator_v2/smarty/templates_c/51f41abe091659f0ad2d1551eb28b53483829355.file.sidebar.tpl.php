<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-24 12:38:48
         compiled from "tpl/sidebar.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16422037935fe47dc81d5e67-55145048%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '51f41abe091659f0ad2d1551eb28b53483829355' => 
    array (
      0 => 'tpl/sidebar.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16422037935fe47dc81d5e67-55145048',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dogadjaji' => 0,
    'event' => 0,
    'projekti' => 0,
    'event1' => 0,
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fe47dc81dc0f8_69677320',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe47dc81dc0f8_69677320')) {function content_5fe47dc81dc0f8_69677320($_smarty_tpl) {?><div class="sidebar">
	<div class="lineSidebarMobileView"></div>
	<h4 style="float: left">Izaberi dešavanja:</h4>
	<br>
	&nbsp;
	&nbsp;
		<select name="eventi"  id="eventi" onchange="FilterCompanies()" class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all">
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
		<br>
		</br>
		<br>
	<a>
		<label for="mineCompanies">Samo moje kompanije:</label>
		&nbsp;
		<input id="mineCompanies" type="checkbox" name="moje" value="true" onchange="FilterCompanies()" style="float: right"/>
	</a>
	<br><br>
	<label>Kompanija:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
</div><?php }} ?>
