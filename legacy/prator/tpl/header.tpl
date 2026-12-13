<html xmlns="http://www.w3.org/1999/xhtml">


<head>


    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <meta http-equiv='cache-control' content='no-cache'>

    <meta http-equiv='expires' content='0'>

    <meta http-equiv='pragma' content='no-cache'>

    <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>


    <title>PRator - LBG Niš</title>

    <link rel="stylesheet" href="styles.css" type="text/css"/>

    <link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet"/>

    <script type="text/javascript" src="jquery/js/jquery-2.1.3.min.js"></script>

    <script type="text/javascript" src="jquery/js/jquery-ui-1.8.24.min.js"></script>

    <script type="text/javascript" src="jquery/plugins/watermark/jquery.watermark.min.js"></script>


    <script type="text/javascript" src="prscript.js"></script>


</head>


<body>

<div id="wrap">

    <div class="header">

        <div class="title">

            <h1><a href="#">PRator</a></h1>

            <h2>by IT team, LBG Niš</h2>

        </div>

        <div class="topClear"></div>

        <div class="nav">

            <ul id="topMenu">

                <li name="menuVesti" {if $stranica == "vesti"}id="navSEL"{/if}><a href="index.php"
                                                                                  {if $stranica == "vesti"}id="navSELtext"{/if}>Vesti</a>
                </li>

                <li name="menuKompanija" {if $stranica == "kompanija"}id="navSEL"{/if}><a href="kompanija.php"
                                                                                          {if $stranica == "kompanija"}id="navSELtext"{/if}>Mediji</a>
                </li>

                <li name="menuDodaj" {if $stranica == "dodaj"}id="navSEL"{/if}><a href="kompanijaDodaj.php"
                                                                                  {if $stranica == "dodaj"}id="navSELtext"{/if}>Dodaj</a>
                </li>

                <li name="menuFrovanje" {if $stranica == "frovanje"}id="navSEL"{/if}><a href="eventKompanije.php"
                                                                                        {if $stranica == "frovanje"}id="navSELtext"{/if}>PRovanje</a>
                </li>

                <li name="menuUloge" {if $stranica == "uloge"}id="navSEL"{/if}><a href="clanEvent.php"
                                                                                  {if $stranica == "uloge"}id="navSELtext"{/if}>Delegiranja</a>
                </li>

                <li><a href="../index.php">Portal</a></li>

            </ul>

        </div>

        <div class="clear"></div>

    </div>

    <div class="pagewrapper">

        <div class="innerpagewrapper">

            <div class="page">
