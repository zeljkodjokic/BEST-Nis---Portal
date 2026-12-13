<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-03 11:59:21
         compiled from "tpl/sidebarNewsOnly.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1679994175fa138094a2a98-69826819%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '14af8853faa2c10bcf986e73a653ccf8a034eec7' => 
    array (
      0 => 'tpl/sidebarNewsOnly.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1679994175fa138094a2a98-69826819',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa138094a4984_52798830',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa138094a4984_52798830')) {function content_5fa138094a4984_52798830($_smarty_tpl) {?><div class="sidebar">
	<h4>PR vesti <img class="icon" src="images/refresh.png" onclick="goToNewsPage('1', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')"/> </h4>
	<br>
	<div id="newsPage">
		<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</div><?php }} ?>
