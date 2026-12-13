<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-09-06 22:42:44
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15423070825732e54994e3f2-33178197%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aea9d869814106b6930a0faa84edd81e539c9d63' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1471968410,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '15423070825732e54994e3f2-33178197',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5732e54995ed02_25458264',
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5732e54995ed02_25458264')) {function content_5732e54995ed02_25458264($_smarty_tpl) {?><div class="sidebar">
	<h4>FR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
