<?php /* Smarty version Smarty-3.1.21-dev, created on 2021-01-02 17:46:14
         compiled from "tpl/glasaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2831602645ff0a356ca2da7-83886782%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dab50c7797f56b069475a88d7abaad8db622eced' => 
    array (
      0 => 'tpl/glasaj.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2831602645ff0a356ca2da7-83886782',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'pom' => 0,
    'gl' => 0,
    'opcije' => 0,
    'opcija' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5ff0a356d1d1b6_31373413',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5ff0a356d1d1b6_31373413')) {function content_5ff0a356d1d1b6_31373413($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <?php if ($_smarty_tpl->tpl_vars['pom']->value==3) {?>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <center><h2>Uspesno ste glasali !!!</h2></center>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>                <br>            <?php } elseif ($_smarty_tpl->tpl_vars['pom']->value==2) {?>                <form method="post" action="glasaj.php">                    <label><?php echo $_smarty_tpl->tpl_vars['gl']->value['ime'];?>
</label> - <?php echo $_smarty_tpl->tpl_vars['gl']->value['datumk'];?>
<br>                    <?php echo $_smarty_tpl->tpl_vars['gl']->value['opis'];?>
<br>                    <input type="hidden" name="idGlasanja" value="<?php echo $_smarty_tpl->tpl_vars['gl']->value['id'];?>
">                    <input type="hidden" name="tipGlasanja" value="<?php echo $_smarty_tpl->tpl_vars['gl']->value['tip'];?>
">                    <?php $_smarty_tpl->tpl_vars["opcije"] = new Smarty_variable($_smarty_tpl->tpl_vars['gl']->value['opcije'], null, 0);?>                    <table>                        <?php if ($_smarty_tpl->tpl_vars['gl']->value['tip']=='jedan') {?>                            <?php  $_smarty_tpl->tpl_vars['opcija'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['opcija']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['opcije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['opcija']->key => $_smarty_tpl->tpl_vars['opcija']->value) {
$_smarty_tpl->tpl_vars['opcija']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['opcija']->key;
?>                                <tr>                                    <td><?php echo $_smarty_tpl->tpl_vars['opcija']->value['ime'];?>
</td>                                    <td><input type="radio" name="opcijaR" value="<?php echo $_smarty_tpl->tpl_vars['opcija']->value['id'];?>
"/></td>                                </tr>                            <?php } ?>                        <?php } else { ?>                            <?php  $_smarty_tpl->tpl_vars['opcija'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['opcija']->_loop = false;
 $_smarty_tpl->tpl_vars['id'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['opcije']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['opcija']->key => $_smarty_tpl->tpl_vars['opcija']->value) {
$_smarty_tpl->tpl_vars['opcija']->_loop = true;
 $_smarty_tpl->tpl_vars['id']->value = $_smarty_tpl->tpl_vars['opcija']->key;
?>                                <tr>                                    <td><?php echo $_smarty_tpl->tpl_vars['opcija']->value['ime'];?>
</td>                                    <td><input type="checkbox" name="opcijaC[]" value="<?php echo $_smarty_tpl->tpl_vars['opcija']->value['id'];?>
"/></td>                                </tr>                            <?php } ?>                        <?php }?>                    </table>                    <input type="submit" value="Glasaj" style="margin: 20px 0px" class="formbutton" name="submitG">                </form>            <?php } elseif ($_smarty_tpl->tpl_vars['pom']->value==1) {?>                <br>                <center><h2>Ne možete glasati na ovom glasanju!!!</h2></center>            <?php }?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
