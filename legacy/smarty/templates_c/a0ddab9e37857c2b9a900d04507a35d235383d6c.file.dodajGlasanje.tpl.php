<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-23 04:10:11
         compiled from "tpl/dodajGlasanje.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5848179115f923b8323bea8-62580856%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a0ddab9e37857c2b9a900d04507a35d235383d6c' => 
    array (
      0 => 'tpl/dodajGlasanje.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5848179115f923b8323bea8-62580856',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'uspesan' => 0,
    'idNovog' => 0,
    'brOpcija' => 0,
    'iSum' => 0,
    'vreme' => 0,
    'sat' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f923b8325f747_70341771',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f923b8325f747_70341771')) {function content_5f923b8325f747_70341771($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <center>                <?php if ($_smarty_tpl->tpl_vars['uspesan']->value==2) {?>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <h2>Glasanje postavljeno !!!</h2>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                <?php } elseif ($_smarty_tpl->tpl_vars['uspesan']->value==1) {?>                    <h2>Dodaj opcije</h2>                    <br>                    <form ENCTYPE="multipart/form-data" action="dodajGlasanje.php" method="POST">                        <input type="hidden" name="idNovog" value="<?php echo $_smarty_tpl->tpl_vars['idNovog']->value;?>
">                        <table>                            <?php if (isset($_smarty_tpl->tpl_vars['smarty']->value['section']['opc'])) unset($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']);
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['name'] = 'opc';
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'] = (int) 0;
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop'] = is_array($_loop=$_smarty_tpl->tpl_vars['brOpcija']->value) ? count($_loop) : max(0, (int) $_loop); unset($_loop);
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'] = ((int) 1) == 0 ? 1 : (int) 1;
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['show'] = true;
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['max'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop'];
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'] < 0)
    $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'] = max($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'] > 0 ? 0 : -1, $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start']);
else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'] = min($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop']-1);
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['show']) {
    $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['total'] = min(ceil(($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'] > 0 ? $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['loop'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'] : $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start']+1)/abs($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'])), $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['max']);
    if ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['total'] == 0)
        $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['show'] = false;
} else
    $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['total'] = 0;
if ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['show']):

            for ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['start'], $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration'] = 1;
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration'] <= $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['total'];
                 $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index'] += $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'], $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration']++):
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['rownum'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index_prev'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index'] - $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index_next'] = $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['index'] + $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['step'];
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['first']      = ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration'] == 1);
$_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['last']       = ($_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['iteration'] == $_smarty_tpl->tpl_vars['smarty']->value['section']['opc']['total']);
?>                                <?php $_smarty_tpl->tpl_vars["iSum"] = new Smarty_variable($_smarty_tpl->getVariable('smarty')->value['section']['opc']['index']+1, null, 0);?>                                <tr>                                    <td><label>Opcija <?php echo $_smarty_tpl->tpl_vars['iSum']->value;?>
</label></td>                                    <td><input type="text" name="op[]" value=""></td>                                </tr>                            <?php endfor; endif; ?>                        </table>                        <input type="submit" name="submitO" value="Dodaj glasanje" class="formbutton">                    </form>                <?php } else { ?>                    <h2>Dodaj glasanje</h2>                    <br>                    <?php echo '<script'; ?>
>                        $(function () {                            $("#datumP").datepicker({                                dateFormat: 'dd-mm-yy',                            });                            $("#datumK").datepicker({                                dateFormat: 'dd-mm-yy',                            });                        });                    <?php echo '</script'; ?>
>                    <form ENCTYPE="multipart/form-data" action="dodajGlasanje.php" method="POST">                        <table>                            <tr>                                <td><label>Naziv:</label></td>                                <td><input type="text" name="naziv" value=""></td>                            </tr>                            <tr>                                <td><label>Početak glasanja:</label></td>                                <td>                                    <input type="text" id="datumP" name="datumP"/> -                                    <select NAME="vremeP">                                        <?php  $_smarty_tpl->tpl_vars['sat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['sat']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['vreme']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['sat']->key => $_smarty_tpl->tpl_vars['sat']->value) {
$_smarty_tpl->tpl_vars['sat']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['sat']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['sat']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['sat']->value;?>
</option>                                        <?php } ?>                                    </select> H                                </td>                            </tr>                            <tr>                                <td><label>Kraj glasanja:</label></td>                                <td>                                    <input type="text" id="datumK" name="datumK"/> - <select NAME="vremeK">                                        <?php  $_smarty_tpl->tpl_vars['sat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['sat']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['vreme']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['sat']->key => $_smarty_tpl->tpl_vars['sat']->value) {
$_smarty_tpl->tpl_vars['sat']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['sat']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['sat']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['sat']->value;?>
</option>                                        <?php } ?>                                    </select> H                                </td>                            </tr>                            <tr>                                <td><label>Ko glasa:</label></td>                                <td><select NAME="koGlasa">                                        <option value="svi" selected>Svi</option>                                        <option value="punopravni">Punopravni</option>                                    </select></td>                            </tr>                            <tr>                                <td><label>Tip:</label></td>                                <td><select NAME="tip">                                        <option value="jedan">Jedan</option>                                        <option value="vise" selected>Više</option>                                    </select></td>                            </tr>                            <tr>                                <td><label>Rezultati vidljivi pre kraja:</label></td>                                <td><select NAME="prekraja">                                        <option value="da">Da</option>                                        <option value="ne" selected>Ne</option>                                    </select></td>                            </tr>                            <tr>                                <td><label>Prikaži ko je kako glasao:</label></td>                                <td><select NAME="kokako">                                        <option value="da">Da</option>                                        <option value="ne" selected>Ne</option>                                    </select></td>                            </tr>                            <tr>                                <td><label>Broj opcija:</label></td>                                <td><input type="text" name="brOpcija" value=""></td>                            </tr>                            <tr>                                <td style="vertical-align:top"><label>Opis glasanja:</label></td>                                <td><textarea rows="4" cols="35" name="opis"></textarea></td>                            </tr>                        </table>                        <input type="submit" name="submit" value="Dalje" class="formbutton">                    </form>                <?php }?>            </center>            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php" class="selected">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
