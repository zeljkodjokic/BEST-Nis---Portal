<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 19:55:01
         compiled from "tpl/kompanijaDodaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:53581077554ef749562a470-73425318%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cebd1d056f4d943ad13c36ef6177e7f3b1ca7569' => 
    array (
      0 => 'tpl/kompanijaDodaj.tpl',
      1 => 1426186108,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '53581077554ef749562a470-73425318',
  'function' => 
  array (
  ),
  'cache_lifetime' => 7200,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74956de5a0_50658962',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74956de5a0_50658962')) {function content_54ef74956de5a0_50658962($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('addComp.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNewsOnly.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>



<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
