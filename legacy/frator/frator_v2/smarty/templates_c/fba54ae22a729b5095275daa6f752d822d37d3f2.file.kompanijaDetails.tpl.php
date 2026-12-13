<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:08:18
         compiled from "tpl/kompanijaDetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:135540151454e62e6405f2c6-83167457%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fba54ae22a729b5095275daa6f752d822d37d3f2' => 
    array (
      0 => 'tpl/kompanijaDetails.tpl',
      1 => 1426186107,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '135540151454e62e6405f2c6-83167457',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e62e64167303_14458789',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e62e64167303_14458789')) {function content_54e62e64167303_14458789($_smarty_tpl) {?><div id="kompHeader">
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
