<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:08:18
         compiled from "tpl/komentariKompanija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:61418553654e62e646df371-82463618%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3c3f9432058a4ddd3da5866fe3a75b920997ea84' => 
    array (
      0 => 'tpl/komentariKompanija.tpl',
      1 => 1426186106,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '61418553654e62e646df371-82463618',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e62e648c25e5_75787925',
  'variables' => 
  array (
    'komentari2' => 0,
    'komentar' => 0,
    'podaciOclanu' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e62e648c25e5_75787925')) {function content_54e62e648c25e5_75787925($_smarty_tpl) {?><?php  $_smarty_tpl->tpl_vars['komentar'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['komentar']->_loop = false;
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
