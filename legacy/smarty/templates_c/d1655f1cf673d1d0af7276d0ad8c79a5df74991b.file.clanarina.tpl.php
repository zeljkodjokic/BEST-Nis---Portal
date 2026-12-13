<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-05-26 11:37:06
         compiled from "tpl/clanarina.tpl" */ ?>
<?php /*%%SmartyHeaderCode:153285976255643ec2b666a8-85279133%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd1655f1cf673d1d0af7276d0ad8c79a5df74991b' => 
    array (
      0 => 'tpl/clanarina.tpl',
      1 => 1428065464,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '153285976255643ec2b666a8-85279133',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'izabrani' => 0,
    'korisnici' => 0,
    'clan' => 0,
    'izabraniKorisnici' => 0,
    'dani' => 0,
    'id' => 0,
    'daniS' => 0,
    'meseci' => 0,
    'meseciS' => 0,
    'godine' => 0,
    'godineS' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_55643ec2eebad8_52422213',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55643ec2eebad8_52422213')) {function content_55643ec2eebad8_52422213($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <h3> Članarina </h3>                <?php if ($_smarty_tpl->tpl_vars['izabrani']->value==2) {?> Uspešno ste dodali članarine!!!                <?php }?>                <?php if ($_smarty_tpl->tpl_vars['izabrani']->value==0) {?>                    <br>                    <h6> Izaberite članove </h6>                    <br>                    <form action="clanarina.php" method="POST">                        <select name="lista[]" size="15" multiple>                            <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['korisnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                            <?php } ?>                        </select>                        <br>                        <br>                        <input type="submit" name="submit" value="Dodaj" class="formbutton"> <br> <br>                    </form>                <?php } elseif ($_smarty_tpl->tpl_vars['izabrani']->value==1) {?>                    Popunite podatke                    <br>                    <br>                    <form action="clanarina.php" method="POST">                        <table>                            <tr>                                <td><label>Ime i prezime </label></td>                                <td><label> Datum uplate </label></td>                                <td><label> Datum isteka </label></td>                                <td><label> Iznos </label></td>                            </tr>                            <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['izabraniKorisnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                            <tr><input type="hidden" name="idC[]" value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"/>                                <td> <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</td>                                <td><select id="danp" name="danp[]" size="1">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['daniS']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> - <select id="mesecp" name="mesecp[]" size="1">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['meseciS']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> -                                    <select NAME="godinap[]">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['godineS']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select>                                </td>                                <td><select id="dan" name="dan[]" size="1">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['daniS']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> - <select id="mesec" name="mesec[]" size="1">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['meseciS']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> -                                    <select NAME="godina[]">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['godineS']->value+1) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select>                                </td>                                <td>                                    <input type="text" name="iznos[]" value="">                                </td>                            </tr>                        </table>                        <label>Datum uclanjenja: <?php echo $_smarty_tpl->tpl_vars['clan']->value['datumUcla'];?>
</label><br>                        <?php } ?>                        <br>                        <input type="submit" name="submit1" value="Dodaj" class="formbutton"> <br> <br>                    </form>                <?php }?>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuBlagajnik.php">Home</a></li>            <li><a href="clanarina.php" class="selected">Uplata članarine </a></li>            <li><a href="evidencija.php"> Platili članarinu </a></li>            <li><a href="duznici.php">Dužnici</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. BEST Niš. Developed by: Ivča, Aki & Boža - IT team</p></div></div></body></html><?php }} ?>
