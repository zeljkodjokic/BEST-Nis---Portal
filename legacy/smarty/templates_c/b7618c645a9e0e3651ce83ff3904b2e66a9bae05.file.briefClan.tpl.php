<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-06 11:39:42
         compiled from "tpl/briefClan.tpl" */ ?>
<?php /*%%SmartyHeaderCode:123023031354fa3ea5c6bac2-95580834%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b7618c645a9e0e3651ce83ff3904b2e66a9bae05' => 
    array (
      0 => 'tpl/briefClan.tpl',
      1 => 1428065464,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '123023031354fa3ea5c6bac2-95580834',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54fa3ea5e444d6_89913182',
  'variables' => 
  array (
    'slika' => 0,
    'nadimak' => 0,
    'ime' => 0,
    'prezime' => 0,
    'fax' => 0,
    'status' => 0,
    'tim' => 0,
    'napomena' => 0,
    'znacke' => 0,
    'brDogadjaja' => 0,
    'dogadjaji' => 0,
    'dog' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54fa3ea5e444d6_89913182')) {function content_54fa3ea5e444d6_89913182($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page_1">        <div class="innerpage">            <br><br>            <table>                <tr>                    <td align="left" width="120px">                        <div id="pozSlika">                            <?php if ($_smarty_tpl->tpl_vars['slika']->value=='') {?>                                <img src="slike/clanovi/noImage.jpg" id="clanSlika"/>                            <?php } else { ?>                                <img src="<?php echo $_smarty_tpl->tpl_vars['slika']->value;?>
" id="clanSlika"/>                            <?php }?>                        </div>                    </td>                    <td align="left">                        <?php if ($_smarty_tpl->tpl_vars['nadimak']->value!='') {?>                            <b><label>Nadimak: </label></b>                            <?php echo $_smarty_tpl->tpl_vars['nadimak']->value;?>
                            <br>                        <?php }?>                        <b><label>Ime: </label></b> <?php echo $_smarty_tpl->tpl_vars['ime']->value;?>
<br>                        <b><label>Prezime:</label></b> <?php echo $_smarty_tpl->tpl_vars['prezime']->value;?>
<br>                        <br>                        <b><label>Fakultet:</label></b> <?php echo $_smarty_tpl->tpl_vars['fax']->value;?>
<br>                        <b><label>Status:</label></b> <?php echo $_smarty_tpl->tpl_vars['status']->value;?>
<br>                        <b><label>Tim:</label></b> <?php echo $_smarty_tpl->tpl_vars['tim']->value;?>
<br>                        <?php if ($_smarty_tpl->tpl_vars['napomena']->value!='') {?>                            <b><label>Napomena:</label></b>                            <?php echo $_smarty_tpl->tpl_vars['napomena']->value;?>
                            <br>                        <?php }?>                    </td>                </tr>            </table>            <?php if (isset($_smarty_tpl->tpl_vars['znacke']->value)) {?>                <?php echo $_smarty_tpl->getSubTemplate ("badges.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
            <?php } else { ?>                <br>            <?php }?>            <div style="clear:both">                <?php if ($_smarty_tpl->tpl_vars['brDogadjaja']->value!=0) {?>                    <br>                    <h2>Dogadjaji:</h2>                    <br>                    <?php  $_smarty_tpl->tpl_vars['dog'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dog']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dog']->key => $_smarty_tpl->tpl_vars['dog']->value) {
$_smarty_tpl->tpl_vars['dog']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['dog']->key;
?>                        <b><?php echo $_smarty_tpl->tpl_vars['dog']->value['naziv'];?>
</b>                        , uloga: <?php echo $_smarty_tpl->tpl_vars['dog']->value['uloga'];?>
                        <br>                        <?php if ($_smarty_tpl->tpl_vars['dog']->value['napomena']=="DA") {?>                            Opis: <?php echo $_smarty_tpl->tpl_vars['dog']->value['opisUloge'];?>
                            <br>                        <?php }?>                    <?php } ?>                <?php }?>            </div>        </div>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Ni�. Developed by: Iv�a, Bo�a & Aki - IT team</p></div></div></body></html> <?php }} ?>
