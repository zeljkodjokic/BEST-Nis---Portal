<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-03 11:59:21
         compiled from "tpl/kompanijaDodaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5379604975fa13809487dd5-22251092%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '677a2b6fc999cbdbee586364c71bb83ab6647b77' => 
    array (
      0 => 'tpl/kompanijaDodaj.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5379604975fa13809487dd5-22251092',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa138094923a4_98490553',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa138094923a4_98490553')) {function content_5fa138094923a4_98490553($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('addComp.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNewsOnly.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
