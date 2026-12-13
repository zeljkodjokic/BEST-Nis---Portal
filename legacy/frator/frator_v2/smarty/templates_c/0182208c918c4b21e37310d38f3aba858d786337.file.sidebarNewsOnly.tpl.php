<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:36:33
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:56844758254e62c9edebca2-86662395%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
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
  'nocache_hash' => '56844758254e62c9edebca2-86662395',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e62c9ee09916_06385764',
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e62c9ee09916_06385764')) {function content_54e62c9ee09916_06385764($_smarty_tpl) {?><div class="sidebar">
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
