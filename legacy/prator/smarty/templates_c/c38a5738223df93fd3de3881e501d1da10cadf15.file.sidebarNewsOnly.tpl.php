<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:19:24
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1044405852550593e3af50a4-07725908%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c38a5738223df93fd3de3881e501d1da10cadf15' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1426436233,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1044405852550593e3af50a4-07725908',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593e3b3b040_83482122',
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593e3b3b040_83482122')) {function content_550593e3b3b040_83482122($_smarty_tpl) {?><div class="sidebar">
	<h4>PR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
