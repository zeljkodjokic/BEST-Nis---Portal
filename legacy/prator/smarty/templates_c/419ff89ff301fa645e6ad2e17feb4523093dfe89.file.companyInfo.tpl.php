<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:23:24
         compiled from "tpl/companyInfo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18484758535505aeb53cf017-93752419%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '419ff89ff301fa645e6ad2e17feb4523093dfe89' => 
    array (
      0 => 'tpl/companyInfo.tpl',
      1 => 1426436229,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18484758535505aeb53cf017-93752419',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5505aeb55792b2_48757090',
  'variables' => 
  array (
    'edit' => 0,
    'kompanija' => 0,
    'gradovi' => 0,
    'grad' => 0,
    'delatnosti' => 0,
    'delatnost' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5505aeb55792b2_48757090')) {function content_5505aeb55792b2_48757090($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['edit']->value=="false") {?>
	<div class="akijuZaLjubav">
	<span class="ourHeading" id="imeK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
</span>
	<img class="icon" onclick="OnEditCompany()" src="images/edit.png" title="Izmeni podatke"/>
	<img class="icon" onclick="ShowFiles('<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['folder'];?>
', '<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
')" src="images/files.png" title="Preuzimanje i dodavanje fajlova"/>
	</div>
	<table>
		<tr>
			<td>Adresa:</td><td style="width:75%" id="adresaK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['adresa'];?>
</td>
		</tr>
		<tr>
			<td>Telefon:</td><td style="width:75%" id="telefonK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['telefon'];?>
</td>
		</tr>
		<tr>
			<td>Fax:</td><td style="width:75%" id="faxK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['fax'];?>
</td>
		</tr>
		<tr>
			<td>E-mail:</td><td style="width:75%" id="mailK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['email'];?>
</td>
		</tr>
		<tr>
			<td>WebAdresa:</td><td style="width:75%" id="webK"><a href="http://<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['webadresa'];?>
"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['webadresa'];?>
</a></td>
		</tr>
		<tr>
			<td>Grad:</td><td style="width:75%" id="gradK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['gradNaziv'];?>
</td>
		</tr>
		<tr>
			<td>Vrsta medija:</td><td  style="width:75%" id="delatnostK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['delatnost'];?>
</td>
		</tr>
		<tr>
			<td>Opis:</td><td style="width:75%" style="text-align:justify;" id="opisK"><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['opis'];?>
</td>
		</tr>
	</table>
<?php } else { ?>
	<table>
		<tr>
			<td >Ime:</td><td><input id="imeK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['ime'];?>
"/></td>
		</tr>
		<tr>
			<td >Adresa:</td><td><input id="adresaK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['adresa'];?>
"/></td>
		</tr>
		<tr>
			<td>Telefon:</td><td><input id="telefonK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['telefon'];?>
"/></td>
		</tr>
		<tr>
			<td>Fax:</td><td><input id="faxK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['fax'];?>
"/></td>
		</tr>
		<tr>
			<td>E-mail:</td><td><input id="mailK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['email'];?>
"/></td>
		</tr>
		<tr>
			<td>WebAdresa:</td><td><input id="webK" value="<?php echo $_smarty_tpl->tpl_vars['kompanija']->value['webadresa'];?>
"/></td>
		</tr>
		<tr>
			<td>Grad:</td><td>
				<select name="mesto"  id="gradK"> 
				<?php  $_smarty_tpl->tpl_vars['grad'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['grad']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['gradovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['grad']->key => $_smarty_tpl->tpl_vars['grad']->value) {
$_smarty_tpl->tpl_vars['grad']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['grad']->key;
?>
				<option value="<?php echo $_smarty_tpl->tpl_vars['grad']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['grad']->value['id']==$_smarty_tpl->tpl_vars['kompanija']->value['grad']) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['grad']->value['ime'];?>
</option>
				<?php } ?>
			    </select>
			</td>
		</tr>
		<tr>
			<td>Vrsta medija:</td><td>
			     <select name="delatnost" id="delatnostK">
					<?php  $_smarty_tpl->tpl_vars['delatnost'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['delatnost']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['delatnosti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['delatnost']->key => $_smarty_tpl->tpl_vars['delatnost']->value) {
$_smarty_tpl->tpl_vars['delatnost']->_loop = true;
?>
						<option value="<?php echo $_smarty_tpl->tpl_vars['delatnost']->value['naziv'];?>
"><?php echo $_smarty_tpl->tpl_vars['delatnost']->value['naziv'];?>
</option>
					<?php } ?>]
					<option value="Ostalo">Ostalo</option>
				</select>
			</td>
		</tr>
		<tr>
			<td>Opis:</td><td><textarea  cols="50"  rows="8" style="text-align:justify;" id="opisK" value=""><?php echo $_smarty_tpl->tpl_vars['kompanija']->value['opis'];?>
</textarea></td>
		</tr>
		<tr>
			<td>Sačuvaj:</td><td><img class="icon" onclick="OnSaveCompany()" src="images/yes.png"/><img class="icon" onclick="OnNoSaveCompany()" src="images/no.png"/></td>
		</tr>
	</table>
	
<?php }?>
<?php }} ?>
