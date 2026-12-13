<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-24 12:38:48
         compiled from "tpl/komentariKompanija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18121556325fe47dc81c0e34-23154544%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1470fa01dbb466e0299b3db5288e30687824af53' => 
    array (
      0 => 'tpl/komentariKompanija.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18121556325fe47dc81c0e34-23154544',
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
  'unifunc' => 'content_5fe47dc81d38d4_68663070',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe47dc81d38d4_68663070')) {function content_5fe47dc81d38d4_68663070($_smarty_tpl) {?><?php  $_smarty_tpl->tpl_vars['komentar'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['komentar']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['komentari2']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['komentar']->key => $_smarty_tpl->tpl_vars['komentar']->value) {
$_smarty_tpl->tpl_vars['komentar']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['komentar']->key;
?>
	<tr>
	<?php if (($_smarty_tpl->tpl_vars['komentar']->value['clan']['id']==$_smarty_tpl->tpl_vars['podaciOclanu']->value['id'])) {?>
		<td><br class="clanKomentar"><?php if ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="info") {?>
			<img src="images/info.png" title="Važna informacija"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="uspesno") {?>
			<img src="images/happy.png" title="Uspešni pregovori"/>
		<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="neuspesno") {?>
			<img src="images/sad.png" title="Neuspešni pregovori"/>
		<span class="clanKomentar"><?php }
echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak']!='') {?> - <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak'];
}?>, <?php echo $_smarty_tpl->tpl_vars['komentar']->value['datum'];?>
 <?php if (($_smarty_tpl->tpl_vars['komentar']->value['event']['naziv']!='')) {?>(<?php echo $_smarty_tpl->tpl_vars['komentar']->value['event']['naziv'];?>
)<?php }?></span><br>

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
		<span class="clanKomentar"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak']!='') {?> - <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak'];
}?>, <?php echo $_smarty_tpl->tpl_vars['komentar']->value['datum'];?>
 <?php if (($_smarty_tpl->tpl_vars['komentar']->value['event']['naziv']!='')) {?>(<?php echo $_smarty_tpl->tpl_vars['komentar']->value['event']['naziv'];?>
)<?php }?></span><br>
		<span class="komentratText"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</span></td><td></td>
	<?php }?>
	</tr>
<?php } ?>
<?php }} ?>
