<?php /*%%SmartyHeaderCode:124205412354ef74a79a94e6-59370208%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '95d23253e8f2a9f69cec51e5ffbe4d8dca23757c' => 
    array (
      0 => 'tpl/dokumentaTable.tpl',
      1 => 1424373428,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '124205412354ef74a79a94e6-59370208',
  'version' => 'Smarty-3.1.21-dev',
  'unifunc' => 'content_54ef74af37e7a5_46614066',
  'has_nocache_code' => false,
  'cache_lifetime' => 1800,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_54ef74af37e7a5_46614066')) {function content_54ef74af37e7a5_46614066($_smarty_tpl) {?><form action="" method="POST" name="add">    <link>    Napravi novi direktorijum:</ling><br><input type="text" id="addfolder" name="addfolder">    <input type="button" onclick="ftp_mkdir('portal/dokumenti/Izveštaji')" class="formbutton" value="Napravi" name="submit"></form><br><form action=dokumenta.php method="post" enctype="multipart/form-data" onsubmit="CheckFtpFileForm()">    <input type="hidden" name="folder" value="portal/dokumenti/Izveštaji">    <link>    Dodaj novu datoteku (max 25 Mb):</link><br><input type="file" id="newfile" name="new_file">    <input type="submit" name="submit" value="Dodaj" class="formbutton"></form><br><br><table id="ftp_table" style="width:100%" frame="border">    <tr>        <th>            Tip                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("ext_sort", "portal/dokumenti/Izveštaji")'/>                    </th>        <th>            Naziv                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("name_sort", "portal/dokumenti/Izveštaji")'/>                    </th>        <th>            Veličina [Kb]                            <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("size_sort", "portal/dokumenti/Izveštaji")'/>                    </th>            </tr>        <tr id="odd">    <td style="width:45px;text-align:center">                <img src="images/up.png"/>        </td>    <td style="width:75%">                <p id="link" onclick="ftp_open('dokumenta.php?folder=portal/dokumenti')">[UP]        </td>    <td style="text-align:right">            </td>        </tr>        <tr id=        "even">    <td style="width:45px;text-align:center">                <img src="images/pdf.png"/>        </td>    <td style="width:75%">                <a href='../portal/dokumenti/Izveštaji/Izvestaj_sa_trainShop_beRICHER11.pdf'>Izvestaj_sa_trainShop_beRICHER11.pdf</a>        </td>    <td style="text-align:right">        342    </td>        </tr>    </table><br><?php }} ?>
