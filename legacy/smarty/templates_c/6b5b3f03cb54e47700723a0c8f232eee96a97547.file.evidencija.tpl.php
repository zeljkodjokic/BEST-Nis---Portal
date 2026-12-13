<?php /* Smarty version Smarty-3.1.21-dev, created on 2023-09-07 17:43:35
         compiled from "tpl/evidencija.tpl" */ ?>
<?php /*%%SmartyHeaderCode:141252342864f9efa7a0b816-57813288%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6b5b3f03cb54e47700723a0c8f232eee96a97547' => 
    array (
      0 => 'tpl/evidencija.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '141252342864f9efa7a0b816-57813288',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'brisanje' => 0,
    'stampa' => 0,
    's' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_64f9efa7a1b824_27187699',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_64f9efa7a1b824_27187699')) {function content_64f9efa7a1b824_27187699($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <h3> Članarina </h3> <br>                <?php if ($_smarty_tpl->tpl_vars['brisanje']->value==1) {?>                    <h4> Uspešno ste obrisali članarinu </h4>                    <br>                <?php }?>                <table>                    <tr>                        <td><label> Ime i prezime </label></td>                        <td><label>Datum uplate</label></td>                        <td><label>Datum isteka</label></td>                        <td><label>Iznos</label></td>                        <td><label>Brisanje</label></td>                    </tr>                    <?php  $_smarty_tpl->tpl_vars['s'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['s']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['stampa']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['s']->key => $_smarty_tpl->tpl_vars['s']->value) {
$_smarty_tpl->tpl_vars['s']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['s']->key;
?>                        <tr>                            <td> <?php echo $_smarty_tpl->tpl_vars['s']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['s']->value['prezime'];?>
</td>                            <td> <?php echo $_smarty_tpl->tpl_vars['s']->value['datum'];?>
</td>                            <td> <?php echo $_smarty_tpl->tpl_vars['s']->value['datumKraj'];?>
</td>                            <td> <?php echo $_smarty_tpl->tpl_vars['s']->value['iznos'];?>
</td>                            <td><a href="evidencija.php?prom1=<?php echo $_smarty_tpl->tpl_vars['s']->value['id'];?>
"> Obriši</a></td>                        </tr>                    <?php } ?>                </table>            </center>        </div>    </div>    <div id="sidebar">        <ul>            <li><a href="menuBlagajnik.php">Home</a></li>            <li><a href="clanarina.php">Uplata članarine </a></li>            <li><a href="evidencija.php" class="selected"> Platili članarinu </a></li>            <li><a href="duznici.php">Dužnici</a></li>            <li><a href="index.php?mode=logout">Odjavi Se</a></li>        </ul>    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009. BEST Niš. Developed by: Ivča, Aki & Boža - IT team</p></div></div></body></html><?php }} ?>
