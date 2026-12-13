<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:22:37
         compiled from "tpl/kompanija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2013174883550593d7ac26f5-87457226%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c7d6abe8a968a57d21cb162166dfe1e304a53746' => 
    array (
      0 => 'tpl/kompanija.tpl',
      1 => 1426436231,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2013174883550593d7ac26f5-87457226',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593d7be3741_03205332',
  'variables' => 
  array (
    'dodeljeneKompanije' => 0,
    'kompanija' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593d7be3741_03205332')) {function content_550593d7be3741_03205332($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>




<div id="content" class="content">

	<?php if ($_smarty_tpl->tpl_vars['dodeljeneKompanije']->value=="Trenutno nemate dodeljenih medija!") {?>

		<h3><?php echo $_smarty_tpl->tpl_vars['dodeljeneKompanije']->value;?>
</h3><br>

	<?php } elseif ($_smarty_tpl->tpl_vars['dodeljeneKompanije']->value!='') {?>

		<h3>Trenutno dodeljeni mediji:</h3><br>

		<?php  $_smarty_tpl->tpl_vars['kompanija'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['kompanija']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dodeljeneKompanije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['kompanija']->key => $_smarty_tpl->tpl_vars['kompanija']->value) {
$_smarty_tpl->tpl_vars['kompanija']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['kompanija']->key;
?>

			<div class="canClick" onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['id'];?>
')"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
</div><br>

		<?php } ?>

	<?php } else { ?>

	<?php echo $_smarty_tpl->getSubTemplate ('kompanijaDetails.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


	<?php }?>

</div>



<?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>






<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>


<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php }} ?>
