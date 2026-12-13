<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-06-08 16:06:25
         compiled from "tpl/dodajZnackeDiv.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14008103975575a16178a049-22042118%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2d828fecc870db2f6d411e784317820267d9da42' => 
    array (
      0 => 'tpl/dodajZnackeDiv.tpl',
      1 => 1428065467,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14008103975575a16178a049-22042118',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'clanovi' => 0,
    'clan' => 0,
    'znacke' => 0,
    'znacka' => 0,
    'msg' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5575a1619531b3_50146772',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5575a1619531b3_50146772')) {function content_5575a1619531b3_50146772($_smarty_tpl) {?><br><h2>Dodavanje novog bedža članu</h2><br><table style="width:100%">    <tr>        <td>            <form action="" method="POST">                <select id="clanovi" name="ListaClanova" size="15">                    <option value="-1">Spisak članova</option>                    <option value="-1">-----------------------------------</option>                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
" onclick="LoadBadgesForMember('znackeClan')"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
                            <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
                        </option>                    <?php } ?>                </select>            </form>        </td>        <td id="znackeClan" style="width:100%">            <div>            </div>        </td>    </tr>    <tr>        <td></td>        <td>            <center>                <br>                <h2>Dodavanje značaka<h2>                        <br>            </center>        </td>    </tr>    <tr>        <br><br>        <td>            <form action="" method="POST">                <select id="znacke" name="ListaZnacaka" size="10">                    <option value="-1">Spisak bedževa</option>                    <option value="-1">-----------------------------------</option>                    <?php  $_smarty_tpl->tpl_vars['znacka'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['znacka']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['znacke']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['znacka']->key => $_smarty_tpl->tpl_vars['znacka']->value) {
$_smarty_tpl->tpl_vars['znacka']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['znacka']->key;
?>                        <option value="<?php echo $_smarty_tpl->tpl_vars['znacka']->value['id'];?>
" onclick="LoadAddBadgesForm('znackeForma')"><?php echo $_smarty_tpl->tpl_vars['znacka']->value['naziv'];?>
</option>                    <?php } ?>                </select>            </form>        </td>        <td id="znackeForma" style="width:100%">            <div>            </div>        </td>    </tr></table><br><br><h2>Dodavanje novog bedža u sistem</h2><br><div style='width:100%'>    <?php if ($_smarty_tpl->tpl_vars['msg']->value!='') {?>    <p><?php echo $_smarty_tpl->tpl_vars['msg']->value;?>
        <?php }?>    <form style='text-align:left' ENCTYPE="multipart/form-data" action="dodajZnacke.php" method="POST">        <label>Naziv bedža:</label><br><input type='text' size='20' name='naziv'><br><br>        <label>Izaberite sliku:</label><br><input name='userfile' type='file'><br>        <input type="submit" name="submit" value="Dodaj Bedž" class="formbutton">    </form></div></div><?php }} ?>
