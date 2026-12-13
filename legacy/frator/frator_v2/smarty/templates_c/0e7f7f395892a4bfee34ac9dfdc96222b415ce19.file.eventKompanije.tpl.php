<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-25 11:31:21
         compiled from "tpl/eventKompanije.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10497433605fe5bf79948ed8-45439330%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0e7f7f395892a4bfee34ac9dfdc96222b415ce19' => 
    array (
      0 => 'tpl/eventKompanije.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10497433605fe5bf79948ed8-45439330',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'jeOdgovoranZaDogadja' => 0,
    'dogadjaji' => 0,
    'event' => 0,
    'projekti' => 0,
    'event1' => 0,
    'delatnosti' => 0,
    'delatnost' => 0,
    'gradovi' => 0,
    'grad' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fe5bf799d0d59_53512488',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe5bf799d0d59_53512488')) {function content_5fe5bf799d0d59_53512488($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php if ($_smarty_tpl->tpl_vars['jeOdgovoranZaDogadja']->value==true) {?>
    <label>Izaberite dogadjaj ili projekat:</label>
    <br>
    <?php echo '<script'; ?>
>
        EventKompAutocomplete();
        $(function () {
            $("#eventi").combobox();
            $("#toggle").click(function () {
                $("#eventi").toggle();
            });

        });
    <?php echo '</script'; ?>
>
    <div class="ui-widget">
        <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="eventi" id="eventi"">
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
        <?php  $_smarty_tpl->tpl_vars['event1'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['event1']->_loop = false;
 $_smarty_tpl->tpl_vars['i1'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['event1']->key => $_smarty_tpl->tpl_vars['event1']->value) {
$_smarty_tpl->tpl_vars['event1']->_loop = true;
 $_smarty_tpl->tpl_vars['i1']->value = $_smarty_tpl->tpl_vars['event1']->key;
?>
            <option value="p<?php echo $_smarty_tpl->tpl_vars['event1']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['event1']->value['naziv'];?>
</option>
        <?php } ?>
        </select>
    </div>
    <br>
    <div id="poruka"></div>
    <br>
    <label>Filtriranje kompanija:</label>
    <br>
    <div class="line"></div>
    <div id="eventKompanijeSearch-wrapper">
        <table id="eventKompanijeSearch">
            <tr>
                <td style="border-bottom:0px;">
                    <label>Naziv kompanije:</label><br>
                    <input type="text" value="" class="ui-autocomplete-input" id="searchInput" name="searchInput"
                           onkeyup="FilterCompaniesOverall(1)"/>
                </td>
                <td style="border-bottom:0px;">
                    <label>Delatnost: </label><br>
                    <select name="delatnost" id="delatnost" onchange="FilterCompaniesOverall(1)">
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
                    <select name="mesto" id="mesto" onchange="FilterCompaniesOverall(1)">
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
            </tr>
        </table>
        <table id="eventKompanijeSearch-mobile">
            <tr>
                <td style="border-bottom:0px;">
                    <label>Naziv kompanije:</label><br>
                    <input type="text" value="" class="ui-autocomplete-input" id="searchInput-mobile" name="searchInput-mobile"
                           onkeyup="FilterCompaniesOverall(2)"/>
                </td>
            </tr>
            <tr>
                <td style="border-bottom:0px;">
                    <label>Delatnost: </label><br>
                    <select name="delatnost-mobile" id="delatnost-mobile" onchange="FilterCompaniesOverall(2)">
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
            </tr>
            <tr>
                <td style="border-bottom:0px;">
                    <label>Grad: </label><br>
                    <select name="mesto-mobile" id="mesto-mobile" onchange="FilterCompaniesOverall(2)">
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
            </tr>
        </table>
    </div>
    <div class="line"></div>
    <br>
    <br>
    Selektuj sve kompanije
    <input type="checkbox" onchange="SelectAllCompanies(this)"/>
    <div class="line"></div>
    <div id="companyCheckList">
        <?php echo $_smarty_tpl->getSubTemplate ('companyCheckList.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

    </div>
    <br>
    <div style="clear:both">
        Sačuvaj izmene: <img class="icon" onclick="SaveEventCompanyRel()" src="images/yes.png"/><img class="icon"
                                                                                                     onclick="prikaziSveKompanije(document.getElementById('eventi').value)"
                                                                                                     src="images/no.png"/>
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
    <center><h3><?php echo $_smarty_tpl->tpl_vars['jeOdgovoranZaDogadja']->value;?>
Trenutno niste odgovorni ni za jedan dogadjaj ili projekat!</h3><br></center>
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
<?php }} ?>
