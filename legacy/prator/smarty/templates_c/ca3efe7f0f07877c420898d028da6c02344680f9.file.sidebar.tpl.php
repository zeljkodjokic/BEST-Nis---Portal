<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:22:37
         compiled from "tpl/sidebar.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1157144746550593d7bfec85-97763478%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ca3efe7f0f07877c420898d028da6c02344680f9' => 
    array (
      0 => 'tpl/sidebar.tpl',
      1 => 1426436233,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1157144746550593d7bfec85-97763478',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593d7c9bb00_81702052',
  'variables' => 
  array (
    'dogadjaji' => 0,
    'event' => 0,
    'projekti' => 0,
    'event1' => 0,
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593d7c9bb00_81702052')) {function content_550593d7c9bb00_81702052($_smarty_tpl) {?><div class="sidebar">			
	<h4>Izaberi:</h4>
	<br>
	<label>Dešavanja:</label>
	<br>
		<select name="eventi"  id="eventi" onchange="FilterCompanies()">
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
		<input id="mineCompanies" type="checkbox" name="moje" value="true" onchange="FilterCompanies()"/> Samo moji mediji
	<br><br>
	<label>Mediji:</label><br>
	<form>
	<div class="ui-widget">
		<input id="fr-companySearch" />
	</div>
	</form>
	<br>
	<h4>PR vesti<img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/></h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br>
</div>
<?php }} ?>
