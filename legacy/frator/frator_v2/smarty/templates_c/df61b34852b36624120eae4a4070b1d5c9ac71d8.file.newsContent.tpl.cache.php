<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:07:08
         compiled from "tpl/newsContent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:21514308054ef74931926f3-12772124%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'df61b34852b36624120eae4a4070b1d5c9ac71d8' => 
    array (
      0 => 'tpl/newsContent.tpl',
      1 => 1426186109,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '21514308054ef74931926f3-12772124',
  'function' => 
  array (
  ),
  'cache_lifetime' => 7200,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74932a4c92_92370536',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74932a4c92_92370536')) {function content_54ef74932a4c92_92370536($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('news.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNews.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
