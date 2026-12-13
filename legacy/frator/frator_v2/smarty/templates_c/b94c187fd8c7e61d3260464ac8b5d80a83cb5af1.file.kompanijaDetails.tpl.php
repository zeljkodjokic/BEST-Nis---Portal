<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 18:53:02
         compiled from "tpl/kompanijaDetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9627727385f872ceeea3ee8-27451832%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b94c187fd8c7e61d3260464ac8b5d80a83cb5af1' => 
    array (
      0 => 'tpl/kompanijaDetails.tpl',
      1 => 1602472448,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9627727385f872ceeea3ee8-27451832',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f872ceeea5ea0_99208836',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f872ceeea5ea0_99208836')) {function content_5f872ceeea5ea0_99208836($_smarty_tpl) {?><div id="kompHeader">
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
