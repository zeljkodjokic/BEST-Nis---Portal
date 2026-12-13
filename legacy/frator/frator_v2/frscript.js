var t; //timer
var v = 0; //progressbar value
var imeKompanije;

var kompanijaBackup;

var autocompetecache = {}, lastXhr; //kesiranje autocomplete informacija

var adminLista = {};

function OnEditCompany() {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        kompanijaBackup = {};
        kompanijaBackup.ime = document.getElementById("imeK").value;
        kompanijaBackup.adresa = document.getElementById("adresaK").value;
        kompanijaBackup.telefon = document.getElementById("telefonK").value;
        kompanijaBackup.fax = document.getElementById("faxK").value;
        kompanijaBackup.mail = document.getElementById("mailK").value;
        kompanijaBackup.web = document.getElementById("webK").value;
        document.getElementById("kompInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";


        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kompInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "companyEdit.php?edit=true";
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

//implementiraj u companyEdit.php da se brise kompanija
function OnDeleteCompany() {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        kompanijaBackup = {};
        kompanijaBackup.ime = document.getElementById("imeK").value;
        kompanijaBackup.adresa = document.getElementById("adresaK").value;
        kompanijaBackup.telefon = document.getElementById("telefonK").value;
        kompanijaBackup.fax = document.getElementById("faxK").value;
        kompanijaBackup.mail = document.getElementById("mailK").value;
        kompanijaBackup.web = document.getElementById("webK").value;
        document.getElementById("kompInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        //bez fensi animacije. ovo jako brzo radi
        /*
         $( "#progressbar" ).progressbar({
         value: 0
         });
         t=setInterval("Tick()",100);
         */
    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kompInfo").innerHTML = xmlhttp.responseText;

        }
    };

    //salji mu da brise kompaniju - GET metoda
    var string = "companyEdit.php?delete=true";
    xmlhttp.open("GET", string);
    //salji
    xmlhttp.send();
}

function OnSaveCompany() {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        var imeK = document.getElementById("imeK").value;
        var adresaK = document.getElementById("adresaK").value;
        var telefonK = document.getElementById("telefonK").value;
        var faxK = document.getElementById("faxK").value;
        var mailK = document.getElementById("mailK").value;
        var webK = document.getElementById("webK").value;
        var gradK = $("#gradK").val();
        var delatnostK = $("#delatnostK").val();
        var opisK = document.getElementById("opisK").value;
        var aktivnaK = document.getElementById("aktivnaK").value;

        xmlhttp = new XMLHttpRequest();
        document.getElementById("kompInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        //fensi animacija
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kompInfo").innerHTML = xmlhttp.responseText;

        }
    };


    var string = "companyEdit.php?edit=false&" + "imeK=" + encodeURIComponent(imeK) + "&adresaK=" + encodeURIComponent(adresaK) + "&telefonK=" + telefonK + "&faxK=" + faxK + "&mailK=" + mailK + "&webK=" + encodeURIComponent(webK);
    string += "&gradK=" + gradK + "&delatnostK=" + delatnostK + "&opisK=" + encodeURIComponent(opisK) + "&aktivnaK=" + encodeURIComponent(aktivnaK);
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnNoSaveCompany() {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari

        document.getElementById("kompInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kompInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "companyEdit.php?edit=false";
    xmlhttp.open("GET", string);

    xmlhttp.send();
}


function goToNewsPage(page, max) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("newsPage").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:90%px;height:90%px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("newsPage").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "news.php?page=" + page + "&max=" + max;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnChangeContact() {
    var sel = document.getElementById("contacts");
    var listLength = sel.options.length;
    var id;

    for (var i = 0; i < listLength; i++) {
        if (sel.options[i].selected) {
            id = sel.options[i].value;
            break;
        }
    }


    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "contactInfo.php?action=change&contactId=" + id;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnEditContact(id) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "contactInfo.php?action=edit&contactId=" + id;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnDeleteContact(id) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "contactInfo.php?action=delete&contactId=" + id;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnAddContact(id) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "contactInfo.php?action=new&contactId=" + id;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnSaveContact(id) {
    var imeC = document.getElementById("imeC").value;
    var telC = document.getElementById("telC").value;
    var mailC = document.getElementById("mailC").value;
    var funC = document.getElementById("funC").value;
    var napC = document.getElementById("napC").value;

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari

        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string;
    if (id < 0) // dodaje se novi kontakt
    {
        string = "contactInfo.php?action=add" + "&imeC=" + encodeURIComponent(imeC) + "&telC=" + telC + "&mailC=" + mailC + "&funC=" + encodeURIComponent(funC) + "&napC=" + encodeURIComponent(napC);
    }
    else {
        string = "contactInfo.php?action=save&contactId=" + id + "&imeC=" + encodeURIComponent(imeC) + "&telC=" + telC + "&mailC=" + mailC + "&funC=" + encodeURIComponent(funC) + "&napC=" + encodeURIComponent(napC);
    }

    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnNoSaveContact(id) {

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kontaktInfo").innerHTML = xmlhttp.responseText;

        }
    };

    var string;
    if (id < 0) {
        string = "contactInfo.php?action=change&contactId=" + id;
    }
    else {
        string = "contactInfo.php?action=change&contactId=" + id;
    }
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function OnNewComentar() {
    var kom = document.getElementById("newKom").value;
    var tip = document.getElementById("tipKom").value;
    var ide = document.getElementById("sviEventi").value;
    var max = document.getElementById("maxComment").value;
    var from = document.getElementById("fromComment").value;
    var datum = document.getElementById("datum");

    if (datum != null) {
        datum2 = document.getElementById("datum").value;
        var string = "komentari.php?action=new&ide=" + ide + "&kom=" + encodeURIComponent(kom) + "&tip=" + tip + "&maxComment=" + max + "&fromComment=" + from +  "&datum_user=" + datum2;
    } else {
        var string = "komentari.php?action=new&ide=" + ide + "&kom=" + encodeURIComponent(kom) + "&tip=" + tip + "&maxComment=" + max + "&fromComment=" + from;
    }

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("realContent").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            console.log(xmlhttp.responseText);
            document.getElementById("realContent").innerHTML = xmlhttp.responseText;

        }
    };

    console.log(string);

    xmlhttp.open("POST", string);

    xmlhttp.send();
}


function OnDeleteComentar(idc) {
    //var kom = document.getElementById("newKom").value;
    var ide = document.getElementById("sviEventi").value;
    var max = document.getElementById("maxComment").value;
    var from = document.getElementById("fromComment").value;

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("realContent").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("realContent").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "komentari.php?action=delete&idc=" + idc + "&ide=" + ide + "&maxComment=" + max + "&fromComment=" + from;
    ;
    xmlhttp.open("POST", string);

    xmlhttp.send();
}

function OnSaveComentar(idc) {
    var kom = document.getElementById("komID" + idc).value;
    var tip = document.getElementById("tipID" + idc).value;
    var ide = document.getElementById("sviEventi").value;
    var max = document.getElementById("maxComment").value;
    var from = document.getElementById("fromComment").value;

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("realContent").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("realContent").innerHTML = xmlhttp.responseText;

        }
    };

    var string = "komentari.php?action=update&idc=" + idc + "&kom=" + kom + "&tip=" + tip + "&ide=" + ide + "&maxComment=" + max + "&fromComment=" + from;
    xmlhttp.open("POST", string, true);

    xmlhttp.send();
}

