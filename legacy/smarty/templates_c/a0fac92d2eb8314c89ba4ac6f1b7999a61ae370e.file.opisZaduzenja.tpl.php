<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-10-15 14:05:20
         compiled from "tpl/opisZaduzenja.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5709639625f883b0058f9f0-92059641%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a0fac92d2eb8314c89ba4ac6f1b7999a61ae370e' => 
    array (
      0 => 'tpl/opisZaduzenja.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5709639625f883b0058f9f0-92059641',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'brDogadjaja' => 0,
    'dogadjaji' => 0,
    'dog' => 0,
    'brProjekta' => 0,
    'projekti' => 0,
    'proj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5f883b005ab1a4_45570329',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5f883b005ab1a4_45570329')) {function content_5f883b005ab1a4_45570329($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <div style="width: 345px">                    <?php if ($_smarty_tpl->tpl_vars['brDogadjaja']->value!=0) {?>                        <br>                        <h2>Dogadjaji:</h2>                        <br>                        <form method="post" action="opisZaduzenja.php">                            <?php  $_smarty_tpl->tpl_vars['dog'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dog']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dog']->key => $_smarty_tpl->tpl_vars['dog']->value) {
$_smarty_tpl->tpl_vars['dog']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['dog']->key;
?>                                <p style="text-align: left"><b><?php echo $_smarty_tpl->tpl_vars['dog']->value['naziv'];?>
</b>, uloga: <?php echo $_smarty_tpl->tpl_vars['dog']->value['uloga'];?>
                                    <br>Opis:<br></p>                                <textarea rows="5" cols="40" name="opisD[]"><?php echo $_smarty_tpl->tpl_vars['dog']->value['opisUloge'];?>
</textarea>                                <br>                                <input type="hidden" name="idUlogaD[]" value="<?php echo $_smarty_tpl->tpl_vars['dog']->value['uID'];?>
">                            <?php } ?>                            <br>                            <small><b> Napomena: </b> Prilikom opisa zaduzenja ne koristiti navodnike! <br> <br></small>                            <input type="submit" value="Sačuvaj Izmene" style="margin: 20px 90px" class="formbutton"                                   name="submitD">                        </form>                    <?php }?>                    <?php if ($_smarty_tpl->tpl_vars['brProjekta']->value!=0) {?>                        <br>                        <h2>Projekti:</h2>                        <br>                        <form method="post" action="opisZaduzenja.php">                            <?php  $_smarty_tpl->tpl_vars['proj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['proj']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['projekti']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['proj']->key => $_smarty_tpl->tpl_vars['proj']->value) {
$_smarty_tpl->tpl_vars['proj']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['proj']->key;
?>                                <p style="text-align: left"><b><?php echo $_smarty_tpl->tpl_vars['proj']->value['naziv'];?>
</b>, uloga: <?php echo $_smarty_tpl->tpl_vars['proj']->value['uloga'];?>
                                    <br>Opis:<br></p>                                <textarea rows="5" cols="40" name="opisP[]"><?php echo $_smarty_tpl->tpl_vars['proj']->value['opisUloge'];?>
</textarea>                                <br>                                <input type="hidden" name="idUlogaP[]" value="<?php echo $_smarty_tpl->tpl_vars['proj']->value['uID'];?>
">                            <?php } ?>                            <br>                            <small><b> Napomena: </b> Prilikom opisa zaduzenja ne koristiti navodnike! <br> <br></small>                            <input type="submit" value="Sačuvaj Izmene" style="margin: 20px 90px" class="formbutton"                                   name="submitP">                        </form>                    <?php } elseif ($_smarty_tpl->tpl_vars['brDogadjaja']->value==0) {?>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                        <center><h2>Nemate zadatke za opis!!!</h2></center>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                        <br>                    <?php }?>                </div>            </center>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
