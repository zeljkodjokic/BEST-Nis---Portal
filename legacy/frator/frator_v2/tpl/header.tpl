
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
		
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv='cache-control' content='no-cache'>
	<meta http-equiv='expires' content='0'>
	<meta http-equiv='pragma' content='no-cache'>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon"/>

	<title>FRator - LBG Niš</title>

	<!--<link type="text/css" href="jquery/css/custom-theme/jquery-ui-1.8.11.custom.css" rel="Stylesheet" />-->
	<!-- najnoviji jquery i css za fratormenu -->
	<script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
	<link type="text/css" href="fratormenu/styles.css" rel="stylesheet" />
	<script type="text/javascript" src="fratormenu/script.js"></script>
	<!-- ako zatreba, prebaci na ovaj -->
	<!--<script type="text/javascript" src="jquery/js/jquery-2.1.3.min.js"></script>-->
	<!--<script type="text/javascript" src="jquery/js/jquery-ui-1.8.11.custom.min.js"></script>-->
	<link type="text/css" href="jquery/css/jquery-ui-1.11.4/ui-lightness/jquery-ui.css" rel="Stylesheet" />
	<script type="text/javascript" src="jquery/js/jquery-ui-1.11.4.min.js">
	<script type="text/javascript" src="jquery/plugins/watermark/jquery.watermark.min.js"></script>
	<script type="text/javascript" src="frscript.js"></script>

	<!-- Da bi se override-ovao CSS jQuery UI-a mora se ovaj css staviti posle jQuery UI CSS-a -->
	<link rel="stylesheet" href="styles.css" type="text/css" />

</head>

<body>
	<div id="wrap">
		<div class="header">
			<div id='fratormenu'>
				<ul>
					<li><a href='../index.php'><span>Portal</span></a></li>
					<li><a href='index.php'><span>Vesti<span></a></li>
                    <li><a href='adminPanel.php'>Admin panel</a></li>
					<li class='active has-sub'><a href='#'><span>Kompanije</span></a>
						<ul>
							<li class='has-sub'><a href='#'><span>FR</span></a>
								<ul>
									<li><a href='kompanijaDodaj.php'><span>Dodaj kompaniju</span></a></li>
									<li><a href='kompanija.php'><span>Lista kompanija</span></a></li>
									<li class='last'><a href='eventKompanije.php'><span>FRovanje</span></a></li>
								</ul>
							</li>
							<li class='has-sub'><a href='clanEvent.php'><span>Delegiranja</span></a></li>
						</ul>
					</li>
				</ul>
			</div>
			<!--
			<div class="nav">
				<ul id="topMenu">
					<li name="menuVesti" {if $stranica == "vesti"}id="navSEL"{/if}><a href="index.php" {if $stranica == "vesti"}id="navSELtext"{/if}>Vesti</a></li>
					<li name="menuKompanija" {if $stranica == "kompanija"}id="navSEL"{/if}><a href="kompanija.php" {if $stranica == "kompanija"}id="navSELtext"{/if}>Kompanije</a></li>
					<li name="menuDodaj" {if $stranica == "dodaj"}id="navSEL"{/if}><a href="kompanijaDodaj.php" {if $stranica == "dodaj"}id="navSELtext"{/if}>Dodaj</a></li>
					<li name="menuFrovanje" {if $stranica == "frovanje"}id="navSEL"{/if}><a href="eventKompanije.php" {if $stranica == "frovanje"}id="navSELtext"{/if}>FRovanje</a></li>
					<li name="menuUloge" {if $stranica == "uloge"}id="navSEL"{/if}><a href="clanEvent.php" {if $stranica == "uloge"}id="navSELtext"{/if}>Delegiranja</a></li>
					<li><a href="../index.php">Portal</a></li> 
				</ul>
			</div>-->
		</div>
		<div class="pagewrapper">
			<div class="innerpagewrapper">
				<div class="page">