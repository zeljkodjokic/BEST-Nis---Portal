<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-14 13:41:37
         compiled from "tpl/dokumenta.tpl" */ ?>
<?php /*%%SmartyHeaderCode:82780967456291f49b5ea90-72526560%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f37f3fb5194523c81cf7869131859ced4547b199' => 
    array (
      0 => 'tpl/dokumenta.tpl',
      1 => 1447439808,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '82780967456291f49b5ea90-72526560',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_56291f49bd00e0_42789506',
  'variables' => 
  array (
    'ime' => 0,
    'idk' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56291f49bd00e0_42789506')) {function content_56291f49bd00e0_42789506($_smarty_tpl) {?><div id="fajlovi">
<img class="icon" src="images/back.png" title="Nazad na <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
" onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['idk']->value;?>
')"/><span id="ourHeading"><?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
</span><br><br>
<?php echo $_smarty_tpl->getSubTemplate ('dokumentaTable.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div><?php }} ?>
