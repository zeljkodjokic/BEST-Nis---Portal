<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 18:52:55
         compiled from "tpl/news.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2166134395f872ce7096d77-38075024%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '49d47900d2a0dfe26def114c8b33ca468a3ed37b' => 
    array (
      0 => 'tpl/news.tpl',
      1 => 1602472448,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2166134395f872ce7096d77-38075024',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f872ce7097820_68201321',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f872ce7097820_68201321')) {function content_5f872ce7097820_68201321($_smarty_tpl) {?><h3>Vesti</h3>
<br>
<div id="newsPage">
	<?php echo $_smarty_tpl->getSubTemplate ('newsDiv.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>
<?php }} ?>
