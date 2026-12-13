<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:07:46
         compiled from "tpl/news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8055543905f873062318ff7-75382046%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7ff6479ff6240cf4afe51db0c18f6c1e75a623c1' => 
    array (
      0 => 'tpl/news.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '8055543905f873062318ff7-75382046',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f873062319ab8_59378771',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f873062319ab8_59378771')) {function content_5f873062319ab8_59378771($_smarty_tpl) {?><h3>Vesti</h3>
<br>
<div id="newsPage">
	<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>
<?php }} ?>
