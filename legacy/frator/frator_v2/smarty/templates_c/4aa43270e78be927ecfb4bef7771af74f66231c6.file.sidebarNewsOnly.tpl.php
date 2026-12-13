<?php /* Smarty version Smarty-3.1.21-dev, created on 2021-01-22 23:51:29
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1248046391600b56f164b4b8-64568244%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4aa43270e78be927ecfb4bef7771af74f66231c6' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1248046391600b56f164b4b8-64568244',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_600b56f16513b8_54027267',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_600b56f16513b8_54027267')) {function content_600b56f16513b8_54027267($_smarty_tpl) {?><div class="sidebar">
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
