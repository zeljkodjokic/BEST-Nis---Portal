<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-05 18:41:39
         compiled from "tpl/podaciClan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:111855383954e637408385f3-86880339%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7ae1e2e03fae0b32c742c4f0d60bd3057c972cbf' => 
    array (
      0 => 'tpl/podaciClan.tpl',
      1 => 1428065474,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '111855383954e637408385f3-86880339',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54e637409d4314_26629314',
  'variables' => 
  array (
    'upis' => 0,
    'days' => 0,
    'status' => 0,
    'clanarina' => 0,
    'slika' => 0,
    'nadimak' => 0,
    'ime' => 0,
    'prezime' => 0,
    'fax' => 0,
    'tim' => 0,
    'datumR' => 0,
    'datumU' => 0,
    'mail' => 0,
    'mob' => 0,
    'znacke' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54e637409d4314_26629314')) {function content_54e637409d4314_26629314($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <form action="podaciClan.php" method="POST">                <?php if ($_smarty_tpl->tpl_vars['upis']->value==1) {?>                    Uspesno ste izmenili podatke!!!                    <br>                    <br>                <?php }?>                <?php if ($_smarty_tpl->tpl_vars['upis']->value==2) {?>                    Podaci nisu sacuvani!!!                    <br>                    <br>                <?php }?>                U BEST-u ste: <b><?php echo $_smarty_tpl->tpl_vars['days']->value;?>
</b><label> dana!</label><br>                <?php if ($_smarty_tpl->tpl_vars['status']->value=="punopravni"||$_smarty_tpl->tpl_vars['status']->value=="beba") {?>                    <?php if ($_smarty_tpl->tpl_vars['clanarina']->value!=null) {?>                        <b style="color:#009900">Članarina do: <?php echo $_smarty_tpl->tpl_vars['clanarina']->value;?>
</b>                    <?php } else { ?>                        <label style="color:#990000">Vaša članarina je istekla!</label>                    <?php }?>                <?php }?>                <br><br>                <table>                    <tr>                        <td align="left" width="120px">                            <div id="pozSlika">                                <?php if ($_smarty_tpl->tpl_vars['slika']->value=='') {?>                                    <img src="slike/clanovi/noImage.jpg" id="clanSlika"/>                                <?php } else { ?>                                    <img src="<?php echo $_smarty_tpl->tpl_vars['slika']->value;?>
" id="clanSlika"/>                                <?php }?>                            </div>                        </td>                        <td align="left">                            <b><label>Nadimak: </label></b> <?php echo $_smarty_tpl->tpl_vars['nadimak']->value;?>
<br>                            <b><label>Ime: </label></b> <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
<br>                            <b><label>Prezime:</label></b> <?php echo $_smarty_tpl->tpl_vars['prezime']->value;?>
<br>                            <br>                            <b><label>Fakultet:</label></b> <?php echo $_smarty_tpl->tpl_vars['fax']->value;?>
<br>                            <b><label>Status:</label></b> <?php echo $_smarty_tpl->tpl_vars['status']->value;?>
<br>                            <b><label>Tim:</label></b> <?php echo $_smarty_tpl->tpl_vars['tim']->value;?>
<br>                            <br>                            <b><label>Rodjendan:</label></b> <?php echo $_smarty_tpl->tpl_vars['datumR']->value;?>
<br>                            <b><label>Datum uclanjenja:</label></b> <?php echo $_smarty_tpl->tpl_vars['datumU']->value;?>
                        </td>                    </tr>                </table>                <br>                <b><label>E-mail:</label></b><input type="text" name="emailClana" value="<?php echo $_smarty_tpl->tpl_vars['mail']->value;?>
"><br>                <b><label>Broj Mobilnog:</label></b><input type="text" name="brmobClana" value="<?php echo $_smarty_tpl->tpl_vars['mob']->value;?>
"><br>                <input type="submit" name="submit" value="Prihvati Promene" class="formbutton"/><br>            </form>            <?php if (isset($_smarty_tpl->tpl_vars['znacke']->value)) {?>                <?php echo $_smarty_tpl->getSubTemplate ("badges.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
            <?php }?>        </div>    </div>    <div id="sidebar">        <ul>            <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