function FilterCompanies() {
    var event = document.getElementById("eventi").value;
    var mine = document.getElementById("mineCompanies").checked;

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        //document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            kompanije = $.parseJSON(xmlhttp.responseText);
            selKompanije = kompanije;
            loadKomp();

            document.getElementById("searchq").value = "";

        }
    };


    string = "filterCompanies.php?event=" + event + "&mine=" + mine;
    xmlhttp.open("GET", string);

    xmlhttp.send();

}

function ShowCompany(id) {
    var form = document.createElement("form");
    form.setAttribute("action", "./kompanija.php");
    form.setAttribute("method", "POST");

    var input = document.createElement("input");
    input.setAttribute("type", "hidden");
    input.setAttribute("name", "id");
    input.setAttribute("value", id);
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function SaveEventCompanyRel() {

    var string;
    var form = document.forms["companies"];

    string = "idEvent=" + document.getElementById("eventi").value + "&kompanije=";

    for (var i = 0; i < form.kompanije.length; i++) //+4 zato sto ima hidden izmedju
    {
        if (form.kompanije[i].checked) {
            string += form.kompanije[i].value + "B";
        }

    }

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("companyCheckList").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("poruka").innerHTML = xmlhttp.responseText; //gde se ovo nalazi?
        }
    };

    xmlhttp.open("POST", "eventKompanije.php?" + string);

    xmlhttp.send();

    /* ponovo isfiltriraj kompanije nakon update-a */
    FilterCompaniesOverall();
}


