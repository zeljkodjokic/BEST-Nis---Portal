<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-06 11:04:41
         compiled from "tpl/kompanijaDetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14264198825fa51fb984df15-88050551%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3b44e0c7a83948cc35c8cda3765dec90148aa3e2' => 
    array (
      0 => 'tpl/kompanijaDetails.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14264198825fa51fb984df15-88050551',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa51fb98a6a28_02080863',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa51fb98a6a28_02080863')) {function content_5fa51fb98a6a28_02080863($_smarty_tpl) {?><div id="kompHeader">
	<div id="kompInfo">
		<?php echo $_smarty_tpl->getSubTemplate ('companyInfo.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<div id="kontaktInfo">
		<?php echo $_smarty_tpl->getSubTemplate ('contactInfo.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
</div>

<div id="realContent">

<?php echo $_smarty_tpl->getSubTemplate ('komentari.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


</div><?php }} ?>
