<?php /* Smarty version Smarty-3.1.21-dev, created on 2015-11-14 13:41:37
         compiled from "tpl/dokumentaTable.tpl" */ ?>
<?php /*%%SmartyHeaderCode:180560810756291f49be84f7-72128008%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '657893c0f13c6e23874d61d03513b67587ffe188' => 
    array (
      0 => 'tpl/dokumentaTable.tpl',
      1 => 1447439809,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '180560810756291f49be84f7-72128008',
  'function' => 
  array (
  ),
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_56291f49cba460_90390616',
  'variables' => 
  array (
    'current' => 0,
    'msg' => 0,
    'sortOrderExt' => 0,
    'sortOrderName' => 0,
    'sortOrderSize' => 0,
    'fratorAdmin' => 0,
    'files' => 0,
    'doc' => 0,
    'admin' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_56291f49cba460_90390616')) {function content_56291f49cba460_90390616($_smarty_tpl) {?><form action="" method="POST" name="add">
    <link>
    Napravi novi direktorijum:</ling><br><input type="text" id="addfolder" name="addfolder">
    <input type="button" onclick="ftp_mkdir('<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
')" class="formbutton" value="Napravi" name="submit">
</form>
<br>

<form action=dokumenta.php method="post" enctype="multipart/form-data" onsubmit="CheckFtpFileForm()">
    <input type="hidden" name="folder" value="<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
">
    <link>
    Dodaj novu datoteku (max 25 Mb):</link><br><input type="file" id="newfile" name="new_file">
    <input type="submit" name="submit" value="Dodaj" class="formbutton">
</form>

<br>
<?php if ($_smarty_tpl->tpl_vars['msg']->value!='') {?>
    <h3><?php echo $_smarty_tpl->tpl_vars['msg']->value;?>
</h3>
<?php }?>
<br>
<table id="ftp_table" style="width:100%" frame="border">
    <tr>
        <th>
            Tip
            <?php if ($_smarty_tpl->tpl_vars['sortOrderExt']->value=="asc") {?>
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("ext_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php } else { ?>
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("ext_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php }?>
        </th>
        <th>
            Naziv
            <?php if ($_smarty_tpl->tpl_vars['sortOrderName']->value=="asc") {?>
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("name_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php } else { ?>
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("name_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php }?>
        </th>
        <th>
            Veličina [Kb]
            <?php if ($_smarty_tpl->tpl_vars['sortOrderSize']->value=="asc") {?>
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("size_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php } else { ?>
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("size_sort", "<?php echo $_smarty_tpl->tpl_vars['current']->value;?>
")'/>
            <?php }?>
        </th>
        <?php if ($_smarty_tpl->tpl_vars['fratorAdmin']->value==true) {?>
            <th>
            </th>
        <?php }?>
    </tr>
    <?php  $_smarty_tpl->tpl_vars['doc'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['doc']->_loop = false;
 $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['files']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['smarty']->value['foreach']["docLoop"]['iteration']=0;
foreach ($_from as $_smarty_tpl->tpl_vars['doc']->key => $_smarty_tpl->tpl_vars['doc']->value) {
$_smarty_tpl->tpl_vars['doc']->_loop = true;
 $_smarty_tpl->tpl_vars['i']->value = $_smarty_tpl->tpl_vars['doc']->key;
 $_smarty_tpl->tpl_vars['smarty']->value['foreach']["docLoop"]['iteration']++;
?>
    <tr id=<?php if ($_smarty_tpl->getVariable('smarty')->value['foreach']['docLoop']['iteration']%2==0) {?>"even"<?php } else { ?>"odd"<?php }?>>
        <td style="width:45px;text-align:center">
        <?php if ($_smarty_tpl->tpl_vars['doc']->value['ext']=="fold") {?>
            <img src="images/folder.png"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".pdf") {?>
            <img src="images/pdf.png"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".doc") {?>
            <img src="images/doc.png"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".jpg") {?>
            <img src="images/jpg.gif"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".ppt") {?>
            <img src="images/ppt.png"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".rar") {?>
            <img src="images/rar.gif"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']==".zip") {?>
            <img src="images/zip.gif"/>
        <?php } elseif ($_smarty_tpl->tpl_vars['doc']->value['ext']=="up") {?>
            <img src="images/up.png"/>
        <?php } else { ?>
            <img src="images/file.png"/>
        <?php }?>
        </td>
        <td style="width:75%">
        <?php if ($_smarty_tpl->tpl_vars['doc']->value['ext']=="fold"||$_smarty_tpl->tpl_vars['doc']->value['ext']=="up") {?>
            <p id="link" onclick="ftp_open('<?php echo $_smarty_tpl->tpl_vars['doc']->value['link'];?>
')"><?php echo $_smarty_tpl->tpl_vars['doc']->value['ime'];?>

        <?php } else { ?>
            <a href='<?php echo $_smarty_tpl->tpl_vars['doc']->value['link'];?>
'><?php echo $_smarty_tpl->tpl_vars['doc']->value['ime'];?>
</a>
        <?php }?>
        </td>
        <td style="text-align:right">
        <?php echo $_smarty_tpl->tpl_vars['doc']->value['size'];?>

        </td>
        <?php if ($_smarty_tpl->tpl_vars['doc']->value['delete']!=''&&$_smarty_tpl->tpl_vars['doc']->value['ext']!="up") {?>
        <td style="width:35px">
        <img id="ftp_delete" src="images/delete.png" onclick="ftp_delete_file('<?php echo $_smarty_tpl->tpl_vars['doc']->value['delete'];?>
')" title="Delete file"/>
        </td>
        <?php } elseif ($_smarty_tpl->tpl_vars['admin']->value=="true") {?>
        <td style="width:35px">
        </td>
        <?php }?>
    </tr>
    <?php } ?>
</table><br><?php }} ?>
