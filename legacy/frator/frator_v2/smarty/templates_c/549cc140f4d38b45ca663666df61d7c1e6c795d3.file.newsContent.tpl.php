<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-05-10 20:32:51
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1318640195628be3c1960f9-25376936%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '549cc140f4d38b45ca663666df61d7c1e6c795d3' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1462905150,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1318640195628be3c1960f9-25376936',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628be3c2b8d91_96087658',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628be3c2b8d91_96087658')) {function content_5628be3c2b8d91_96087658($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
