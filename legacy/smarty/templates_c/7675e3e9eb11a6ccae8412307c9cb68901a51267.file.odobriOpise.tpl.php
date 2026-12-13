<?php /* Smarty version Smarty-3.1.21-dev, created on 2026-12-03 13:13:49
         compiled from "tpl/odobriOpise.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9067505536b116b0d08a670-61445906%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7675e3e9eb11a6ccae8412307c9cb68901a51267' => 
    array (
      0 => 'tpl/odobriOpise.tpl',
      1 => 1796048801,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9067505536b116b0d08a670-61445906',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dogBr' => 0,
    'dogadjaji' => 0,
    'dogadjaj' => 0,
    'ucesnik' => 0,
    'projBr' => 0,
    'projekti' => 0,
    'projekat' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_6b116b0d11b774_06331425',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_6b116b0d11b774_06331425')) {function content_6b116b0d11b774_06331425($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <?php if ($_smarty_tpl->tpl_vars['dogBr']->value!=0) {?>                <form method="post" action="odobriOpise.php">                    <?php  $_smarty_tpl->tpl_vars['dogadjaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dogadjaj']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dogadjaj']->key => $_smarty_tpl->tpl_vars['dogadjaj']->value) {
$_smarty_tpl->tpl_vars['dogadjaj']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['dogadjaj']->key;
?>                        <h2><?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
</h2>                        <br>                        Organizator: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['organizator'];?>
                        <br>                        Datum pocetka: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['pocetak'];?>
                        <br>                        Datum zavrsetka: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['kraj'];?>
                        <br>                        Mesto: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['mesto'];?>
                        <br>                        Opis dogadjaja: <?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['opis'];?>
                        <br>                        <br>                        <h4>Učesnici:</h4>                        <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaj']->value['ucesnici']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?>                            <b><?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['prezime'];?>
</b>                            , uloga: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['uloga'];?>
                            <br>                            Opis: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['opis'];?>
                            <br>                            Odobren:                            <select name="napomenaD[]">                                <option value="XX" selected>Nepoznato</option>                                <option value="DA">Da</option>                                <option value="NE">Ne</option>                            </select>                            <br>                            <br/>                            <input type="hidden" name="idUlogaD[]" value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['id'];?>
">                        <?php } ?>                    <?php } ?>                    <input type="submit" value="Sačuvaj Izmene" style="margin: 20px 90px" class="formbutton"                           name="submitD">                </form>            <?php }?>            <?php if ($_smarty_tpl->tpl_vars['projBr']->value!=0) {?>                <form method="post" action="odobriOpise.php">                    <?php  $_smarty_tpl->tpl_vars['projekat'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['projekat']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['projekat']->key => $_smarty_tpl->tpl_vars['projekat']->value) {
$_smarty_tpl->tpl_vars['projekat']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['projekat']->key;
?>                        <h2><?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
</h2>                        <br>                        Organizator: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['organizator'];?>
                        <br>                        Datum pocetka: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['pocetak'];?>
                        <br>                        Datum zavrsetka: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['kraj'];?>
                        <br>                        Mesto: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['mesto'];?>
                        <br>                        Opis dogadjaja: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['opis'];?>
                        <br>                        <br>                        <h4>Učesnici:</h4>                        <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekat']->value['ucesnici']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?>                            <b><?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['prezime'];?>
</b>                            , uloga: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['uloga'];?>
                            <br>                            Opis: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['opis'];?>
                            <br>                            Odobren:                            <select name="napomenaP[]">                                <option value="XX" selected>Nepoznato</option>                                <option value="DA">Da</option>                                <option value="NE">Ne</option>                            </select>                            <br>                            <br/>                            <input type="hidden" name="idUlogaP[]" value="<?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['id'];?>
">                        <?php } ?>                    <?php } ?>                    <input type="submit" value="Sačuvaj Izmene" style="margin: 20px 90px" class="formbutton"                           name="submitP">                </form>            <?php } elseif ($_smarty_tpl->tpl_vars['dogBr']->value==0) {?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>Nema opisa zadataka za odobravanje !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php }?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
