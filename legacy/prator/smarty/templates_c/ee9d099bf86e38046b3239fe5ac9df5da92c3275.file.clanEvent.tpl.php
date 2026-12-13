<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 21:38:36
         compiled from "tpl/clanEvent.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1563026035550593ee06d5e4-12255586%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ee9d099bf86e38046b3239fe5ac9df5da92c3275' => 
    array (
      0 => 'tpl/clanEvent.tpl',
      1 => 1426439094,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1563026035550593ee06d5e4-12255586',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593ee60ad84_97565787',
  'variables' => 
  array (
    'jeOdgovoranZaDogadja' => 0,
    'dogadjaji' => 0,
    'event' => 0,
    'projekti' => 0,
    'event1' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'delatnosti' => 0,
    'delatnost' => 0,
    'gradovi' => 0,
    'grad' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593ee60ad84_97565787')) {function content_550593ee60ad84_97565787($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php if ($_smarty_tpl->tpl_vars['jeOdgovoranZaDogadja']->value=='true') {?>
<div id="StokaPokvarena">
	<style>
		.ui-button { margin-left: -1px; }
		.ui-button-icon-only .ui-button-text { padding: 0.35em; } 
		.ui-autocomplete-input { margin: 0; padding: 0.48em 0 0.47em 0.45em; }
	</style>
<br><div id="poruka"></div><br>
	<table >
		<tr style='margin-left:0px;'>
			<td style="border-bottom:0px solid;padding-left:0px;"><label style=>Izaberite dogadjaj ili projekat:</label><br/>
				<?php echo '<script'; ?>
>
					ClanEventAutocomplete();
					$(function() {
						$( "#eventiClan" ).combobox();
						$( "#toggle" ).click(function() {
							$( "#eventiClan" ).toggle();
						});
								
					});
				<?php echo '</script'; ?>
>
				<div class="ui-widget">
					<select name="eventiClan"  id="eventiClan">
						  <!--<optgroup label="Dogadjaji">-->
						<?php  $_smarty_tpl->tpl_vars['event'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event']->key => $_smarty_tpl->tpl_vars['event']->value) {
$_smarty_tpl->tpl_vars['event']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['event']->key;
?>
							<option value="d<?php echo $_smarty_tpl->tpl_vars['event']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['event']->value['naziv'];?>
</option>
						<?php } ?>
						   <!--</optgroup>
						  <optgroup label="Projekti">-->
						<?php  $_smarty_tpl->tpl_vars['event1'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event1']->_loop = false;
 $_smarty_tpl->tpl_vars['i1'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event1']->key => $_smarty_tpl->tpl_vars['event1']->value) {
$_smarty_tpl->tpl_vars['event1']->_loop = true;
 $_smarty_tpl->tpl_vars['i1']->value = $_smarty_tpl->tpl_vars['event1']->key;
?>
							<option value="p<?php echo $_smarty_tpl->tpl_vars['event1']->value['id'];?>
" ><?php echo $_smarty_tpl->tpl_vars['event1']->value['naziv'];?>
</option>
						<?php } ?>
						  <!--</optgroup>-->
					</select>
				</div>
			</td>
			<td style="border-bottom:0px solid"><label>Izaberite člana:</label><br/>
				<?php echo '<script'; ?>
>
					//ClanEventAutocomplete
					$(function() {
						$( "#clanovi" ).combobox();
						$( "#toggle" ).click(function() {
							$( "#clanovi" ).toggle();
							//$( "#clanovi" ).autocomplete( "option", "disabled", true );
						});
								
					});
				<?php echo '</script'; ?>
>
				<div class="ui-widget">
					<select name="clanovi" id="clanovi" onchange="prikaziSveKompanijeEventClan(document.getElementById('eventiClan').value, this.value)">
						<option value="-2">Odbijeno</option> <!--value -2 za odbijene kompanije-->
						<?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>
						<option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['clan']->value['nadimak']!='') {?>- <?php echo $_smarty_tpl->tpl_vars['clan']->value['nadimak'];
}?></option>
						<?php } ?>
					</select>
				</div>
			</td>
		</tr>
	</table>
	
	<br>
	<label>Filtriranje medija:</label><br>
	<div class="line"></div>
	<table style="width:100%;border-bottom:0px;">
	  <tr>
		    <td style="border-bottom:0px;">
		    <label>Naziv medija:</label><br>
		    <input type="text" value="" class="ui-autocomplete-input" id="searchInput" name="searchInput" onkeyup="FilterCompaniesOverall2()"/>
		    </td>
		    <td style="border-bottom:0px;">
		    <!--<label>Vrsta medija: </label><br>
				<select name="delatnost" id="delatnost" onchange="FilterCompaniesOverall2()">
						<option value="-1">- Sve delatnosti -</option>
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
		    <td style="border-bottom:0px;">
			   <label>Grad: </label><br>
			      <select name="mesto"  id="mesto" onchange="FilterCompaniesOverall2()"> 
				<option value="-1">- Nebitno -</option> 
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
	            <td style="border-bottom:0px;">
			      <label>Samo delegirane članu: </label>
			      <input id="delegatedClan" type="checkbox" onchange="FilterCompaniesOverall2()"/>
		    </td>
		     <td style="border-bottom:0px;">
			      <label>Samo nedelegirani mediji: </label>
			      <input id="notDelegated" type="checkbox" onchange="FilterCompaniesOverall2()"/>
		    </td>-->
	  </tr>
	</table>
	<div class="line"></div>
	<br><br>
	Selektuj sve medije <input type="checkbox" onchange="SelectAllCompanies(this)"/> | 
	Prikaži delegirane članove: <input id="delegationCheck" type="checkbox" onchange="ShowDelegation(this)" checked/>
	<div class="line"></div>
	<div id="companyCheckList">
		<?php echo $_smarty_tpl->getSubTemplate ('companyCheckList.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

	</div>
	<br>
	<div style="clear:both">
	Sačuvaj izmene: <img class="icon" onclick="SaveEventCompanyClanRel()" src="images/yes.png"/><img class="icon" onclick="prikaziSveKompanijeEventClan(document.getElementById('eventiClan').value, document.getElementById('clanovi').value)" src="images/no.png"/>
	</div>
</div>
<?php } else { ?>
<?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['foo'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['name'] = 'foo';
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = (int) 0;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] = is_array($_loop=20) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] = ((int) 2) == 0 ? 1 : (int) 2;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'];
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] < 0)
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = max($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? 0 : -1, $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start']);
else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = min($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop']-1);
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] = min(ceil(($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start']+1)/abs($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'])), $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['max']);
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total']);
?>
  <br>
<?php endfor; endif; ?>
<center><h3>Trenutno niste odgovorni ni za jedan dogadjaj ili projekat!</h3><br></center>
<?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['foo'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['name'] = 'foo';
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = (int) 0;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] = is_array($_loop=20) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] = ((int) 2) == 0 ? 1 : (int) 2;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'];
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] < 0)
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = max($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? 0 : -1, $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start']);
else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] = min($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop']-1);
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] = min(ceil(($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['loop'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start']+1)/abs($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'])), $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['max']);
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['foo']['total']);
?>
  <br>
<?php endfor; endif; ?>
<?php }?>



<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php }} ?>
