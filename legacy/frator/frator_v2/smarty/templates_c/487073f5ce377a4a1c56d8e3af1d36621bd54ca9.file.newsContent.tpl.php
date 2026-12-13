<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:07:46
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20205592895f8730622c9621-16932756%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '487073f5ce377a4a1c56d8e3af1d36621bd54ca9' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20205592895f8730622c9621-16932756',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f8730623086c7_48412240',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f8730623086c7_48412240')) {function content_5f8730623086c7_48412240($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
