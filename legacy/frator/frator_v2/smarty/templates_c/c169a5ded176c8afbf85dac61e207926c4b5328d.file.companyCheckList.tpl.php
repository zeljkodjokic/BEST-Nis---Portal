<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-05-10 15:59:01
         compiled from "tpl/companyCheckList.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16343545365628f5f739a758-67895002%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c169a5ded176c8afbf85dac61e207926c4b5328d' => 
    array (
      0 => 'tpl/companyCheckList.tpl',
      1 => 1462810519,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16343545365628f5f739a758-67895002',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5628f5f7427858_00522198',
  'variables' => 
  array (
    'kompanije' => 0,
    'kompanija' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5628f5f7427858_00522198')) {function content_5628f5f7427858_00522198($_smarty_tpl) {?><form id='companyCheckLisForm' name="companies" action="eventKompanije.php" method="get">
	<?php  $_smarty_tpl->tpl_vars['kompanija'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['kompanija']->_loop = false;
 $_smarty_tpl->tpl_vars['i1'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['kompanije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['kompanija']->key => $_smarty_tpl->tpl_vars['kompanija']->value) {
$_smarty_tpl->tpl_vars['kompanija']->_loop = true;
 $_smarty_tpl->tpl_vars['i1']->value = $_smarty_tpl->tpl_vars['kompanija']->key;
?>
		<div class="compListDiv">
		<input type="checkbox" name="kompanije" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['kompanija']->value['selected']=="true") {?> checked <?php }?>>
			<a onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['id'];?>
')" class="canClick"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
</a>
			<span class="delegation" style="color:red">
			<?php if ($_smarty_tpl->tpl_vars['kompanija']->value['clan']!='') {?>
			(<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['clan'];?>
)
			<?php }?>
			</span>
			<input type="hidden" name="delegation" class="delegationId" value='<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['clanId'];?>
'/>
			<input type="hidden" name="delatnost" class="delatnostId" value='<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['delatnost'];?>
'/>
			<input type="hidden" name="grad" class="gradId" value='<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['grad'];?>
'/>
		</input>
		</div>
	<?php } ?>
</form><?php }} ?>
