<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-24 12:38:48
         compiled from "tpl/contactInfo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15023253405fe47dc8194590-75492172%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f008ba3e00183c195683dfd2cf437d6ed16985ef' => 
    array (
      0 => 'tpl/contactInfo.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '15023253405fe47dc8194590-75492172',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'state' => 0,
    'kontaktosobe' => 0,
    'osoba' => 0,
    'trazenaosoba' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fe47dc81a8670_74436259',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe47dc81a8670_74436259')) {function content_5fe47dc81a8670_74436259($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['state']->value==0) {?>
    <div class="akijuZaLjubav">
        <label>Kontakt osoba:</label>
        <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" id="contacts" name="frmOsobe"
                onchange="OnChangeContact()">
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
)" src="images/new.png"
                 title="Dodaj kontakt osobu"/>
        <?php } else { ?>
            <img class="icon" onclick="OnAddContact(-1)" src="images/new.png" title="Dodaj kontakt osobu"/>
        <?php }?>
    </div>
    <br></br>
    <table>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable"><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['telefon'];?>
</td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable"><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['email'];?>
</td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable"><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['funkcija'];?>
</td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable"><?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['napomena'];?>
</td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
<?php } elseif ($_smarty_tpl->tpl_vars['state']->value==1) {?>
    <table>
        <tr>
            <td style="width:75%">Ime:</td>
            <td class="contactInfoTable"><input id="imeC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['ime'];?>
"/></td>
        </tr>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable"><input id="telC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['telefon'];?>
"/></td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable"><input id="mailC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['email'];?>
"/></td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable"><input id="funC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['funkcija'];?>
"/></td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable"><input id="napC" value="<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['napomena'];?>
"/></td>
        </tr>
        <tr>
            <td style="width:75%">Sačuvaj:</td>
            <td class="contactInfoTable"><img class="icon" onclick="OnSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)"
                                              src="images/yes.png"/><img class="icon"
                                                                         onclick="OnNoSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)"
                                                                         src="images/no.png"/></td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
<?php } elseif ($_smarty_tpl->tpl_vars['state']->value==2) {?>
    <table>
        <tr>
            <td style="width:75%">Ime:</td>
            <td class="contactInfoTable"><input id="imeC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Telefon:</td>
            <td class="contactInfoTable"><input id="telC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">E-mail:</td>
            <td class="contactInfoTable"><input id="mailC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Funkcija:</td>
            <td class="contactInfoTable"><input id="funC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Napomena:</td>
            <td class="contactInfoTable"><input id="napC" value=""/></td>
        </tr>
        <tr>
            <td style="width:75%">Sačuvaj:</td>
            <td class="contactInfoTable"><img class="icon" onclick="OnSaveContact(-1)" src="images/yes.png"/><img
                        class="icon" onclick="OnNoSaveContact(<?php echo $_smarty_tpl->tpl_vars['trazenaosoba']->value['id'];?>
)" src="images/no.png"/></td>
        </tr>
    </table>
    <div class="lineSidebarMobileView"></div>
<?php }?>
<?php }} ?>
