<?php /* Smarty version Smarty-3.1.21-dev, created on 2020-11-06 00:28:34
         compiled from "tpl/pogledajProjekat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13259224155fa48aa23fad97-39278478%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '822de057f939b24e84d08064e606112f53f496cc' => 
    array (
      0 => 'tpl/pogledajProjekat.tpl',
      1 => 1602695216,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13259224155fa48aa23fad97-39278478',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'projekat' => 0,
    'brUcesnika' => 0,
    'ucesnici' => 0,
    'ucesnik' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5fa48aa241d180_93335651',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5fa48aa241d180_93335651')) {function content_5fa48aa241d180_93335651($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <br>            <h2><?php echo $_smarty_tpl->tpl_vars['projekat']->value['naziv'];?>
</h2><br>            Organizator: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['organizator'];?>
<br>            Datum pocetka: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['pocetak'];?>
<br>            Datum zavrsetka: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['kraj'];?>
<br>            Mesto: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['mesto'];?>
<br>            Opis dogadjaja: <?php echo $_smarty_tpl->tpl_vars['projekat']->value['opis'];?>
<br>            <br>            <?php if ($_smarty_tpl->tpl_vars['brUcesnika']->value!=0) {?>                <h3>Učesnici:</h3>                <br>                <?php  $_smarty_tpl->tpl_vars['ucesnik'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ucesnik']->_loop = false;
 $_smarty_tpl->tpl_vars['j'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['ucesnici']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ucesnik']->key => $_smarty_tpl->tpl_vars['ucesnik']->value) {
$_smarty_tpl->tpl_vars['ucesnik']->_loop = true;
 $_smarty_tpl->tpl_vars['j']->value = $_smarty_tpl->tpl_vars['ucesnik']->key;
?>                    <b><?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['prezime'];?>
</b>                    , uloga: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['uloga'];?>
                    <br>                    <?php if ($_smarty_tpl->tpl_vars['ucesnik']->value['napomena']=="DA") {?>                        Opis: <?php echo $_smarty_tpl->tpl_vars['ucesnik']->value['opis'];?>
                        <br>                    <?php }?>                    <br>                <?php } ?>            <?php }?>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
