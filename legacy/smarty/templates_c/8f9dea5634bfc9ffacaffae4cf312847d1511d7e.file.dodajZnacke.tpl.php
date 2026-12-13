<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-07 15:40:10
         compiled from "tpl/dodajZnacke.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1384599700551be9a1018dd3-04804111%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8f9dea5634bfc9ffacaffae4cf312847d1511d7e' => 
    array (
      0 => 'tpl/dodajZnacke.tpl',
      1 => 1428065467,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1384599700551be9a1018dd3-04804111',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_551be9a11974e1_63746276',
  'variables' => 
  array (
    'clanovi' => 0,
    'clan' => 0,
    'znacke' => 0,
    'znacka' => 0,
    'msg' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_551be9a11974e1_63746276')) {function content_551be9a11974e1_63746276($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php echo '<script'; ?>
 type="text/javascript">    function StartUp() {        LoadBadgesForMemberStartup("znackeClan");    }<?php echo '</script'; ?>
><div id="content">    <div id="page">        <div class="innerpage">            <div id="addBadgePage" style="width:100%">                <br>                <h2>Dodavanje novog bedža članu</h2>                <br>                <table style="width:100%">                    <tr>                        <td>                            <form action="" method="POST">                                <select id="clanovi" name="ListaClanova" size="15">                                    <option value="-1">Spisak članova</option>                                    <option value="-1">-----------------------------------</option>                                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
" onclick="LoadBadgesForMember('znackeClan')">                                            <?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
                                        </option>                                    <?php } ?>                                </select>                            </form>                        </td>                        <td id="znackeClan" style="width:100%">                            <div>                            </div>                        </td>                    </tr>                    <tr>                        <td></td>                        <td>                            <center>                                <br>                                <h2>Dodavanje značaka<h2>                                        <br>                            </center>                        </td>                    </tr>                    <tr>                        <br><br>                        <td>                            <form action="" method="POST">                                <select id="znacke" name="ListaZnacaka" size="10">                                    <option value="-1">Spisak bedževa</option>                                    <option value="-1">-----------------------------------</option>                                    <?php  $_smarty_tpl->tpl_vars['znacka'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['znacka']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['znacke']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['znacka']->key => $_smarty_tpl->tpl_vars['znacka']->value) {
$_smarty_tpl->tpl_vars['znacka']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['znacka']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['znacka']->value['id'];?>
" onclick="LoadAddBadgesForm('znackeForma')">                                            <?php echo $_smarty_tpl->tpl_vars['znacka']->value['naziv'];?>
                                        </option>                                    <?php } ?>                                </select>                            </form>                        </td>                        <td id="znackeForma" style="width:100%">                            <div>                            </div>                        </td>                    </tr>                </table>                <br><br>                <h2>Dodavanje novog bedža u sistem</h2><br>                <div style='width:100%'>                    <?php if ($_smarty_tpl->tpl_vars['msg']->value!='') {?>                    <p><?php echo $_smarty_tpl->tpl_vars['msg']->value;?>
                        <?php }?>                    <form style='text-align:left' ENCTYPE="multipart/form-data" action="dodajZnacke.php" method="POST">                        <label>Naziv bedža:</label><br><input type='text' size='20' name='naziv'><br><br>                        <label>Izaberite sliku:</label><br><input name='userfile' type='file'><br>                        <input type="submit" name="submit" value="Dodaj Bedž" class="formbutton">                    </form>                </div>            </div>        </div>        <?php echo '<script'; ?>
 type="text/javascript">            StartUp();        <?php echo '</script'; ?>
>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php" class="selected">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
