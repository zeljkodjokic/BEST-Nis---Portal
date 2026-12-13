<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-14 19:12:13
         compiled from "tpl/dodajIzvestaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10577118505f87316dd53c16-48588249%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6425443da2d295ff766f3e346b95a76b83f51f86' => 
    array (
      0 => 'tpl/dodajIzvestaj.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10577118505f87316dd53c16-48588249',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'uspesan' => 0,
    'test' => 0,
    'bebe' => 0,
    'id' => 0,
    'beba' => 0,
    'nizOcena' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f87316ddc4850_06036864',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f87316ddc4850_06036864')) {function content_5f87316ddc4850_06036864($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <?php if ($_smarty_tpl->tpl_vars['uspesan']->value==1) {?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>Uspesno ste dodali izvestaj !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php } elseif ($_smarty_tpl->tpl_vars['uspesan']->value==3) {?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>M/P izveštaj je nepotreban !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php } else { ?>                <form method="POST" action="dodajIzvestaj.php">                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Izaberite padawana:                        <select name="ListaBeba">                            <?php  $_smarty_tpl->tpl_vars['beba'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['beba']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['bebe']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['beba']->key => $_smarty_tpl->tpl_vars['beba']->value) {
$_smarty_tpl->tpl_vars['beba']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['beba']->key;
?>                                <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['beba']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['beba']->value['prezime'];?>
</option>                            <?php } ?>                        </select>                        <br>                        <br>                    <?php }?>                    Koliko ste zadovoljni Master/Padawan programom ?<br>                    <select NAME="programOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Koliko ste zadovoljni odnosom sa vasim padawanom?                    <?php } else { ?>                        Koliko ste zadovoljni odnosom sa vasim masterom?                    <?php }?>                    <br>                    <select NAME="rodjakOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Ocenite padawana:                    <?php } else { ?>                        Ocenite mastera:                    <?php }?>                    <br>                    Komunikacija:                    <select NAME="komunikacijaOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    Vodjstvo:                    <select NAME="vodjstvoOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Timski rad:                    <?php } else { ?>                        Pomoc:                    <?php }?>                    <select NAME="timPomocOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Organizacija:                    <?php } else { ?>                        Briznost:                    <?php }?>                    <select NAME="orgBrizOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Prezentovanje:                    <?php } else { ?>                        Savetovanje:                    <?php }?>                    <select NAME="prezSavetOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Koje zadatke je vas padawan dobio?                    <?php } else { ?>                        Koje zadatke se dosad dobili?                    <?php }?>                    <br><textarea rows="5" cols="66" name="radOpis"></textarea><br>                    Ocena ukupnog rada:                    <select NAME="radOcena">                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nizOcena']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                        <?php } ?>                    </select>                    <br>                    <br>                    <?php if ($_smarty_tpl->tpl_vars['test']->value=="true") {?>                        Šta mislite da bi bilo dobro za poboljšanje odnosa sa vašim padawanom?                    <?php } else { ?>                        Šta mislite da bi bilo dobro za poboljšanje odnosa sa vašim masterom?                    <?php }?>                    <br><textarea rows="5" cols="66" name="odnosOpis"></textarea><br>                    <br>                    Šta bi ste promenili kod master/padawan programa I kako?                    <br><textarea rows="5" cols="66" name="promenaOpis"></textarea>                    <br>                    <center><input type="submit" name="submit" value="Dodaj Izvestaj" class="formbutton"></center>                </form>            <?php }?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><html><head>    <title> Podaci o projektu </title></head><body></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
