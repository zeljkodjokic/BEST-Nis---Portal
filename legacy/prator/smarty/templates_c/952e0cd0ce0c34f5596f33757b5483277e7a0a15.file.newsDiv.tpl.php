<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-03-15 17:18:07
         compiled from "tpl/newsDiv.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1272645380550593d5403f61-26412729%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '952e0cd0ce0c34f5596f33757b5483277e7a0a15' => 
    array (
      0 => 'tpl/newsDiv.tpl',
      1 => 1426436232,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1272645380550593d5403f61-26412729',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_550593d563d547_38533779',
  'variables' => 
  array (
    'komentari' => 0,
    'komentar' => 0,
    'brStr' => 0,
    'selectedPage' => 0,
    'page' => 0,
    'newsMax' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_550593d563d547_38533779')) {function content_550593d563d547_38533779($_smarty_tpl) {?><table>
	<?php  $_smarty_tpl->tpl_vars['komentar'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['komentar']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['komentari']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['komentar']->key => $_smarty_tpl->tpl_vars['komentar']->value) {
$_smarty_tpl->tpl_vars['komentar']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['komentar']->key;
?>
		<tr>
			<td><br><?php if ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="info") {?>
				<img src="images/info.png" title="Važna informacija"/>
			<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="uspesno") {?>
				<img src="images/happy.png" title="Uspešni pregovori"/>
			<?php } elseif ($_smarty_tpl->tpl_vars['komentar']->value['tip']=="neuspesno") {?>
				<img src="images/sad.png" title="Neuspešni pregovori"/>
			<?php }?>
			<span class="komentratDetaljiText"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['prezime'];
if ($_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak']!='') {?> - <?php echo $_smarty_tpl->tpl_vars['komentar']->value['clan']['nadimak'];
}?>, <?php echo $_smarty_tpl->tpl_vars['komentar']->value['datum'];?>
 <?php if ($_smarty_tpl->tpl_vars['komentar']->value['event']['naziv']!='') {?> (<?php echo $_smarty_tpl->tpl_vars['komentar']->value['event']['naziv'];?>
) <?php }?><br></span>
			<div class="canClick" onclick="ShowCompany('<?php echo $_smarty_tpl->tpl_vars['komentar']->value['kompanija']['id'];?>
')"><strong>[ <?php echo $_smarty_tpl->tpl_vars['komentar']->value['kompanija']['ime'];?>
 ] </strong></div><br>
			<br>
			<span class="komentratText"><?php echo $_smarty_tpl->tpl_vars['komentar']->value['komentar'];?>
</span></td>
		</tr>
	<?php } ?>
</table>
<br>
<center>
<?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['pages'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['name'] = 'pages';
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['loop'] = is_array($_loop=10) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['max'] = (int) $_smarty_tpl->tpl_vars['brStr']->value;
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'] = ((int) 1) == 0 ? 1 : (int) 1;
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['show'] = true;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['max'] < 0)
    $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['loop'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['start'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'] > 0 ? 0 : $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['loop']-1;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['total'] = min(ceil(($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['loop'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['start'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['start']+1)/abs($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'])), $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['max']);
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['pages']['total']);
?>
  <?php $_smarty_tpl->tpl_vars["page"] = new Smarty_variable($_smarty_tpl->getVariable('smarty')->value['section']['pages']['index']+1, null, 0);?>
  <label <?php if ($_smarty_tpl->tpl_vars['selectedPage']->value==$_smarty_tpl->tpl_vars['page']->value) {?> id="newPageSelected" <?php } else { ?> class="icon" onclick="goToNewsPage('<?php echo $_smarty_tpl->tpl_vars['page']->value;?>
', '<?php echo $_smarty_tpl->tpl_vars['newsMax']->value;?>
')" <?php }?>><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</label>
<?php endfor; endif; ?>
</center><?php }} ?>
