<?php /* Smarty version Smarty-3.1.21-dev, created on 2024-03-24 22:04:30
         compiled from "tpl/addComp.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15762737726600955ee458e9-02398249%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2535a4f5294bf54dc75f9be9bcb28f7dd3ddb41f' => 
    array (
      0 => 'tpl/addComp.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '15762737726600955ee458e9-02398249',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'sacuvano' => 0,
    'ime' => 0,
    'telefon' => 0,
    'fax' => 0,
    'email' => 0,
    'delatnosti' => 0,
    'delatnost' => 0,
    'adresa' => 0,
    'gradovi' => 0,
    'grad' => 0,
    'webadresa' => 0,
    'komentar' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6600955ee781e2_74323833',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6600955ee781e2_74323833')) {function content_6600955ee781e2_74323833($_smarty_tpl) {?><h3><?php echo $_smarty_tpl->tpl_vars['sacuvano']->value;?>
</h3>
<form>
    <table>
		<tr>
			<td><label >Ime:</label ></td> 
			<td><INPUT id="ime" type="text" name="ime" value="<?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >   Telefon:</label ></td> 
			<td> <INPUT id="telefon" type="text" name="telefon" value="<?php echo $_smarty_tpl->tpl_vars['telefon']->value;?>
" maxlength="50" style="width:250px" style="width:250px"></td>
		</tr>
		<tr>
			<td>  <label > Fax:</label ></td> 
			<td><INPUT id="fax" type="text" name="fax" value="<?php echo $_smarty_tpl->tpl_vars['fax']->value;?>
" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label > e-mail:</label ></td>
			<td><INPUT id="email" type="text" name="email" value="<?php echo $_smarty_tpl->tpl_vars['email']->value;?>
" maxlength="50" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Delatnost: </label ></td>
			<td>
				<select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="delatnost" id="delatnost">
					<?php  $_smarty_tpl->tpl_vars['delatnost'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['delatnost']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['delatnosti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['delatnost']->key => $_smarty_tpl->tpl_vars['delatnost']->value) {
$_smarty_tpl->tpl_vars['delatnost']->_loop = true;
?>
						<option value="<?php echo $_smarty_tpl->tpl_vars['delatnost']->value['naziv'];?>
"><?php echo $_smarty_tpl->tpl_vars['delatnost']->value['naziv'];?>
</option>
					<?php } ?>
					<option value="Ostalo">Ostalo</option>
				</select>
			</td>
		</tr>
        
		<tr>
			<td><label >  Adresa: </label ></td>
			<td> <INPUT id="adresa" type="text" name="adresa" value="<?php echo $_smarty_tpl->tpl_vars['adresa']->value;?>
" maxlength="255" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Grad: </label ></td>
			<td>
			     <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="mesto"  id="mesto">
				<option value="-1">- Odaberite Mesto -</option> 
				<?php  $_smarty_tpl->tpl_vars['grad'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['grad']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['gradovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['grad']->key => $_smarty_tpl->tpl_vars['grad']->value) {
$_smarty_tpl->tpl_vars['grad']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['grad']->key;
?>
				<option value="<?php echo $_smarty_tpl->tpl_vars['grad']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['grad']->value['ime'];?>
</option>
				<?php } ?>
			    </select> 
			</td>
		</tr>
		<tr>
			<td><label >  Webadresa: </label ></td>
			<td> <INPUT id="webadresa" type="text" name="webadresa" value="<?php echo $_smarty_tpl->tpl_vars['webadresa']->value;?>
" maxlength="255" style="width:250px"></td>
		</tr>
		<tr>
			<td><label >  Opis: </label ></td>
			<td> <textarea class="komentarPolje" id="opis"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</textarea></td></td>
		</tr>
		<tr>
			<td>Sačuvaj:</td>
			<td><img class="icon" onclick="OnAddCompany()" src="images/yes.png"/><img class="icon" onclick="OnAddCompanyCancel()" src="images/no.png"/></td>
		</tr>
	</table>
	
</form>

<div id="content" class="content">
    <h3>Link ka listi predloženih kompanija</h3>
    <div id="kompanije-spreadsheet-wrapper">
        <div id="kompanija-spreadsheet-container">
            <p class="kompanija-spreadsheet-text">
                <a href="https://docs.google.com/spreadsheets/d/1l0tt7x2V1IuNdx7kmnBXHz3gmRI_pgPJIlY67XVrUak/edit?usp=sharing">
                    Link ka tabeli
                </a>
            </p>
        </div>
    </div>
</div><?php }} ?>
