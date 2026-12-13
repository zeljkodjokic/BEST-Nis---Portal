<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-15 18:43:07
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10338419115628d88b3dc2d4-01528621%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9239b94a664cfffa38c3f79c334cae9ba5118dae' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1447609200,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10338419115628d88b3dc2d4-01528621',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628d88b3fdbf2_28002415',
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628d88b3fdbf2_28002415')) {function content_5628d88b3fdbf2_28002415($_smarty_tpl) {?><div class="sidebar">
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
