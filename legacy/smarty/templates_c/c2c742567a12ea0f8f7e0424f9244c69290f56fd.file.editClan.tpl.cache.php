<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:35:15
         compiled from "tpl/editClan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:125721069654ef7573c6c381-47718827%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c2c742567a12ea0f8f7e0424f9244c69290f56fd' => 
    array (
      0 => 'tpl/editClan.tpl',
      1 => 1424373428,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '125721069654ef7573c6c381-47718827',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'uspesan' => 0,
    'clanovi' => 0,
    'clan' => 0,
    'imeClana' => 0,
    'prezimeClana' => 0,
    'nadimakClana' => 0,
    'dani' => 0,
    'id' => 0,
    'danR' => 0,
    'meseci' => 0,
    'mesecR' => 0,
    'godine' => 0,
    'godinaR' => 0,
    'danU' => 0,
    'mesecU' => 0,
    'godinaU' => 0,
    'fakultetClana' => 0,
    'emailClana' => 0,
    'brmobClana' => 0,
    'statusClana' => 0,
    'timClana' => 0,
    'napClana' => 0,
    'klik' => 0,
    'idClana' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef75740877a9_52219523',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef75740877a9_52219523')) {function content_54ef75740877a9_52219523($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <?php if ($_smarty_tpl->tpl_vars['uspesan']->value==1) {?>                <center><h3> Uspešno sačuvane promene !!! </h3> <br><br></center>            <?php }?>            <center>                <table>                    <tr>                        <td>                            <form action="editClan.php" method="POST">                                <select name="ListaClanova" size="10">                                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                                    <?php } ?>                                </select>                                <br>                                <input type="submit" name="edit" value="Izmeni" class="formbutton">                            </form>                        </td>                        <td>                            <center>                                <form ENCTYPE="multipart/form-data" action="editClan.php" method="POST"                                      onsubmit="return mainCheck(this)">                                    <label>Ime:</label><br> <input type="text" name="imeClana" value="<?php echo $_smarty_tpl->tpl_vars['imeClana']->value;?>
">                                    <br>                                    <label>Prezime:</label><br> <input type="text" name="prezimeClana"                                                                       value="<?php echo $_smarty_tpl->tpl_vars['prezimeClana']->value;?>
"> <br>                                    <label>Nadimak:</label><br> <input type="text" name="nadimakClana"                                                                       value="<?php echo $_smarty_tpl->tpl_vars['nadimakClana']->value;?>
"> <br>                                    <label>Datum Rodjenja:</label><br> <select NAME="danR">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['danR']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select><select NAME="mesecR">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['mesecR']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select><select NAME="godinaR">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['godinaR']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> <br>                                    <label>Datum Uclanjenja:</label><br> <select NAME="danU">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['danU']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select><select NAME="mesecU">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['mesecU']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select><select NAME="godinaU">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"                                                    <?php if ($_smarty_tpl->tpl_vars['id']->value==$_smarty_tpl->tpl_vars['godinaU']->value) {?>                                                        selected                                                    <?php }?>                                                    ><?php echo $_smarty_tpl->tpl_vars['id']->value;?>
</option>                                        <?php } ?>                                    </select> <br>                                    <label>Fakultet:</label><br> <input type="text" name="fakultetClana"                                                                        value="<?php echo $_smarty_tpl->tpl_vars['fakultetClana']->value;?>
"> <br>                                    <label>E-mail:</label><br> <input type="text" name="emailClana"                                                                      value="<?php echo $_smarty_tpl->tpl_vars['emailClana']->value;?>
"> <br>                                    <label>Broj Mobilnog:</label><br> <input type="text" name="brmobClana"                                                                             value="<?php echo $_smarty_tpl->tpl_vars['brmobClana']->value;?>
"> <br>                                    <label>Status:</label><br> <select name="statusClana">                                        <option value="Izaberite status" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='') {?> selected <?php }?> >Izaberite status                                        </option>                                        <option value="observer" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=="observer") {?> selected <?php }?> >Observer                                        </option>                                        <option value="beba" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=="beba") {?> selected <?php }?> >Beba                                        </option>                                        <option value="punopravni" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=="punopravni") {?> selected <?php }?> >Punopravni                                        </option>                                        <option value="alumni" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=="alumni") {?> selected <?php }?> >Alumni                                        </option>                                        <option value="neaktivan" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='neaktivan') {?>                                            selected=true<?php }?>>Neaktivan                                        </option>                                    </select>                                    <br>                                    <label>Tim:</label><br> <input type="text" name="timClana" value="<?php echo $_smarty_tpl->tpl_vars['timClana']->value;?>
">                                    <br>                                    <label>Napomena:</label><br> <input type="text" name="napClana"                                                                        value="<?php echo $_smarty_tpl->tpl_vars['napClana']->value;?>
"> <br>                                    <label>Izaberite sliku:</label><br> <INPUT NAME="userfile" TYPE="file"/> <br><br>                                    <input type="submit" name="submit" value="Prihvati Promene" class="formbutton">                                </form>                            </center>                        </td>                    </tr>                </table>                <?php if ($_smarty_tpl->tpl_vars['klik']->value==1) {?>                    <br>                    <a href="masterpadawan.php?prom1=<?php echo $_smarty_tpl->tpl_vars['idClana']->value;?>
">Izmeni podatke o master-padawan odnosu</a>                    <br>                <?php }?>            </center>            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php" class="selected">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
