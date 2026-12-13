<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-04-07 15:43:01
         compiled from "tpl/badgesAddToMemberDiv.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10168798435523dee560fdb8-26238869%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '632d0d3c04e55075c4429f9f36c063a3fbfba2da' => 
    array (
      0 => 'tpl/badgesAddToMemberDiv.tpl',
      1 => 1428065463,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10168798435523dee560fdb8-26238869',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'znacka' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_5523dee5698e89_96153067',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5523dee5698e89_96153067')) {function content_5523dee5698e89_96153067($_smarty_tpl) {?><center>    <div>        <div tyle="float:left">            <img src="<?php echo $_smarty_tpl->tpl_vars['znacka']->value['putanja'];?>
"/>            <h3><?php echo $_smarty_tpl->tpl_vars['znacka']->value['naziv'];?>
</h3>            <br>            <br>        </div>        <div style="clear:left">            <h4>Opis: &nbsp;                <h4>                    <form action="" method="POST">                        <input id="znackaOpis" size="50" type="text" name="Opis" value=""/><br><br>                        <input class="formbutton" type="button" onclick="AddBadgeToMember()" name="Dodaj"                               value="Dodaj"/>                        <input class="formbutton" type="button" onclick="DeleteBadge()" name="Briši"                               value="Obriši značku"/>                    </form>        </div>    </div>    <center><?php }} ?>