function SaveEventCompanyClanRel() {

    var string;
    var form = document.forms["companies"];


    string = "idEvent=" + document.getElementById("eventiClan").value + "&idClan=" + document.getElementById("clanovi").value + "&kompanije=";

    for (var i = 0; i < form.kompanije.length; i++) //svaki drugi je checkbox
    {
        if (form.kompanije[i].checked) {
            string += form.kompanije[i].value + "B";
        }

    }


    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        //document.getElementById("kontaktInfo").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("poruka").innerHTML = xmlhttp.responseText;
            prikaziSveKompanijeEventClan($("#eventiClan").val(), $("#clanovi").val());
        }
    };

    xmlhttp.open("POST", "clanEvent.php?" + string);

    xmlhttp.send();
}

function SelectAllCompanies(cb) {
    var form = document.forms["companies"];


    for (var i = 0; i < form.kompanije.length; i++) {
        if (!form.kompanije[i].disabled)
            form.kompanije[i].checked = cb.checked;

    }
}

function OnAddCompany() {
    var form = document.forms["companies"];

    var ime = document.getElementById("ime").value;
    var telefon = document.getElementById("telefon").value;
    var fax = document.getElementById("fax").value;
    var email = document.getElementById("email").value;
    var adresa = document.getElementById("adresa").value;
    var webadresa = document.getElementById("webadresa").value;
    var delatnost = document.getElementById("delatnost").value;
    var grad = document.getElementById("mesto").value;
    var opis = document.getElementById("opis").value;

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);

    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            window.location = "kompanija.php";

        }
    };


    var string = "ime=" + encodeURIComponent(ime) + "&telefon=" + telefon + "&fax=" + fax;
    string += "&email=" + email + "&adresa=" + encodeURIComponent(adresa) + "&webadresa=" + encodeURIComponent(webadresa) + "&grad=" + grad + "&delatnost=" + delatnost + "&opis=" + encodeURIComponent(opis);

    xmlhttp.open("POST", "kompanijaDodaj.php?" + string);

    xmlhttp.send();
}


function ShowFiles(folder, imeK) {
    imeKompanije = imeK;
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";

        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("content").innerHTML = xmlhttp.responseText;

        }
    };


    string = "dokumenta.php?folder=portal/dokumenti/FR/Kompanije/" + folder + "&ime=" + imeKompanije;
    xmlhttp.open("GET", string);

    xmlhttp.send();
}

function ftp_open(link) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    } else { // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        document.getElementById("content").innerHTML = "Učitavanje..."
    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("content").innerHTML = xmlhttp.responseText;

        }
    };

    xmlhttp.open("POST", link + "&ime=" + imeKompanije);
    xmlhttp.send();
}


