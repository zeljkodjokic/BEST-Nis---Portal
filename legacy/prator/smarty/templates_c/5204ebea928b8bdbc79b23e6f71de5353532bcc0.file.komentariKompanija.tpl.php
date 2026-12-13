<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-06 11:04:41
         compiled from "tpl/komentariKompanija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8695908865fa51fb98f1b52-99983381%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5204ebea928b8bdbc79b23e6f71de5353532bcc0' => 
    array (
      0 => 'tpl/komentariKompanija.tpl',
      1 => 1602695215,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '8695908865fa51fb98f1b52-99983381',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'komentari2' => 0,
    'komentar' => 0,
    'podaciOclanu' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa51fb9903594_57476948',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa51fb9903594_57476948')) {function content_5fa51fb9903594_57476948($_smarty_tpl) {?><?php  $_smarty_tpl->tpl_vars['komentar'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['komentar']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['komentari2']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['komentar']->key => $_smarty_tpl->tpl_vars['komentar']->value) {
$_smarty_tpl->tpl_vars['komentar']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['komentar']->key;
?>
	<tr>
	<?php if (($_smarty_tpl->tpl_vars['komentar']->value['clan']['id']==$_smarty_tpl->tpl_vars['podaciOclanu']->value['id'])) {?>
		<td><br><?php if ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="info") {?>
			<img src="images/info.png" title="Važna informacija"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="uspesno") {?>
			<img src="images/happy.png" title="Uspešni pregovori"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="neuspesno") {?>
			<img src="images/sad.png" title="Neuspešni pregovori"/>
		<?php }
echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak']!='') {?> - <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak'];
}?>, <?php echo $_smarty_tpl->tpl_vars['komentar']->value['datum'];?>
 <?php if (($_smarty_tpl->tpl_vars['komentar']->value['event']['naziv']!='')) {?>(<?php echo $_smarty_tpl->tpl_vars['komentar']->value['event']['naziv'];?>
)<?php }?><br>
		
		<br><span class="komentratText"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</span></td>
		<td><img class="icon" onclick="OnDeleteComentar(<?php echo $_smarty_tpl->tpl_vars['komentar']->value['id'];?>
)" src="images/no.png"/></td>
	<?php } else { ?>
		<td><br>
		<?php if ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="info") {?>
			<img src="images/info.png" title="Važna informacija"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="uspesno") {?>
			<img src="images/happy.png" title="Uspešni pregovori"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="neuspesno") {?>
			<img src="images/sad.png" title="Neuspešni pregovori"/>
		<?php }?>
		<?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak']!='') {?> - <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak'];
}?>, <?php echo $_smarty_tpl->tpl_vars['komentar']->value['datum'];?>
 <?php if (($_smarty_tpl->tpl_vars['komentar']->value['event']['naziv']!='')) {?>(<?php echo $_smarty_tpl->tpl_vars['komentar']->value['event']['naziv'];?>
)<?php }?><br>
		<span class="komentratText"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</span></td><td></td>
	<?php }?>
	</tr>
<?php } ?>
<?php }} ?>
