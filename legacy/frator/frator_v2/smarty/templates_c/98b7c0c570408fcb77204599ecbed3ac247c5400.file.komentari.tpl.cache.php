<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-12 20:02:14
         compiled from "tpl/komentari.tpl" */ ?>
<?php /*%%SmartyHeaderCode:191149640254fb360614aef2-58560465%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '98b7c0c570408fcb77204599ecbed3ac247c5400' => 
    array (
      0 => 'tpl/komentari.tpl',
      1 => 1426186105,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '191149640254fb360614aef2-58560465',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54fb36062164e1_28007047',
  'variables' => 
  array (
    'sviDogadjaji' => 0,
    'event' => 0,
    'selectedEventId' => 0,
    'sviProjekti' => 0,
    'event1' => 0,
    'komentar' => 0,
    'fromComment' => 0,
    'maxComment' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54fb36062164e1_28007047')) {function content_54fb36062164e1_28007047($_smarty_tpl) {?>
<h3>Komentari:</h3>
<br>
<label>Za dešavanje:</label> <select name="sviEventi"  id="sviEventi" onchange="FilterCommentsForCompany(this.value)">
			<option value="sva">Sva dešavanja</option>
			<optgroup label="Dogadjaji">
			<?php  $_smarty_tpl->tpl_vars['event'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['sviDogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event']->key => $_smarty_tpl->tpl_vars['event']->value) {
$_smarty_tpl->tpl_vars['event']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['event']->key;
?>
				<option value="d<?php echo $_smarty_tpl->tpl_vars['event']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['selectedEventId']->value==("d").($_smarty_tpl->tpl_vars['event']->value['id'])) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['event']->value['naziv'];?>
</option>
			<?php } ?>
			</optgroup>
			<optgroup label="Projekti">
			<?php  $_smarty_tpl->tpl_vars['event1'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event1']->_loop = false;
 $_smarty_tpl->tpl_vars['i1'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['sviProjekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event1']->key => $_smarty_tpl->tpl_vars['event1']->value) {
$_smarty_tpl->tpl_vars['event1']->_loop = true;
 $_smarty_tpl->tpl_vars['i1']->value = $_smarty_tpl->tpl_vars['event1']->key;
?>
				<option value="p<?php echo $_smarty_tpl->tpl_vars['event1']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['selectedEventId']->value==("p").($_smarty_tpl->tpl_vars['event1']->value['id'])) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['event1']->value['naziv'];?>
</option>
			<?php } ?>
			</optgroup>
		</select>
		<br>
		<br>
<form><table>
	<tr>
		<td>Dodaj komentar:
		<select id="tipKom">
			<option value="regular">Regularni komentar</option>
			<option value="info">Važna informacija</option>
			<option value="uspesno">Uspešni pregovori</option>
			<option value="neuspesno">Neuspešni pregovori</option>
		</select>
		<textarea class="komentarPolje" id="newKom"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</textarea></td>
		<td><img class="icon" onclick="OnNewComentar()" src="images/yes.png"/></td>
	</tr>
</table></form>
		<form id="komentariKompanija">
			<?php echo $_smarty_tpl->getSubTemplate ('komentariWrapper.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

		</form>
	<input id="fromComment" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['fromComment']->value;?>
"/>
	<input id="maxComment" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['maxComment']->value;?>
"/>
</table></form>
<br>

<label class="icon" onclick="MoreComments()" id="newPageSelected">Još komentara...</label><?php }} ?>
