<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:19:24
         compiled from "tpl/kompanijaDodaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2606900055505939e24c677-43505169%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cc87e81d5ec70f0df0b4cbaeec8a755776da68f1' => 
    array (
      0 => 'tpl/kompanijaDodaj.tpl',
      1 => 1426436231,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2606900055505939e24c677-43505169',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5505939e3042f6_66946874',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5505939e3042f6_66946874')) {function content_5505939e3042f6_66946874($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('addComp.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>

<?php echo $_smarty_tpl->getSubTemplate ('sidebarNewsOnly.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