function ftp_delete_file(link) {
    if (confirm("Da li želite da obrišete izabrani dokument/folder?")) {
        if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
            document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
            $("#progressbar").progressbar({
                value: 0
            });
            t = setInterval("Tick()", 100);
        } else { // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            document.getElementById("content").innerHTML = "Učitavanje..."
        }
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                v = 0;
                clearTimeout(t);
                document.getElementById("content").innerHTML = xmlhttp.responseText;

            }
        };

        xmlhttp.open("POST", link);
        xmlhttp.send();
    }
}

function ftp_mkdir(current) {
    var name = document.getElementById("addfolder").value;

    if (name == "") {
        alert("Morate uneti ime direktorijuma!");
        return;
    }

    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    } else { // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        document.getElementById("content").innerHTML = "Učitavanje..."
    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("content").innerHTML = xmlhttp.responseText;

        }
    };


    link = "dokumenta.php?folder=" + current + "&make_dir=" + name;
    xmlhttp.open("POST", link);
    xmlhttp.send();
}


function ftp_sort(type, current) {
    if (window.XMLHttpRequest) { // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("content").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    } else { // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        document.getElementById("content").innerHTML = "Učitavanje..."
    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("content").innerHTML = xmlhttp.responseText;

        }
    };


    link = "dokumenta.php?folder=" + current + "&" + type + "=1";
    xmlhttp.open("POST", link);
    xmlhttp.send();
}


function Tick() {
    if (v == 100) {
        v = 0;
    }
    else {
        v = v + 5;
    }
    $("#progressbar").progressbar({
        value: v
    });

    //t=setTimeout("Tick()",200);
}


//////////// IVCA


function prikaziSveKompanije(ide) {

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("companyCheckList").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("companyCheckList").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "eventKompanije.php?ide=" + ide);
    xmlhttp.send();

}

function prikaziSveKompanijeEventClan(ide, idc) {
    document.getElementById("poruka").innerHTML = "";

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("companyCheckList").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("companyCheckList").innerHTML = xmlhttp.responseText;
            FilterCompaniesOverall2();
        }
    };
    xmlhttp.open("GET", "clanEvent.php?ide=" + ide + "&idc=" + idc);
    xmlhttp.send();
}

function prikaziKompanijeZaDogadjaj(ide) {
    document.getElementById("idEvent").value = ide;
    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("kompanijeZaFR").innerHTML = xmlhttp.responseText;
            document.getElementById("kompanijeZaFR").options[0].selected = true;
            prikaziClanoveZaIDKompanijeIIdDogadjaj(ide, document.getElementById("kompanijeZaFR").options[0].value);
        }
    };
    xmlhttp.open("GET", "PretragaEventiKompanije.php?ide=" + ide);
    xmlhttp.send();

}

function prikaziClanoveZaIDKompanijeIIdDogadjaj(ide, idk) {
    document.getElementById("idEvent").value = ide;
    document.getElementById("idKomp").value = idk;

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }
    else {// code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("clanoviZaFR").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "PretragaEventiKompanijeClanovi.php?ide=" + ide + "&idk=" + idk, true);
    xmlhttp.send();

}

$(document).ready(function () {


    if (document.getElementById("eventiClan") != null && document.getElementById("companyCheckList") != null) {
        prikaziSveKompanijeEventClan(document.getElementById("eventiClan").value, document.getElementById("clanovi").value);
    }
    else if (document.getElementById("eventi") != null && document.getElementById("companyCheckList") != null) {
        prikaziSveKompanije(document.getElementById("eventi").value);
    }

    $("#fr-companySearch").autocomplete({
        minLength: 2,
        source: function (request, response) {
            var term = request.term;
            if (term in autocompetecache) {
                response(autocompetecache[term]);
                return;
            }

            lastXhr = $.getJSON("searchCompany.php", request, function (data, status, xhr) {
                autocompetecache[term] = data;
                if (xhr === lastXhr) {
                    response(data);
                }
            });
        },

        select: function (event, ui) {
            ShowCompany(ui.item.id);
        }
    }).focusout(function () {
        $(this).removeClass("ui-autocomplete-loading");
        $(this).val("");
    });

    //$("#fr-companySearch").watermark("Traži kompaniju...");

    //Feedback box funkcije
    $("#fb-title").click(function () {
        var right = parseInt($(".fr-Feedback").css("right"));
        $(".fr-Feedback").animate({right: right == -370 ? 0 : -370});
    });

    $("#fb-text").click(function () {
        $(this).html("");
    });

    $("#fb-send").click(function () {
        var text = $("#fb-text").val();
        var type = $("#fb-select").val();
        $.ajax({
            type: "POST",
            url: "sendfeedback.php",
            data: "app=FRator&type=" + type + "&feedback=" + text,
            crossDomain: "true",
            success: function (resp) {
                // we have the response
                $("#fb-message").html("Hvala na slanju feedback-a!");
            },
            error: function (e) {
                alert('Error: ' + e);
            }
        });
        $("#fb-text").val("");
    });
});

