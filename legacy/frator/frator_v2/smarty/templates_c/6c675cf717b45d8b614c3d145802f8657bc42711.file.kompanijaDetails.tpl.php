<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-08-23 18:06:58
         compiled from "tpl/kompanijaDetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:206953401657322e7fa72b58-43178524%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6c675cf717b45d8b614c3d145802f8657bc42711' => 
    array (
      0 => 'tpl/kompanijaDetails.tpl',
      1 => 1471968408,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '206953401657322e7fa72b58-43178524',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_57322e7fb064d5_27066705',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57322e7fb064d5_27066705')) {function content_57322e7fb064d5_27066705($_smarty_tpl) {?><div id="kompHeader">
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
