<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-08-23 18:06:55
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:73611818657322d3e9798a1-12063887%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6a3a050825bc9972005b4edfa528e613d4738298' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1471968409,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '73611818657322d3e9798a1-12063887',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_57322d3ea88633_28896368',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57322d3ea88633_28896368')) {function content_57322d3ea88633_28896368($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
