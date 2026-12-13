<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:31:27
         compiled from "tpl/menuClan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:93586158854ef748fbc1968-52093514%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6043b0bf320e9a606b4c9500863bac2d0628f1f3' => 
    array (
      0 => 'tpl/menuClan.tpl',
      1 => 1424373432,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '93586158854ef748fbc1968-52093514',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'korisnik' => 0,
    'vesti' => 0,
    'djendan' => 0,
    'brojNeProcitanihPoruka' => 0,
    'BrrodjendanciDanas' => 0,
    'rodjendanciDanas' => 0,
    'clan' => 0,
    'BrrodjendanciSutra' => 0,
    'rodjendanciSutra' => 0,
    'Brdogadjaji' => 0,
    'dogadjaji' => 0,
    'dogadjaj' => 0,
    'glasanja' => 0,
    'mycount' => 0,
    'gl' => 0,
    'Brprojekti' => 0,
    'projekti' => 0,
    'projekat' => 0,
    'pstate' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef748fe6b067_44148295',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef748fe6b067_44148295')) {function content_54ef748fe6b067_44148295($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <div id="dobrodosli"><h2><b>Dobrodošli</b> - <?php echo $_smarty_tpl->tpl_vars['korisnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['korisnik']->value['prezime'];?>
 -</div>            <br>            <div align="center"><FONT color="#333333" size="+1">                    <MARQUEE bgcolor="#FFFFFF" direction="left" loop="70" width="99%"><STRONG><?php echo $_smarty_tpl->tpl_vars['vesti']->value;?>
</STRONG>                    </MARQUEE>                </FONT></DIV>            <?php echo $_smarty_tpl->tpl_vars['djendan']->value;?>
            <br>            <br>            <table style="width:100%; padding-right:10px">                <tr>                    <td style="min-width:300px; vertical-align:top">                        <?php if ($_smarty_tpl->tpl_vars['brojNeProcitanihPoruka']->value>0) {?>                            <h2><b>Broj novih poruka: <a href="pogledPoruke.php"> <?php echo $_smarty_tpl->tpl_vars['brojNeProcitanihPoruka']->value;?>
 </a></b>                            </h2>                            <br/>                            <br/>                        <?php }?>                        <h2><b>Rodjendani:</b></h2>                        <font size="+1"><p>                                <?php if ($_smarty_tpl->tpl_vars['BrrodjendanciDanas']->value==0) {?>                                    Danas nema slavljenika...                                    <br>                                <?php } else { ?>                                    Danas:                                    <br>                                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['rodjendanciDanas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                        <a href="detaljiClan.php?idC=<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</a>                                        <br>                                    <?php } ?>                                <?php }?>                                <?php if ($_smarty_tpl->tpl_vars['BrrodjendanciSutra']->value==0) {?>                                    Sutra nema slavljenika...                                    <br>                                <?php } else { ?>                                    Sutra:                                    <br>                                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['rodjendanciSutra']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                        <a href="detaljiClan.php?idC=<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
</a>                                        <br>                                    <?php } ?>                                <?php }?>                                <br>                            </p></font>                        <h2><b>Aktuelni događaji:</b></h2>                        <font size="+1"><p>                                <?php if ($_smarty_tpl->tpl_vars['Brdogadjaji']->value==0) {?>                                Nema aktuelnih događaja...                                <?php } else { ?>                                <?php  $_smarty_tpl->tpl_vars['dogadjaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dogadjaj']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dogadjaj']->key => $_smarty_tpl->tpl_vars['dogadjaj']->value) {
$_smarty_tpl->tpl_vars['dogadjaj']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['dogadjaj']->key;
?>                            <form action="pogledajDogadjaj.php" id="d<?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['id'];?>
" method="post"                                  style="display: none;">                                <input type="hidden" name="dogadjaji" value="<?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['id'];?>
"/>                            </form>                            <a href="javascript:"                               onclick="document.getElementById('d<?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['id'];?>
').submit()"><?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
</a>                            <br>                            <?php } ?>                            <?php }?>                            <br>                            </p></font>                        <?php $_smarty_tpl->tpl_vars["mycount"] = new Smarty_variable(count($_smarty_tpl->tpl_vars['glasanja']->value), null, 0);?>                        <?php if ($_smarty_tpl->tpl_vars['mycount']->value>0) {?>                            <h2><b>Aktuelna glasanja:</b></h2>                            <font size="+1"><p>                                    <?php  $_smarty_tpl->tpl_vars['gl'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['gl']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['glasanja']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['gl']->key => $_smarty_tpl->tpl_vars['gl']->value) {
$_smarty_tpl->tpl_vars['gl']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['gl']->key;
?>                                        <a href="glasaj.php?idg=<?php echo $_smarty_tpl->tpl_vars['gl']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['gl']->value['ime'];?>
</a>                                        <br>                                    <?php } ?>                                </p></font>                        <?php }?>                        <br>                        <h2><b>Aktuelni projekti:</b></h2>                        <font size="+1"><p>                                <?php if ($_smarty_tpl->tpl_vars['Brprojekti']->value==0) {?>                                Nema aktuelnih projekata...<br>                                <?php } else { ?>                                <?php  $_smarty_tpl->tpl_vars['projekat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['projekat']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['projekat']->key => $_smarty_tpl->tpl_vars['projekat']->value) {
$_smarty_tpl->tpl_vars['projekat']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['projekat']->key;
?>                            <form action="pogledajProjekat.php" id="p<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
" method="post"                                  style="display: none;">                                <input type="hidden" name="projekti" value="<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
"/>                            </form>                            <a href="javascript:"                               onclick="document.getElementById('p<?php echo $_smarty_tpl->tpl_vars['projekat']->value['id'];?>
').submit()"><?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
</a>                            <br>                            <?php } ?>                            <?php }?>                            </p></font>        </div>        </td>        <td style="width:150px; vertical-align:top">            <?php if ($_smarty_tpl->tpl_vars['pstate']->value=="A") {?>                <br>                <center><h3>Poruka poslata administratoru!</h3></center>                <br>            <?php } else { ?>                <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">                    <label>Poruka za administratora:</label><br>                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>                    <center><input type="submit" name="submitA" value="Pošalji poruku" class="formbutton"></center>                </form>            <?php }?>            <br>            <?php if ($_smarty_tpl->tpl_vars['pstate']->value=="W") {?>                <center><h3>Poruka poslata developerima!</h3></center>            <?php } else { ?>                <form ENCTYPE="multipart/form-data" action="menuClan.php" method="POST">                    <label>Poruka za developere:</label><br>                    <textarea rows="5" cols="30" name="poruka"></textarea><br><br>                    <center><input type="submit" name="submitW" value="Pošalji poruku" class="formbutton"></center>                </form>            <?php }?>        </td>        </tr></table>    </div></div><div id="sidebar">    <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
</div><div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
