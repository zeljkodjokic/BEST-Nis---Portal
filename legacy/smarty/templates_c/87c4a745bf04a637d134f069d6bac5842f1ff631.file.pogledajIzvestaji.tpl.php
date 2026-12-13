<?php /* Smarty version Smarty-3.1.21-dev, created on 2023-09-07 17:44:03
         compiled from "tpl/pogledajIzvestaji.tpl" */ ?>
<?php /*%%SmartyHeaderCode:190924061364f9efc3b8ad88-80692234%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '87c4a745bf04a637d134f069d6bac5842f1ff631' => 
    array (
      0 => 'tpl/pogledajIzvestaji.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '190924061364f9efc3b8ad88-80692234',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dani' => 0,
    'id' => 0,
    'dan' => 0,
    'meseci' => 0,
    'mesec' => 0,
    'godine' => 0,
    'godina' => 0,
    'clanovi' => 0,
    'selectKo' => 0,
    'clan' => 0,
    'selectOKome' => 0,
    'test' => 0,
    'izvestaji' => 0,
    'izvestaj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_64f9efc3bc1c12_09803826',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_64f9efc3bc1c12_09803826')) {function content_64f9efc3bc1c12_09803826($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <form action="pogledajIzvestaji.php" method="post">                <label>Od datuma:</label><br>                <select NAME="dan">                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['dan']->value) {?>                                    selected                                <?php }?>                                ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                    <?php } ?>                </select> <select NAME="mesec">                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['mesec']->value) {?>                                    selected                                <?php }?>                                ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                    <?php } ?>                </select> <select NAME="godina">                    <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['godina']->value) {?>                                    selected                                <?php }?>                                ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                    <?php } ?>                </select> <br>                <label>Ko piše:</label><br>                <select NAME="Ko">                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['selectKo']->value) {?>                                    selected                                <?php }?>                                ><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                    <?php } ?>                </select>                <input type="submit" value="Prikazi" name="ko" class="formbutton"/><br>                <label>O kome:</label><br>                <select NAME="Kome">                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['selectOKome']->value) {?>                                    selected                                <?php }?>                                ><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                    <?php } ?>                </select>                <input type="submit" value="Prikazi" name="oKome" class="formbutton"/>            </form>            <br>            <?php if ($_smarty_tpl->tpl_vars['test']->value=='true') {?>                <?php  $_smarty_tpl->tpl_vars['izvestaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['izvestaj']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['izvestaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['izvestaj']->key => $_smarty_tpl->tpl_vars['izvestaj']->value) {
$_smarty_tpl->tpl_vars['izvestaj']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['izvestaj']->key;
?>                    <table id="izvestaj">                        <tr>                            <th>Ko piše: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['ko'];?>
 | O kome: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['oKome'];?>
</th>                        </tr>                        <tr>                            <td style="size:100%">                                Zadoboljstvo master/padawan programom: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['program_ocena'];?>
<br>                                Zadovoljstvo odnosom: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['odnos_ocena'];?>
<br>                                <br>                                Ocena komunikacije: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['kom_ocena'];?>
<br>                                Ocena vodjstva: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['vodjstvo_ocena'];?>
<br>                                <?php if ($_smarty_tpl->tpl_vars['izvestaj']->value['tip']=="m") {?>                                Ocena timskog rada: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['tip_pomoc_ocena'];?>
                                <?php } else { ?>                                Ocena pomoći mastera: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['tip_pomoc_ocena'];?>
                                <?php }?><br>                                <?php if ($_smarty_tpl->tpl_vars['izvestaj']->value['tip']=="m") {?>                                Ocena organizacije: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['org_briz_ocena'];?>
                                <?php } else { ?>                                Ocena brižnosti mastera: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['org_briz_ocena'];?>
                                <?php }?><br>                                <?php if ($_smarty_tpl->tpl_vars['izvestaj']->value['tip']=="m") {?>                                Ocena prezentovanja: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['prez_savet_ocena'];?>
                                <?php } else { ?>                                Ocena saveta mastera: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['prez_savet_ocena'];?>
                                <?php }?><br>                                <br>                                Opis zadataka:<br>                                <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['zadatak_opis'];?>
<br>                                Ocena rada: <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['zadatak_ocena'];?>
<br>                                <br>                                Kako poboljšati odnos: <br>                                <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['odnos_plus_opis'];?>
<br>                                <br>                                Kako unaprediti master/padawan program:<br>                                <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['promena_opis'];?>
<br>                            </td>                        </tr>                        <tr>                            <td align="right">                                <?php echo $_smarty_tpl->tpl_vars['izvestaj']->value['datum'];?>
                            </td>                        </tr>                    </table>                    <br>                <?php } ?>            <?php }?>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuHR.php" ">Home</a></li>            <li><a href="pogledajIzvestaji.php" class="selected">Pogledaj izveštaje</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. BEST Niš. Developed by: Ivca, Aki & Boža - IT team</p></div></div></body></html><?php }} ?>
