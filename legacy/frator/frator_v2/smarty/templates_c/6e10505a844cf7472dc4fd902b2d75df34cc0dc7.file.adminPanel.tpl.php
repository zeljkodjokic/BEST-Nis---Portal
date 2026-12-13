<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-08-23 18:29:18
         compiled from "tpl/adminPanel.tpl" */ ?>
<?php /*%%SmartyHeaderCode:91756391457322d8e3f1b38-95884311%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6e10505a844cf7472dc4fd902b2d75df34cc0dc7' => 
    array (
      0 => 'tpl/adminPanel.tpl',
      1 => 1471968404,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '91756391457322d8e3f1b38-95884311',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_57322d8e4be982_26702675',
  'variables' => 
  array (
    'isAdmin' => 0,
    'sviClanovi' => 0,
    'clan' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_57322d8e4be982_26702675')) {function content_57322d8e4be982_26702675($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php if ($_smarty_tpl->tpl_vars['isAdmin']->value==true) {?>
    <div id="adminPanel">
        <h3>Lista već postojećih admina</h3>
        <div id="adminLista">
            <?php echo $_smarty_tpl->getSubTemplate ('adminListaFetch.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

        </div>
        <h3>Dodaj admina</h3>
        <div>
            <select class="ui-selectmenu-button ui-widget ui-state-default ui-corner-all" name="clanovi" id="clanovi"">
            <?php  $_smarty_tpl->tpl_vars['clan'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['clan']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['sviClanovi']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['clan']->key => $_smarty_tpl->tpl_vars['clan']->value) {
$_smarty_tpl->tpl_vars['clan']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['clan']->key;
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['clan']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['clan']->value['ime'];?>
 <?php echo $_smarty_tpl->tpl_vars['clan']->value['prezime'];?>
 - <?php echo $_smarty_tpl->tpl_vars['clan']->value['nadimak'];?>
</option>
            <?php } ?>
            </select>
        </div>
        <div>
            <input type="button" style="float: left" value="Dodaj selektovanog člana u admin listu"
                   onclick="addToAdminList()">
        </div>
    </div>
<?php } else { ?>
    <h2>Niste admin!!!</h2>
<?php }?>
<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
