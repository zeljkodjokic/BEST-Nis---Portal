<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:07:52
         compiled from "tpl/news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:655364645f873068704c83-57797741%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3bf0b4cc7de28e614f01355125a87a8f7a3b16a6' => 
    array (
      0 => 'tpl/news.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '655364645f873068704c83-57797741',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f873068705739_59030360',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f873068705739_59030360')) {function content_5f873068705739_59030360($_smarty_tpl) {?><h3>Vesti</h3>
<br>
<div id="newsPage">
	<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>
<?php }} ?>
