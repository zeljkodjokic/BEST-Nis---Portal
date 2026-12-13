<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-12-09 17:52:12
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7171293866b19954cc29a58-35881711%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '517d5df8d189a5c3bad0ab8371c3a196e59fd48e' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1796048801,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7171293866b19954cc29a58-35881711',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6b19954cc829a4_35192916',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6b19954cc829a4_35192916')) {function content_6b19954cc829a4_35192916($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
