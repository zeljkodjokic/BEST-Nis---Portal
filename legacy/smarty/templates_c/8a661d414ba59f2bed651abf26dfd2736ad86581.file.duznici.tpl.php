<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-05-26 11:37:25
         compiled from "tpl/duznici.tpl" */ ?>
<?php /*%%SmartyHeaderCode:140164408355643ed5968348-82310617%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8a661d414ba59f2bed651abf26dfd2736ad86581' => 
    array (
      0 => 'tpl/duznici.tpl',
      1 => 1428065468,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '140164408355643ed5968348-82310617',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'korisnici' => 0,
    'k' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_55643ed5a569f8_27351474',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55643ed5a569f8_27351474')) {function content_55643ed5a569f8_27351474($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <h3> Dužnici </h3> <br>                <table>                    <tr>                        <td><label> Ime i prezime </label></td>                        <td><label>E-mail</label></td>                        <td><label>Mobilni</label></td>                    </tr>                    <?php  $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['k']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['korisnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['k']->key => $_smarty_tpl->tpl_vars['k']->value) {
$_smarty_tpl->tpl_vars['k']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['k']->key;
?>                        <tr>                            <td> <?php echo $_smarty_tpl->tpl_vars['k']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['k']->value['prezime'];?>
</td>                            <td> <?php echo $_smarty_tpl->tpl_vars['k']->value['eMail'];?>
</td>                            <td> <?php echo $_smarty_tpl->tpl_vars['k']->value['brMobil'];?>
</td>                        </tr>                    <?php } ?>                </table>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuBlagajnik.php">Home</a></li>            <li><a href="clanarina.php">Uplata članarine </a></li>            <li><a href="evidencija.php"> Platili članarinu </a></li>            <li><a href="duznici.php" class="selected">Dužnici</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php }} ?>
