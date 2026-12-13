<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-02-26 20:31:49
         compiled from "tpl/clanDogadjaji.tpl" */ ?>
<?php /*%%SmartyHeaderCode:161208666054ef74a5322765-75875285%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1afa5a318c6b3f45fca07b8c68a21f6da84d9b55' => 
    array (
      0 => 'tpl/clanDogadjaji.tpl',
      1 => 1424373425,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '161208666054ef74a5322765-75875285',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dogadjaji' => 0,
    'dogadjaj' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74a53ec9f0_23101968',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74a53ec9f0_23101968')) {function content_54ef74a53ec9f0_23101968($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ('header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<div id="content">    <div id="page">        <div class="innerpage">            <center>                <br>                <h3>Izaberite dogadjaj koji želite da pogledate:</h3> <br>                <form method="post" action="pogledajDogadjaj.php">                    <select name="dogadjaji" size="20">                        <?php  $_smarty_tpl->tpl_vars['dogadjaj'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['dogadjaj']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['dogadjaji']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['dogadjaj']->key => $_smarty_tpl->tpl_vars['dogadjaj']->value) {
$_smarty_tpl->tpl_vars['dogadjaj']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['dogadjaj']->key;
?>                            <option value="<?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['dogadjaj']->value['naziv'];?>
</option>                        <?php } ?>                    </select> <br>                    <input type="submit" value="Izaberi" style="margin: 40px 100px" class="formbutton" name="submit">                </form>                <?php echo '<script'; ?>
>                    $(function () {                        var dates = $("#from, #to").datepicker({                            defaultDate: "+1w",                            changeMonth: true,                            changeYear: true,                            numberOfMonths: 1,                            dateFormat: 'dd-mm-yy',                            onSelect: function (selectedDate) {                                var option = this.id == "from" ? "minDate" : "maxDate",                                        instance = $(this).data("datepicker"),                                        date = $.datepicker.parseDate(                                                instance.settings.dateFormat ||                                                $.datepicker._defaults.dateFormat,                                                selectedDate, instance.settings);                                dates.not(this).datepicker("option", option, date);                                $("#" + this.id).css("color", "#000000");                                $("#" + ("from" ? "to" : "from")).Watermark(("from" ? "Do" : "Od"));                            }                        });                        $("#from").Watermark("Od");                        $("#to").Watermark("Do");                    });                <?php echo '</script'; ?>
>                <form method="post" action="clandogadjaji.php">                    <center>                        <input type="text" id="from" name="from" size='30'/>                        -                        <input type="text" id="to" name="to" size='30'/>                        <input type="submit" value="Promeni period" style="margin: 0px 10px" class="formbutton"                               name="submit">                </form>            </center>        </div>    </div>    <div id="sidebar">        <?php echo $_smarty_tpl->getSubTemplate ('sidebar.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
    </div>    <div class="clear"></div></div><div id="footer">    <p>&copy; 2009-2011 BEST Niš. Developed by: Ivča, Boža & Aki - IT team</p></div></div></body></html><?php echo $_smarty_tpl->getSubTemplate ('feedback.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>