function FilterComments(ide, maxNo) {

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            document.getElementById("newsPage").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "filterComments.php?ide=" + ide + "&max=" + maxNo);
    xmlhttp.send();
}

function MoreComments() {
    var max = document.getElementById("maxComment").value;
    var from = document.getElementById("fromComment").value;
    var ide = document.getElementById("sviEventi").value;
    document.getElementById("fromComment").value = parseInt(from) + parseInt(max);


    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            var pomElem = document.createElement('table');
            pomElem.innerHTML = xmlhttp.responseText;
            document.getElementById("komentariKompanija").appendChild(pomElem);
        }
    };
    xmlhttp.open("GET", "komentari.php?action=more&ide=" + ide + "&maxComment=" + max + "&fromComment=" + from);
    xmlhttp.send();
}

function FilterCommentsForCompany(ide) {
    var max = document.getElementById("maxComment").value;
    var from = document.getElementById("fromComment").value;

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
        document.getElementById("realContent").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";//"<div><center><h2>Učitavanje...</h2></center></div>";
        $("#progressbar").progressbar({
            value: 0
        });
        t = setInterval("Tick()", 100);
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            v = 0;
            clearTimeout(t);
            document.getElementById("realContent").innerHTML = xmlhttp.responseText;
        }
    };
    xmlhttp.open("GET", "komentari.php?action=filter&ide=" + ide + "&maxComment=" + max + "&fromComment=" + from);
    xmlhttp.send();
}

//filtrira niz stringova iz niza stringList na osnvou compStr stringa, ako ga sadrze
function StringArrayFilter(compStr, stringList) {
    var returnArray = [];
    var j = 0;
    for (var i = 0; i < stringList.length; i++) {
        var name = stringList[i].name.toLowerCase();
        var compStr = compStr.toLowerCase();
        if (name.indexOf(compStr, 0) >= 0) {
            returnArray[j++] = stringList[i];
        }
    }

    return returnArray;
}

function DisableDelegatedCompanies() {
    var form = document.forms[0];

    var clanId = $("#clanovi").val();

    for (var i = 0; i < form.elements.length; i += 4) {
        if (form.elements[i + 1].value == clanId || form.elements[i + 1].value == -1) {
            form.elements[i].disabled = false;
            form.elements[i].nextSibling.nextSibling.style.color = "blue";
        }
        else {
            form.elements[i].disabled = true;
            form.elements[i].nextSibling.nextSibling.style.color = "red";
        }
    }
}

