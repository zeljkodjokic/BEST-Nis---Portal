<?php /* Smarty version Smarty-3.1.21-dev, created on 2016-09-06 22:42:44
         compiled from "tpl/kompanijaDodaj.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5193196565732e549762224-06336811%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '01fb5b11e822da0a435447aeaa5ed8bd32c99a83' => 
    array (
      0 => 'tpl/kompanijaDodaj.tpl',
      1 => 1471968408,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5193196565732e549762224-06336811',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5732e549818f83_53875290',
  'variables' => 
  array (
    'fratorAdmin' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5732e549818f83_53875290')) {function content_5732e549818f83_53875290($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

<?php if ($_smarty_tpl->tpl_vars['fratorAdmin']->value==true) {?>
<div id="content" class="content">
	<?php echo $_smarty_tpl->getSubTemplate ('addComp.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>

</div>
<?php } else { ?>
<div id="content" class="content">
    <h3>Nemate pristupa dodavanju kompanija</h3>
    <div id="kompanije-spreadsheet-wrapper">
        <div id="kompanija-spreadsheet-container">
            <p class="kompanija-spreadsheet-text">Možete predložiti kompanije u tabeli ispod.</p>
            <p class="kompanija-spreadsheet-text">
                <a href="https://docs.google.com/spreadsheets/d/1l0tt7x2V1IuNdx7kmnBXHz3gmRI_pgPJIlY67XVrUak/edit?usp=sharing">
                    Link ka tabeli
                </a>
            </p>
        </div>
    </div>
</div>
<?php }?>
<?php echo $_smarty_tpl->getSubTemplate ('sidebarNewsOnly.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>



<?php echo $_smarty_tpl->getSubTemplate ('footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, null, array(), 0);?>
<?php }} ?>
