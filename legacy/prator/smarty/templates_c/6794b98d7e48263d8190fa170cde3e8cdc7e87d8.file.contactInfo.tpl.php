<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:23:24
         compiled from "tpl/contactInfo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6785424465505aeb55a81b6-46502113%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6794b98d7e48263d8190fa170cde3e8cdc7e87d8' => 
    array (
      0 => 'tpl/contactInfo.tpl',
      1 => 1426436229,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '6785424465505aeb55a81b6-46502113',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5505aeb57272a2_39544366',
  'variables' => 
  array (
    'state' => 0,
    'kontaktosobe' => 0,
    'osoba' => 0,
    'trazenaosoba' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5505aeb57272a2_39544366')) {function content_5505aeb57272a2_39544366($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['state']->value==0) {?>
<div class="akijuZaLjubav">
	<label>Kontakt osoba:</label>
		<select id="contacts" name="frmOsobe" onchange="OnChangeContact()">
			<?php  $_smarty_tpl->tpl_vars['osoba'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['osoba']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['kontaktosobe']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['osoba']->key => $_smarty_tpl->tpl_vars['osoba']->value) {
$_smarty_tpl->tpl_vars['osoba']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['osoba']->key;
?>
				<option value="<?php echo $_smarty_tpl->tpl_vars['osoba']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['osoba']->value['id']==$_smarty_tpl->tpl_vars['trazenaosoba']->value['id']) {?> selected <?php }?>><?php echo $_smarty_tpl->tpl_vars['osoba']->value['ime'];?>
</option>
			<?php } ?>
		</select>	
		
	<?php if (count($_smarty_tpl->tpl_vars['kontaktosobe']->value)>0) {?>
	<img class="icon" onclick="OnEditContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/edit.png" title="Izmeni podatke"/>
	<img class="icon" onclick="OnDeleteContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/no.png" title="Obriši"/>
	<img class="icon" onclick="OnAddContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/new.png" title="Dodaj kontakt osobu"/>
	<?php } else { ?>
	<img class="icon" onclick="OnAddContact(-1)" src="images/new.png" title="Dodaj kontakt osobu"/>
	<?php }?>
</div>
<table>
	<tr><td>Telefon:</td><td><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['telefon'];?>
</td></tr>
	<tr><td>E-mail:</td><td><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['email'];?>
</td></tr>
	<tr><td>Funkcija:</td><td><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['funkcija'];?>
</td></tr>
	<tr><td>Napomena:</td><td><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['napomena'];?>
</td></tr>
</table>
<?php } elseif ($_smarty_tpl->tpl_vars['state']->value==1) {?>
<table>
	<tr><td>Ime:</td><td><input id="imeC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['ime'];?>
"/></td></tr>
	<tr><td>Telefon:</td><td><input id="telC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['telefon'];?>
"/></td></tr>
	<tr><td>E-mail:</td><td><input id="mailC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['email'];?>
"/></td></tr>
	<tr><td>Funkcija:</td><td><input id="funC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['funkcija'];?>
"/></td></tr>
	<tr><td>Napomena:</td><td><input id="napC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['napomena'];?>
"/></td></tr>
	<tr><td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/yes.png"/><img class="icon" onclick="OnNoSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/no.png"/></td></tr>
</table>
<?php } elseif ($_smarty_tpl->tpl_vars['state']->value==2) {?>
<table>
	<tr><td>Ime:</td><td><input id="imeC" value=""/></td></tr>
	<tr><td>Telefon:</td><td><input id="telC" value=""/></td></tr>
	<tr><td>E-mail:</td><td><input id="mailC" value=""/></td></tr>
	<tr><td>Funkcija:</td><td><input id="funC" value=""/></td></tr>
	<tr><td>Napomena:</td><td><input id="napC" value=""/></td></tr>
	<tr><td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveContact(-1)" src="images/yes.png"/><img class="icon" onclick="OnNoSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/no.png"/></td></tr>
</table>
<?php }?>
<?php }} ?>