function FilterCompaniesOverall(flag) {

    var ime;
    var delatnost;
    var grad;
    var data; //smesti sve podatke za search ovde

    /* flag == 1 je za desktop verziju a flag == 2 za mobile verziju - duka*/
    if (flag == 1) {
        ime = document.getElementById('searchInput').value;
        delatnost = document.getElementById('delatnost').value;
        grad = document.getElementById('mesto').value;
    } else if (flag == 2) {
        ime = document.getElementById('searchInput-mobile').value;
        delatnost = document.getElementById('delatnost-mobile').value;
        grad = document.getElementById('mesto-mobile').value;
    }

    /* option value je -1 za select za delatnost */
    /* mrzi me da ulepsavam ovih milion if-ova */
    /* ovo samo validira korisnicki unos vredsnoti */
    /* ako ne valja, php back-end ce da dobije empty stringove */
    /* i da radi po default-u - duka */
    if (delatnost != -1) {
        if (ime == "") {
            data = "&delatnost=" + delatnost;
            if (grad != -1){
                data = "&delatnost=" + delatnost + "&grad=" + grad;
            }
        } else {
            data = "ime=" + ime + "&delatnost=" + delatnost;
            if (grad != -1){
                data =  "ime=" + ime + "&delatnost=" + delatnost + "&grad=" + grad;
            }
        }
    } else if (ime !== "") {
        data = "ime=" + ime;
        if (grad != -1){
            data =  "ime=" + ime + "&grad=" + grad;
        }
    } else if (grad != -1) {
        data = "grad=" + grad;
    } else {
        /* ajd da ne bude data undefined - duka*/
        data = null;
    }

    /* print promenljivu data za debug - duka */
    //alert(data);

    /* dodaj animaciju za ucitavanje dok server ne vrati podatke - duka */
    document.getElementById("companyCheckList").innerHTML = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";
    $("#progressbar").progressbar({
        value: 0
    });

    t = setInterval("Tick()", 100);

    $.ajax({
        type: "POST",
        url: "filtereventKompanije.php",
        data: data,
        crossDomain: "true",
        success: function (resp) {
            /* ubaci odgovor direktno u companyCheckList */
            document.getElementById("companyCheckList").innerHTML = resp;
            ShowDelegation(document.getElementById("delegationCheck"));
            DisableDelegatedCompanies();
        },
        error: function (e) {
            alert('Greska: ' + e);
        }
    });
}


function FilterCompaniesOverall2() {
    var clanId = $("#clanovi").val();
    var delatnost = $("#delatnost").val();
    var grad = $("#mesto").val();
    var search = document.getElementById('searchInput').value.toLowerCase();
    var delegatedClan = $("#delegatedClan").attr("checked");
    var notDelegated = $("#notDelegated").attr("checked");

    if (delegatedClan) {
        $("#notDelegated").attr("disabled", true);
    }
    else {
        $("#notDelegated").attr("disabled", false);
    }

    if (notDelegated) {
        $("#delegatedClan").attr("disabled", true);
    }
    else {
        $("#delegatedClan").attr("disabled", false);
    }


    $('.compListDiv').each(function () {
        var divData = $(this).html().toLowerCase();
        if (divData.indexOf(search) >= 0) {
            $(this).show();
        } else if (search.length < 1) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });

    ShowDelegation(document.getElementById("delegationCheck"));
    DisableDelegatedCompanies();
}


