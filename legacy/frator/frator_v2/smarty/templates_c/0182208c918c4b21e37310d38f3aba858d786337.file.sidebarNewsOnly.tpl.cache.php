<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 19:55:01
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:100292161954ef7495807106-10080615%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0182208c918c4b21e37310d38f3aba858d786337' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1426186111,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '100292161954ef7495807106-10080615',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef7495832572_17165756',
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef7495832572_17165756')) {function content_54ef7495832572_17165756($_smarty_tpl) {?><div class="sidebar">
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
