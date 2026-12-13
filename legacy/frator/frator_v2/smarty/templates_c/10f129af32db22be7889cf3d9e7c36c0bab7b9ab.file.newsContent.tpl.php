<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 18:52:55
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14064952095f872ce7035a94-64592575%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '10f129af32db22be7889cf3d9e7c36c0bab7b9ab' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1602472448,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14064952095f872ce7035a94-64592575',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f872ce70863a3_63001802',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f872ce70863a3_63001802')) {function content_5f872ce70863a3_63001802($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