function ClanEventAutocomplete() {
    (function ($) {
        $.widget("ui.combobox", {
            _create: function () {
                var self = this,
                    select = this.element.hide(),
                    selected = select.children(":selected"),
                    value = selected.val() ? selected.text() : "";
                var input = this.input = $("<input>")
                    .insertAfter(select)
                    .val(value)
                    .autocomplete({
                        disabled: false,
                        delay: 0,
                        minLength: 0,
                        source: function (request, response) {
                            var matcher = new RegExp($.ui.autocomplete.escapeRegex(request.term), "i");
                            response(select.children("option").map(function () {
                                var text = $(this).text();
                                if (this.value && ( !request.term || matcher.test(text) ))
                                    return {
                                        label: text.replace(
                                            new RegExp(
                                                "(?![^&;]+;)(?!<[^<>]*)(" +
                                                $.ui.autocomplete.escapeRegex(request.term) +
                                                ")(?![^<>]*>)(?![^&;]+;)", "gi"
                                            ), "<strong>$1</strong>"),
                                        value: text,
                                        option: this
                                    };
                            }));
                        },
                        select: function (event, ui) {
                            ui.item.option.selected = true;
                            /////////////////////////////////////////
                            // ZOVE FUNKCIJU KOJA SELEKTUJE SVE DODELJENE KOMPANIJE CLANU
                            prikaziSveKompanijeEventClan($("#eventiClan").val(), $("#clanovi").val());
                            /////////////////////////////////////////
                            self._trigger("selected", event, {
                                item: ui.item.option
                            });
                        },
                        change: function (event, ui) {
                            if (!ui.item) {
                                var matcher = new RegExp("^" + $.ui.autocomplete.escapeRegex($(this).val()) + "$", "i"),
                                    valid = false;
                                select.children("option").each(function () {
                                    if ($(this).text().match(matcher)) {
                                        this.selected = valid = true;
                                        return false;
                                    }
                                });
                                if (!valid) {
                                    // remove invalid value, as it didn't match anything
                                    $(this).val("");
                                    select.val("");
                                    input.data("autocomplete").term = "";
                                    return false;
                                }
                            }
                        }
                    })
                    .addClass("ui-widget ui-widget-content ui-corner-left");

                input.data("autocomplete")._renderItem = function (ul, item) {
                    return $("<li></li>")
                        .data("item.autocomplete", item)
                        .append("<a>" + item.label + "</a>")
                        .appendTo(ul);
                };

                this.button = $("<button type='button'>&nbsp;</button>")
                    .attr("tabIndex", -1)
                    .attr("title", "Prikaži sve opcije")
                    .insertAfter(input)
                    .button({
                        icons: {
                            primary: "ui-icon-triangle-1-s"
                        },
                        text: false
                    })
                    .removeClass("ui-corner-all")
                    .addClass("ui-corner-right ui-button-icon")
                    .click(function () {
                        // close if already visible
                        if (input.autocomplete("widget").is(":visible")) {
                            input.autocomplete("close");
                            return;
                        }

                        // work around a bug (likely same cause as #5265)
                        $(this).blur();

                        // pass empty string as value to search for, displaying all results
                        input.autocomplete("search", "");
                        input.focus();
                    });
            },

            destroy: function () {
                this.input.remove();
                this.button.remove();
                this.element.show();
                $.Widget.prototype.destroy.call(this);
            }
        });
    })(jQuery);
}


function EventKompAutocomplete() {
    (function ($) {
        $.widget("ui.combobox", {
            _create: function () {
                var self = this,
                    select = this.element.hide(),
                    selected = select.children(":selected"),
                    value = selected.val() ? selected.text() : "";
                var input = this.input = $("<input>")
                    .insertAfter(select)
                    .val(value)
                    .autocomplete({
                        disabled: false,
                        delay: 0,
                        minLength: 0,
                        source: function (request, response) {
                            var matcher = new RegExp($.ui.autocomplete.escapeRegex(request.term), "i");
                            response(select.children("option").map(function () {
                                var text = $(this).text();
                                if (this.value && ( !request.term || matcher.test(text) ))
                                    return {
                                        label: text.replace(
                                            new RegExp(
                                                "(?![^&;]+;)(?!<[^<>]*)(" +
                                                $.ui.autocomplete.escapeRegex(request.term) +
                                                ")(?![^<>]*>)(?![^&;]+;)", "gi"
                                            ), "<strong>$1</strong>"),
                                        value: text,
                                        option: this
                                    };
                            }));
                        },
                        select: function (event, ui) {
                            ui.item.option.selected = true;
                            /////////////////////////////////////////
                            // ZOVE FUNKCIJU KOJA SELEKTUJE SVE DODELJENE KOMPANIJE CLANU
                            prikaziSveKompanije($("#eventi").val());
                            AllCompanies = null;
                            /////////////////////////////////////////
                            self._trigger("selected", event, {
                                item: ui.item.option
                            });
                        },
                        change: function (event, ui) {
                            if (!ui.item) {
                                var matcher = new RegExp("^" + $.ui.autocomplete.escapeRegex($(this).val()) + "$", "i"),
                                    valid = false;
                                select.children("option").each(function () {
                                    if ($(this).text().match(matcher)) {
                                        this.selected = valid = true;
                                        return false;
                                    }
                                });
                                if (!valid) {
                                    // remove invalid value, as it didn't match anything
                                    $(this).val("");
                                    select.val("");
                                    input.data("autocomplete").term = "";
                                    return false;
                                }
                            }
                        }
                    })
                    .addClass("ui-widget ui-widget-content ui-corner-left");

                input.data("autocomplete")._renderItem = function (ul, item) {
                    return $("<li></li>")
                        .data("item.autocomplete", item)
                        .append("<a>" + item.label + "</a>")
                        .appendTo(ul);
                };

                this.button = $("<button type='button'>&nbsp;</button>")
                    .attr("tabIndex", -1)
                    .attr("title", "Prikaži sve opcije")
                    .insertAfter(input)
                    .button({
                        icons: {
                            primary: "ui-icon-triangle-1-s"
                        },
                        text: false
                    })
                    .removeClass("ui-corner-all")
                    .addClass("ui-corner-right ui-button-icon")
                    .click(function () {
                        // close if already visible
                        if (input.autocomplete("widget").is(":visible")) {
                            input.autocomplete("close");
                            return;
                        }

                        // work around a bug (likely same cause as #5265)
                        $(this).blur();

                        // pass empty string as value to search for, displaying all results
                        input.autocomplete("search", "");
                        input.focus();
                    });
            },

            destroy: function () {
                this.input.remove();
                this.button.remove();
                this.element.show();
                $.Widget.prototype.destroy.call(this);
            }
        });
    })(jQuery);
}

