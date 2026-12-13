<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-10-22 19:46:53
         compiled from "tpl/dokumenta.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3234007225629210d3e7e91-66758495%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0927c8d29ee5425441b8a30d8b8dd344d7f22f2b' => 
    array (
      0 => 'tpl/dokumenta.tpl',
      1 => 1445531913,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3234007225629210d3e7e91-66758495',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'ime' => 0,
    'idk' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5629210d457b92_13631266',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5629210d457b92_13631266')) {function content_5629210d457b92_13631266($_smarty_tpl) {?><div id="fajlovi">
<img class="icon" src="images/back.png" title="Nazad na <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
" onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['idk']->value;?>
')"/><span id="ourHeading"><?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
</span><br><br>
<?php echo $_smarty_tpl->getSubTemplate ('dokumentaTable.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div><?php }} ?>
