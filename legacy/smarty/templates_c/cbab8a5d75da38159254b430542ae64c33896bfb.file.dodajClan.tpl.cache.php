<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:38:08
         compiled from "tpl/dodajClan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:191560410354ef76208d44b4-94920713%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cbab8a5d75da38159254b430542ae64c33896bfb' => 
    array (
      0 => 'tpl/dodajClan.tpl',
      1 => 1424373426,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '191560410354ef76208d44b4-94920713',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'uspesan' => 0,
    'idNovog' => 0,
    'imeClana' => 0,
    'prezimeClana' => 0,
    'nadimakClana' => 0,
    'fakultetClana' => 0,
    'emailClana' => 0,
    'brmobClana' => 0,
    'statusClana' => 0,
    'timClana' => 0,
    'napClana' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef76209da536_85230044',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef76209da536_85230044')) {function content_54ef76209da536_85230044($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <center>                <?php if ($_smarty_tpl->tpl_vars['uspesan']->value!=0) {?>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <div style="margin:30px 20px">                        <center><a href="masterpadawan.php?prom1=<?php echo $_smarty_tpl->tpl_vars['idNovog']->value;?>
"> Dodaj podatke o master-padawan odnosu </a>                    </div>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                <?php } else { ?>                    <?php echo '<script'; ?>
>                        $(function () {                            $("#birth").datepicker({                                defaultDate: "-18y",                                dateFormat: 'dd-mm-yy',                                changeMonth: true,                                changeYear: true                            });                            $("#member").datepicker({                                dateFormat: 'dd-mm-yy',                                changeMonth: true,                                changeYear: true                            });                        });                    <?php echo '</script'; ?>
>                    <h2>Dodaj Člana</h2>                    <br>                    <form ENCTYPE="multipart/form-data" action="dodajClan.php" method="POST"                          onsubmit="return mainCheck(this)">                        <table>                            <tr>                                <td><label>Ime:</label></td>                                <td><input type="text" name="imeClana" value="<?php echo $_smarty_tpl->tpl_vars['imeClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Prezime:</label></td>                                <td><input type="text" name="prezimeClana" value="<?php echo $_smarty_tpl->tpl_vars['prezimeClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Nadimak:</label></td>                                <td><input type="text" name="nadimakClana" value="<?php echo $_smarty_tpl->tpl_vars['nadimakClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Datum Rodjenja:</label></td>                                <td>                                    <input type="text" id="birth" name="datumRodjenja"/>                            <tr>                                <td><label>Datum Uclanjenja:</label></td>                                <td>                                    <input type="text" id="member" name="datumUclanjenja"/>                            <tr>                                <td><label>Fakultet:</label></td>                                <td><input type="text" name="fakultetClana" value="<?php echo $_smarty_tpl->tpl_vars['fakultetClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>E-mail:</label></td>                                <td><input type="text" name="emailClana" value="<?php echo $_smarty_tpl->tpl_vars['emailClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Broj Mobilnog:</label></td>                                <td><input type="text" name="brmobClana" value="<?php echo $_smarty_tpl->tpl_vars['brmobClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Status:</label></td>                                <td><select name="statusClana">                                        <option value="0">Izaberite status</option>                                        <option value="observer" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='observer') {?> selected=true<?php }?>>                                            Observer                                        </option>                                        <option value="beba" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='beba') {?> selected=true<?php }?>>Beba</option>                                        <option value="punopravni" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='punopravni') {?> selected=true<?php }?>>                                            Punopravni                                        </option>                                        <option value="alumni" <?php if ($_smarty_tpl->tpl_vars['statusClana']->value=='alumni') {?> selected=true<?php }?>>Alumni                                        </option>                                    </select></td>                            </tr>                            <tr>                                <td><label>Tim:</label></td>                                <td><input type="text" name="timClana" value="<?php echo $_smarty_tpl->tpl_vars['timClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Napomena:</label></td>                                <td><input type="text" name="napClana" value="<?php echo $_smarty_tpl->tpl_vars['napClana']->value;?>
"></td>                            </tr>                            <tr>                                <td><label>Izaberite sliku:</label></td>                                <td><INPUT NAME="userfile" TYPE="file"></td>                            </tr>                        </table>                        <input type="submit" name="submit" value="Dodaj Clana" class="formbutton">                    </form>                <?php }?>            </center>            <br>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php" class="selected">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajZnacke.php">Bedževi</a></li>            <li><a href="dokumenta.php">Dokumenta</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