function ShowDelegation(check) {
    if (check.checked)
        $(".delegation").show();
    else
        $(".delegation").hide();
}

function SendMessageForComment(to, comment, message) {

    message = "Poruka na vas komentar: <br>" + comment + "<br>" + message;

    if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    }

    xmlhttp.onreadystatechange = function () {
        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
        }
    };
    xmlhttp.open("GET", "poruke.php?action=posalji&primac=" + to + "&poruka=" + encodeURIComponent(message));
    xmlhttp.send();
    alert("Poruka je poslata!");
}

function addToAdminList() {

    //fensi animacija
    document.getElementById('adminLista').innerHTML
        = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";
    $("#progressbar").progressbar({
        value: 0
    });
    t = setInterval("Tick()", 100);

    var id = document.getElementById('clanovi').value;
    var response;

    $.ajax({
        type: "POST",
        url: "adminPanel.php",
        data: "addToAdmin=true&idClana=" + id,
        crossDomain: "true",
        success: function (resp) {
            // we have the response
            //console.log(resp);
            //console.log(resp);
            document.getElementById('adminLista').innerHTML = resp;
        },
        error: function (e) {
            alert('Error: ' + e);
        }
    });
}

function deleteFromAdminList(id) {

    //fensi animacija
    document.getElementById('adminLista').innerHTML
        = "<center><h3>Učitavanje...</hr><br><table><tr><td><div style='width:200px;height:10px;' id='progressbar'></div></td></tr></table></center>";
    $("#progressbar").progressbar({
        value: 0
    });
    t = setInterval("Tick()", 100);
    var response;

    $.ajax({
        type: "POST",
        url: "adminPanel.php",
        data: "deleteFromAdmin=true&idClana=" + id,
        crossDomain: "true",
        success: function (resp) {
            // we have the response
            //console.log(resp);
            document.getElementById('adminLista').innerHTML = resp;
        },
        error: function (e) {
            alert('Error: ' + e);
        }
    });
}

function addslashes(str) {
    str = str.replace(/\\/g, '\\\\');
    str = str.replace(/\'/g, '\\\'');
    str = str.replace(/\"/g, '\\"');
    str = str.replace(/\0/g, '\\0');
    return str;
}
function stripslashes(str) {
    str = str.replace(/\\'/g, '\'');
    str = str.replace(/\\"/g, '"');
    str = str.replace(/\\0/g, '\0');
    str = str.replace(/\\\\/g, '\\');
    return str;
};