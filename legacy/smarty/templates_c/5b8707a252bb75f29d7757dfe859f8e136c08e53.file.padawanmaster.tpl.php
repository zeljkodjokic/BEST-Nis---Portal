<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-12-21 22:37:11
         compiled from "tpl/padawanmaster.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12670315835fe115878faa32-01672155%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5b8707a252bb75f29d7757dfe859f8e136c08e53' => 
    array (
      0 => 'tpl/padawanmaster.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12670315835fe115878faa32-01672155',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'uspesno' => 0,
    'beba' => 0,
    'clanoviB' => 0,
    'clan' => 0,
    'roditelj' => 0,
    'dani' => 0,
    'id' => 0,
    'odnosB' => 0,
    'meseci' => 0,
    'godine' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fe11587956804_43779049',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fe11587956804_43779049')) {function content_5fe11587956804_43779049($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
><div id="content">    <div id="page">        <div class="innerpage">            <center>                <?php if ($_smarty_tpl->tpl_vars['uspesno']->value>0) {?>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <h3> Uspešno sačuvane promene !!! </h3>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                    <br>                <?php } else { ?>                    <form method="post" action="padawanmaster.php?prom1=<?php echo $_smarty_tpl->tpl_vars['beba']->value['id'];?>
">                        <table>                            <tr>                                <td>                                    <label>Beba:</label>                                </td>                                <td>                                    <?php echo $_smarty_tpl->tpl_vars['beba']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['beba']->value['prezime'];?>
                                </td>                            </tr>                            <tr>                                <td>                                    <label> Master:</label>                                </td>                                <td>                                    <select name="roditelj" id="clanovi" size="20">                                        <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanoviB']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                    <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['clan']->value['id']==$_smarty_tpl->tpl_vars['roditelj']->value['id']) {?> selected="true" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</option>                                    <?php } ?>                                    </select>                                </td>                            </tr>                            <tr>                                <td>                                    <label>Datum:</label>                                </td>                                <td>                                    <select id="dan" name="dan" size="1">                                        <option value="0">dan</option>                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dani']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['odnosB']->value['dan']==$_smarty_tpl->tpl_vars['id']->value) {?> selected=true<?php }?>>                                                <?php echo $_smarty_tpl->tpl_vars['id']->value;?>
                                            </option>                                        <?php } ?>                                    </select> -                                    <select id="mesec" name="mesec" size="1">                                        <option value="0">mesec</option>                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['meseci']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['odnosB']->value['mesec']==$_smarty_tpl->tpl_vars['id']->value) {?> selected=true<?php }?>>                                                <?php echo $_smarty_tpl->tpl_vars['id']->value;?>
                                            </option>                                        <?php } ?>                                    </select> -                                    <select NAME="godina">                                        <?php  $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['id']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['godine']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['id']->key => $_smarty_tpl->tpl_vars['id']->value) {
$_smarty_tpl->tpl_vars['id']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['id']->key;
?>                                            <option value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['odnosB']->value['godina']==$_smarty_tpl->tpl_vars['id']->value) {?> selected=true<?php }?>>                                                <?php echo $_smarty_tpl->tpl_vars['id']->value;?>
                                            </option>                                        <?php } ?>                                    </select>                                </td>                            </tr>                            <tr>                                <td>                                    <label>Napomena:</label>                                </td>                                <td>                                    <input type="text" name="napomena" value="<?php echo $_smarty_tpl->tpl_vars['odnosB']->value['napomena'];?>
">                                </td>                            </tr>                        </table>                        <input type="submit" name="submit" value="Sacuvaj" style="margin: 40px 100px"                               class="formbutton">                    </form>                <?php }?>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menu.php">Home</a></li>            <li><a href="dodajClan.php">Dodaj Člana </a></li>            <li><a href="editClan.php">Promeni Člana</a></li>            <li><a href="dodajDogadjaj.php">Dodaj Događaj</a></li>            <li><a href="dogadjaji.php">Izmeni Događaj</a></li>            <li><a href="dodajProjekat.php">Dodaj Projekat</a></li>            <li><a href="projekti.php">Izmeni Projekat</a></li>            <li><a href="dodajGlasanje.php">Dodaj glasanje</a></li>            <li><a href="obrisiGlasanje.php">Obriši glasanje</a></li>            <li><a href="dodajDoc.php">Dodaj dokument</a></li>            <li><a href="dodajVest.php">Dodaj vest</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
