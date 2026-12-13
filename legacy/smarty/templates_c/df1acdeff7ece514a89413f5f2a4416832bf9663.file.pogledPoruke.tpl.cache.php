<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:31:44
         compiled from "tpl/pogledPoruke.tpl" */ ?>
<?php /*%%SmartyHeaderCode:147767933354ef74a0e9f4f3-13455607%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'df1acdeff7ece514a89413f5f2a4416832bf9663' => 
    array (
      0 => 'tpl/pogledPoruke.tpl',
      1 => 1424373435,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '147767933354ef74a0e9f4f3-13455607',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'clanovi' => 0,
    'clan' => 0,
    'info' => 0,
    'poruke' => 0,
    'p' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74a107a004_61649271',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74a107a004_61649271')) {function content_54ef74a107a004_61649271($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <h2>Pošalji poruku:</h2>            <?php echo '<script'; ?>
>                ClanAutocomplete();                $(function () {                    $("#primac").combobox();                    $("#toggle").click(function () {                        $("#primac").toggle();                    });                });            <?php echo '</script'; ?>
>            <form ENCTYPE="multipart/form-data" action="pogledPoruke.php" method="POST">                <table>                    <tr>                        <td>                            <label>Poruka za: </label>                            <div class="ui-widget">                                <select id="primac" name="primac">                                    <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['clanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>                                        <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
 <?php if ($_smarty_tpl->tpl_vars['clan']->value['nadimak']!='') {?>- <?php echo $_smarty_tpl->tpl_vars['clan']->value['nadimak'];?>
 <?php }?>                                        </option>                                    <?php } ?>                                </select>                            </div>                        </td>                    </tr>                    <tr>                        <td>                            <textarea rows="6" cols="45" name="poruka"></textarea>                        </td>                    </tr>                    <tr>                        <td>                            <center><input type="submit" name="submitS" value="Pošalji poruku" class="formbutton">                            </center>                        </td>                    </tr>                </table>            </form>            <label><?php echo $_smarty_tpl->tpl_vars['info']->value;?>
<label><br>                    <br>                    <h2>Primljene poruke:</h2>                    <?php  $_smarty_tpl->tpl_vars['p'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['p']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['poruke']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['p']->key => $_smarty_tpl->tpl_vars['p']->value) {
$_smarty_tpl->tpl_vars['p']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['p']->key;
?>                        <b><?php echo $_smarty_tpl->tpl_vars['p']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['p']->value['prezime'];?>
</b>                        - <?php echo $_smarty_tpl->tpl_vars['p']->value['datum'];?>
                        <form action="pogledPoruke.php" id="p<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
" method="post" style="display: none;">                            <input type="hidden" name="submitD" value="<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
"/>                        </form>                        <a href="javascript:" onclick="document.getElementById('p<?php echo $_smarty_tpl->tpl_vars['p']->value['id'];?>
').submit()">Obriši</a>                        <br>                        <?php echo $_smarty_tpl->tpl_vars['p']->value['poruka'];?>
                        <br>                        <br>                    <?php } ?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivca, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
