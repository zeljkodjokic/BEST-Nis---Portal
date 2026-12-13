<form action="" method="POST" name="add">
    <link>
    Napravi novi direktorijum:</ling><br><input type="text" id="addfolder" name="addfolder">
    <input type="button" onclick="ftp_mkdir('{$current}')" class="formbutton" value="Napravi" name="submit">
</form>
<br>

<form action=dokumenta.php method="post" enctype="multipart/form-data" onsubmit="CheckFtpFileForm()">
    <input type="hidden" name="folder" value="{$current}">
    <link>
    Dodaj novu datoteku (max 25 Mb):</link><br><input type="file" id="newfile" name="new_file">
    <input type="submit" name="submit" value="Dodaj" class="formbutton">
</form>

<br>
{if $msg != ""}
    <h3>{$msg}</h3>
{/if}
<br>
<table id="ftp_table" style="width:100%" frame="border">
    <tr>
        <th>
            Tip
            {if $sortOrderExt == "asc"}
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("ext_sort", "{$current}")'/>
            {else}
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("ext_sort", "{$current}")'/>
            {/if}
        </th>
        <th>
            Naziv
            {if $sortOrderName == "asc"}
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("name_sort", "{$current}")'/>
            {else}
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("name_sort", "{$current}")'/>
            {/if}
        </th>
        <th>
            Veličina [Kb]
            {if $sortOrderSize == "asc"}
                <img id="sortArrow" src="images/arrow_down.png" onclick='ftp_sort("size_sort", "{$current}")'/>
            {else}
                <img id="sortArrow" src="images/arrow_up.png" onclick='ftp_sort("size_sort", "{$current}")'/>
            {/if}
        </th>
        {if $fratorAdmin eq true}
            <th>
            </th>
        {/if}
    </tr>
    {foreach name="docLoop" item=doc key=i from=$files}
    <tr id={if $smarty.foreach.docLoop.iteration % 2 == 0}"even"{else}"odd"{/if}>
        <td style="width:45px;text-align:center">
        {if $doc.ext == "fold"}
            <img src="images/folder.png"/>
        {elseif $doc.ext == ".pdf"}
            <img src="images/pdf.png"/>
        {elseif $doc.ext == ".doc"}
            <img src="images/doc.png"/>
        {elseif $doc.ext == ".jpg"}
            <img src="images/jpg.gif"/>
        {elseif $doc.ext == ".ppt"}
            <img src="images/ppt.png"/>
        {elseif $doc.ext == ".rar"}
            <img src="images/rar.gif"/>
        {elseif $doc.ext == ".zip"}
            <img src="images/zip.gif"/>
        {elseif $doc.ext == "up"}
            <img src="images/up.png"/>
        {else}
            <img src="images/file.png"/>
        {/if}
        </td>
        <td style="width:75%">
        {if $doc.ext == "fold" || $doc.ext == "up" }
            <p id="link" onclick="ftp_open('{$doc.link}')">{$doc.ime}
        {else}
            <a href='{$doc.link}'>{$doc.ime}</a>
        {/if}
        </td>
        <td style="text-align:right">
        {$doc.size}
        </td>
        {if $doc.delete != "" && $doc.ext != "up"}
        <td style="width:35px">
        <img id="ftp_delete" src="images/delete.png" onclick="ftp_delete_file('{$doc.delete}')" title="Delete file"/>
        </td>
        {elseif $admin == "true"}
        <td style="width:35px">
        </td>
        {/if}
    </tr>
    {/foreach}
</table><br>