<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>general.lua - Lua-Scripts - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:general.lua","wgTitle":"general.lua","wgCurRevisionId":40222,"wgRevisionId":40222,"wgArticleId":20287,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Lua-Scripts","Webinterface","Webif-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:general.lua","wgRelevantArticleId":20287,"wgRequestId":"Y5QOFDMgqrRAPhnn8TzbZgAAABw","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"wmodel":["FRITZ!Box WLAN 3270","FRITZ!Box WLAN 3270 v3","FRITZ!Box WLAN 3270 IT","FRITZ!Box 3272","FRITZ!Box WLAN 3370","FRITZ!Box 3390","FRITZ!Box 3490 (main)","FRITZ!Box 4020","FRITZ!Box 4040","FRITZ!Box 4060","FRITZ!Box 5490 (main)","FRITZ!Box 5491 (main)","FRITZ!Box 5530 Fiber (main)","FRITZ!Box 5590 Fiber (arm)","FRITZ!Box 6320 Cable v1","FRITZ!Box 6320 Cable v2","FRITZ!Box 6340 Cable","FRITZ!Box 6360 Cable","FRITZ!Box 6430 Cable (arm)","FRITZ!Box 6430 Cable (atom)","FRITZ!Box 6490 Cable (arm)","FRITZ!Box 6490 Cable (atom)","FRITZ!Box 6590 Cable (arm)","FRITZ!Box 6590 Cable (atom)","FRITZ!Box 6591 Cable (arm)","FRITZ!Box 6591 Cable (atom)","FRITZ!Box 6660 Cable (arm)","FRITZ!Box 6660 Cable (atom)","FRITZ!Box 6690 Cable (arm)","FRITZ!Box 6690 Cable (atom)","FRITZ!Box 6810 LTE","FRITZ!Box 6820 LTE v1","FRITZ!Box 6820 LTE v2","FRITZ!Box 6820 LTE v3","FRITZ!Box 6840 LTE","FRITZ!Box 6842 LTE","FRITZ!Box 6850 LTE","FRITZ!Box 6850 5G","FRITZ!Box 6890 LTE","FRITZ!Box 6890 LTE v1","FRITZ!Box 6890 LTE v2","FRITZ!Box Fon WLAN 7112","FRITZ!Box Fon WLAN 7170","FRITZ!Box Fon WLAN 7170 v1","FRITZ!Box Fon WLAN 7170 v2","FRITZ!Box Fon WLAN 7240","FRITZ!Box Fon WLAN 7270 v1","FRITZ!Box Fon WLAN 7270 v2","FRITZ!Box Fon WLAN 7270 v3","FRITZ!Box 7272","FRITZ!Box 7312","FRITZ!Box Fon WLAN 7320","FRITZ!Box 7330","FRITZ!Box 7330 SL","FRITZ!Box Fon WLAN 7340","FRITZ!Box Fon WLAN 7360 SL","FRITZ!Box Fon WLAN 7360 v1","FRITZ!Box Fon WLAN 7360 v2","FRITZ!Box 7362 SL","FRITZ!Box 7369","FRITZ!Box Fon WLAN 7390","FRITZ!Box 7412","FRITZ!Box 7430","FRITZ!Box 7490 (main)","FRITZ!Box 7510","FRITZ!Box 7520","FRITZ!Box 7520 v2 (arm)","FRITZ!Box 7530","FRITZ!Box 7530 AX","FRITZ!Box 7560","FRITZ!Box Fon WLAN 7570 vDSL","FRITZ!Box 7580","FRITZ!Box 7581","FRITZ!Box 7582","FRITZ!Box 7583","FRITZ!Box 7583 VDSL","FRITZ!Box 7590","FRITZ!Box 7590 AX","FRITZ!WLAN Repeater 300E","FRITZ!WLAN Repeater 310 A","FRITZ!WLAN Repeater 310 B","FRITZ!WLAN Repeater 450E","FRITZ!Repeater 600","FRITZ!Repeater 600 v2","FRITZ!WLAN Repeater 1160","FRITZ!Repeater 1200","FRITZ!Repeater 1200 AX","FRITZ!WLAN Repeater 1750E","FRITZ!Repeater 2400","FRITZ!Repeater 3000","FRITZ!Repeater 3000 AX","FRITZ!Repeater 6000","FRITZ!WLAN Repeater DVB-C","FRITZ!Powerline 540E","FRITZ!Powerline 546E","FRITZ!Powerline 1240E","FRITZ!Powerline 1260E","FRITZ!Powerline 1260"],"path":["/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.info/\u003Coem\u003E/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua, /usr/www.info/\u003Coem\u003E/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/www/\u003Coem\u003E/lua","/usr/www/\u003Coem\u003E/lua","/usr/www/\u003Coem\u003E/lua","/usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.info/\u003Coem\u003E/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.info/\u003Coem\u003E/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua, /usr/www.myfritz/\u003Coem\u003E/lua, /usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/www.nas/\u003Coem\u003E/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua","/usr/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua, /usr/www/\u003Coem\u003E/lua","/usr/lua","/usr/lua","/usr/lua"],"size":["10.4k - 20.4k","10.4k - 20.4k","15.1k - 20.4k","20.4k - 31.2k","12.2k - 26.6k","20.3k - 26.6k","22.2k - 39.3k","23.1k - 33.7k","28.4k - 39.2k","34.4k - 39.2k","26.7k - 39.3k","33.8k - 39.3k","36.7k - 39.3k","39.3k","21.8k","22.3k","15.1k","10.7k - 26.7k","29.9k - 39.3k","29.9k - 39.3k","20.2k - 39.3k","20.2k - 39.3k","28.9k - 39.3k","28.9k - 39.3k","33.8k - 39.3k","33.8k - 39.3k","34.2k - 39.3k","34.2k - 39.3k","34.2k - 39.3k","34.2k - 39.3k","20.3k - 23.2k","25.9k - 39.3k","25.9k - 39.3k","36.9k - 39.3k","12.2k - 31.2k","20.4k - 23.2k","34.2k - 39.3k","34.4k - 39.3k","28.9k - 39.3k","28.9k - 39.3k","28.9k - 39.3k","10.4k","10.4k","10.4k","10.4k","10.2k - 21.8k","10.2k - 10.4k","10.2k - 22.1k","10.2k - 22.1k","20.8k - 31.2k","15.1k - 26.6k","10.4k - 23.0k","12.2k - 26.6k","12.2k - 26.6k","10.4k - 23.0k","12.2k - 23.0k","12.2k - 23.0k","15.1k - 31.2k","20.4k - 34.2k","23.2k","10.2k - 31.2k","22.2k - 31.2k","23.0k - 39.3k","19.9k - 39.3k","39.3k","33.8k - 39.3k","39.3k","31.2k - 39.3k","34.2k - 39.3k","28.4k - 39.3k","10.7k","28.4k - 39.3k","28.5k - 34.2k","28.8k - 34.2k","33.8k - 39.3k","36.7k - 39.3k","28.9k - 39.3k","34.2k - 39.3k","12.4k - 22.3k","19.3k - 34.2k","22.3k - 34.2k","20.0k - 34.2k","34.2k - 39.2k","36.6k - 39.2k","27.2k - 34.2k","34.2k - 39.2k","34.4k - 39.2k","20.0k - 39.2k","34.2k - 39.2k","33.8k - 39.2k","34.2k - 34.4k","34.4k - 39.2k","20.0k - 33.7k","20.2k - 34.2k","20.2k - 34.2k","22.3k - 34.2k","31.1k - 39.2k","33.8k - 39.2k"],"firmw":["4.86 - 5.54","4.86 - 5.54","5.23 - 5.52","5.50 - 6.88","5.01 - 6.55","5.50 - 6.55","6.20 - '''7.30'''","6.27 - '''7.02'''","6.50 - '''7.39'''","7.26 - '''7.39'''","6.51 - '''7.29'''","7.01 - '''7.29'''","7.21 - '''7.30'''","7.27 - '''7.30'''","6.03 - 6.04","6.21","5.24","4.86 - 6.51","6.84 - '''7.29'''","6.84 - '''7.29'''","6.20 - '''7.39'''","6.20 - '''7.39'''","6.83 - '''7.39'''","6.83 - '''7.39'''","7.04 - '''7.39'''","7.04 - '''7.39'''","7.14 - '''7.39'''","7.14 - '''7.39'''","7.28 - '''7.39'''","7.28 - '''7.39'''","5.27 - 6.34","6.40 - '''7.29'''","6.40 - '''7.29'''","7.19 - '''7.29'''","5.07 - 6.87","6.01 - 6.34","7.21 - '''7.39'''","7.24 - '''7.39'''","6.84 - '''7.39'''","6.84 - '''7.39'''","6.84 - '''7.39'''","4.86 - 4.88","4.86 - 4.88","4.86 - 4.88","4.86 - 4.88","4.85 - 6.06","4.85 - 4.89","4.85 - 6.06","4.85 - 6.06","5.55 - 6.88","5.23 - 6.55","4.85 - 6.34","5.06 - 6.55","5.08 - 6.55","4.85 - 6.06","5.04 - 6.34","5.06 - 6.35","5.22 - 6.87","5.53 - '''7.13'''","6.30 - 6.32","4.85 - 6.87","6.21 - 6.87","6.26 - '''7.29'''","5.57 - '''7.39'''","'''7.30'''","6.98 - '''7.29'''","7.30 - '''7.31'''","6.93 - '''7.39'''","7.20 - '''7.39'''","6.51 - '''7.29'''","4.90 - 4.92","6.51 - '''7.29'''","6.54 - '''7.16'''","6.83 - '''7.16'''","7.01 - '''7.31'''","7.19 - '''7.31'''","6.83 - '''7.50'''","7.19 - '''7.39'''","5.01 - 6.33","5.24 - '''7.15'''","6.30 - '''7.15'''","6.00 - '''7.14'''","7.11 - '''7.29'''","7.19 - '''7.30'''","6.51 - '''7.14'''","7.11 - '''7.29'''","7.27 - '''7.39'''","6.12 - '''7.30'''","7.12 - '''7.39'''","6.98 - '''7.39'''","7.39 - '''7.41'''","7.19 - '''7.39'''","6.12 - '''7.02'''","5.58 - '''7.14'''","5.50 - '''7.10'''","6.33 - '''7.14'''","6.90 - '''7.29'''","7.08 - '''7.29'''"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@1udtv7w",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="/w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="description" content="general.lua - TODO - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="https://boxmatrix.info"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:general.lua" href="/w/index.php?title=Special:ExportRDF/Property:general.lua&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="/w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="https://boxmatrix.info/w/api.php?action=rsd"/>
<link rel="license" href="/wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="/w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_general_lua rootpage-Property_general_lua skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="/wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="/wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="/wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 04:41, 10 December 2022" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:general.lua</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; general.lua</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="https://boxmatrix.info/wiki/BoxMatrix">BoxMatrix</a>   -   <a href="/wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=de&amp;ie=UTF-8&amp;sl=en&amp;tl=de&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">de</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=es&amp;ie=UTF-8&amp;sl=en&amp;tl=es&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">es</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=fr&amp;ie=UTF-8&amp;sl=en&amp;tl=fr&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">fr</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=it&amp;ie=UTF-8&amp;sl=en&amp;tl=it&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">it</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=nl&amp;ie=UTF-8&amp;sl=en&amp;tl=nl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">nl</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=pl&amp;ie=UTF-8&amp;sl=en&amp;tl=pl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ageneral.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">pl</a></span></span>
</td></tr></tbody></table><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><a href="/wiki/News" title="News">News</a>
</td>
<td align="left"><a href="/wiki/Selectors" title="Selectors">Selectors</a>
</td>
<td align="left"><a href="/wiki/Box-Models" title="Box-Models">Models</a>
</td>
<td align="left"><a href="/wiki/Accessories" title="Accessories">Accessories</a>
</td>
<td align="left"><a href="/wiki/Components" title="Components">Components</a>
</td>
<td align="left"><a href="/wiki/Environment" title="Environment">Environment</a>
</td>
<td align="left"><a href="/wiki/Configuration" title="Configuration">Config</a>
</td>
<td align="left"><a href="/wiki/Shell-Commands" title="Shell-Commands">Commands</a>
</td>
<td align="left"><a href="/wiki/System" title="System">System</a>
</td>
<td align="left"><b><a href="/wiki/Webinterface" title="Webinterface">Webif</a></b>
</td>
<td align="left"><a href="/wiki/Software" title="Software">Software</a>
</td>
<td align="left"><a href="/wiki/Development" title="Development">Develop</a>
</td>
<td align="left"><a href="/wiki/Lexicon" title="Lexicon">Lexicon</a>
</td>
<td align="left"><a href="/wiki/Community" title="Community">Community</a>
</td>
<td align="left"><a href="/wiki/Project-Info" title="Project-Info">Project</a>
</td>
<td align="right"><a href="/wiki/Gallery" title="Gallery">Gallery</a>
</td></tr></tbody></table><hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F1FFF7;"><tbody><tr><td><a href="/wiki/UI-Structure" title="UI-Structure">UI-Structure</a>
</td>
<td align="left"><a href="/wiki/UI-Modules" title="UI-Modules">UI-Modules</a>
</td>
<td align="left"><a href="/wiki/HTML-Files" title="HTML-Files">HTML-Files</a>
</td>
<td align="left"><a href="/wiki/XML-Files" title="XML-Files">XML-Files</a>
</td>
<td align="left"><b><a href="/wiki/Lua-Scripts" title="Lua-Scripts">Lua-Scripts</a></b>
</td>
<td align="left"><a href="/wiki/Javascript" title="Javascript">Javascript</a>
</td>
<td align="left"><a href="/wiki/Browser-Check" title="Browser-Check">Browser</a>
</td>
<td align="left"><a href="/wiki/SSI-Files" title="SSI-Files">SSI-Files</a>
</td>
<td align="left"><a href="/wiki/SSI-Directives" title="SSI-Directives">SSI-Directives</a>
</td>
<td align="left"><a href="/wiki/HTML-Text" title="HTML-Text">HTML-Text</a>
</td>
<td align="left"><a href="/wiki/Event-Text" title="Event-Text">Event-Text</a>
</td>
<td align="left"><a href="/wiki/Help-Pages" title="Help-Pages">Help-Pages</a>
</td>
<td align="left"><a href="/wiki/CSS-Files" title="CSS-Files">CSS-Files</a>
</td>
<td align="center"><a href="/wiki/Graphics" title="Graphics">Graphics</a>
</td>
<td align="right"><a href="/wiki/Webif-Research" title="Webif-Research">Research</a>
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="Lua-Script">Lua-Script</span></h2>
<p id="wikiseod207"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Lua-Script:</b></td>
<td style="border-color:#F0F5FF;"><b>general.lua</b>    -   type Script</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22+wiki" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22&amp;domains=svn.freetz.org%3Bfreetz.org&amp;sitesearch=freetz.org" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22&amp;domains=www.ip-phone-forum.de%3Bwiki.ip-phone-forum.de&amp;sitesearch=www.ip-phone-forum.de" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22&amp;domains=www.wehavemorefun.de&amp;sitesearch=www.wehavemorefun.de" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22&amp;domains=avm.de&amp;sitesearch=avm.de" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22general.lua%22" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; <a href="/wiki/Lua-Scripts" title="Lua-Scripts">Lua-Scripts</a>   -   <a href="/w/index.php?title=Property:Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua<br>Lab+Rel: /usr/lua, /usr/www.info/&lt;oem&gt;/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 10.2k - 39.3k   -   Firmware: 4.85 - <b>7.50</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">TODO
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><p><b>  </b>
</p><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this script. Last update: 2022-12-09 08:17 GMT.<br>
A <code>*</code> in the <code>Mod</code> column marks info from <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a>, which will always stay incomplete.<br>
If an <code>Object</code> includes itself then this is a file with the same name but another <code>Path</code> and the dependencies are merged.
</p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Relation
</th>
<th>Typ
</th>
<th>Object
</th>
<th>Mod
</th>
<th>Firmware
</th>
<th>Info
</th>
<th>Origin
</th></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:aura_(uimod)" title="Property:aura (uimod)">aura</a></b> (uimod)
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td><a href="/wiki/AURA" class="mw-redirect" title="AURA">AURA</a> - AVM USB remote architecture
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:box" title="Property:box">box</a></b>
</td>
<td style="text-align:center;">98
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td>Global box settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:budget" title="Property:budget">budget</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:connection0" title="Property:connection0">connection0</a></b>
</td>
<td style="text-align:center;">97
</td>
<td style="text-align:center;">4.85 - <b>7.31</b>
</td>
<td><a href="/w/index.php?title=Internet&amp;action=edit&amp;redlink=1" class="new" title="Internet (page does not exist)">Internet</a> connection
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:connection0:pppoe" title="Property:connection0:pppoe">connection0:pppoe</a></b>
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td><a href="/w/index.php?title=PPPoE&amp;action=edit&amp;redlink=1" class="new" title="PPPoE (page does not exist)">PPPoE</a> connection - <a href="/w/index.php?title=PPP&amp;action=edit&amp;redlink=1" class="new" title="PPP (page does not exist)">PPP</a> over <a href="/wiki/Ethernet" class="mw-redirect" title="Ethernet">Ethernet</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:ctlusb" title="Property:ctlusb">ctlusb</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=USB-Host&amp;action=edit&amp;redlink=1" class="new" title="USB-Host (page does not exist)">USB-Host</a> related config
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:ddns" title="Property:ddns">ddns</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Dynamic-DNS&amp;action=edit&amp;redlink=1" class="new" title="Dynamic-DNS (page does not exist)">Dynamic-DNS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:downgradecheck" title="Property:downgradecheck">downgradecheck</a></b>
</td>
<td style="text-align:center;">63
</td>
<td style="text-align:center;">6.98 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Firmware&amp;action=edit&amp;redlink=1" class="new" title="Firmware (page does not exist)">Firmware</a> <a href="/w/index.php?title=Downgrade&amp;action=edit&amp;redlink=1" class="new" title="Downgrade (page does not exist)">Downgrade</a> accept / reject
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:emailnotify" title="Property:emailnotify">emailnotify</a></b>
</td>
<td style="text-align:center;">97
</td>
<td style="text-align:center;">4.85 - <b>7.31</b>
</td>
<td><a href="/w/index.php?title=Push-Mail&amp;action=edit&amp;redlink=1" class="new" title="Push-Mail (page does not exist)">Push-Mail</a> settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:forwardrules" title="Property:forwardrules">forwardrules</a></b>
</td>
<td style="text-align:center;">74
</td>
<td style="text-align:center;">6.36 - <b>7.31</b>
</td>
<td><a href="/w/index.php?title=Port-Forwarding&amp;action=edit&amp;redlink=1" class="new" title="Port-Forwarding (page does not exist)">Port-Forwarding</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:gsm_(uimod)" title="Property:gsm (uimod)">gsm</a></b> (uimod)
</td>
<td style="text-align:center;">63
</td>
<td style="text-align:center;">4.85 - 6.110
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:inetstat" title="Property:inetstat">inetstat</a></b>
</td>
<td style="text-align:center;">91
</td>
<td style="text-align:center;">5.24 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Online-Counter&amp;action=edit&amp;redlink=1" class="new" title="Online-Counter (page does not exist)">Online-Counter</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:interfaces" title="Property:interfaces">interfaces</a></b>
</td>
<td style="text-align:center;">92
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td><a href="/wiki/DHCP" class="mw-redirect" title="DHCP">DHCP</a> config of <a href="/wiki/Network-Interfaces" title="Network-Interfaces">Network-Interfaces</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:ipv6" title="Property:ipv6">ipv6</a></b>
</td>
<td style="text-align:center;">92
</td>
<td style="text-align:center;">5.07 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=IPv6&amp;action=edit&amp;redlink=1" class="new" title="IPv6 (page does not exist)">IPv6</a> settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:ipv6firewall" title="Property:ipv6firewall">ipv6firewall</a></b>
</td>
<td style="text-align:center;">60
</td>
<td style="text-align:center;">7.08 - <b>7.31</b>
</td>
<td><a href="/w/index.php?title=IPv6&amp;action=edit&amp;redlink=1" class="new" title="IPv6 (page does not exist)">IPv6</a> firewall
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:ipv6_ltemultiwan" title="Property:ipv6 ltemultiwan">ipv6_ltemultiwan</a></b>
</td>
<td style="text-align:center;">51
</td>
<td style="text-align:center;">7.24 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=IPv6&amp;action=edit&amp;redlink=1" class="new" title="IPv6 (page does not exist)">IPv6</a> <a href="/w/index.php?title=Multi-WAN&amp;action=edit&amp;redlink=1" class="new" title="Multi-WAN (page does not exist)">Multi-WAN</a> routing (<a href="/wiki/6890" class="mw-redirect" title="6890">6890</a>?)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:jasonii" title="Property:jasonii">jasonii</a></b>
</td>
<td style="text-align:center;">63
</td>
<td style="text-align:center;">6.98 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=MyFRITZ!&amp;action=edit&amp;redlink=1" class="new" title="MyFRITZ! (page does not exist)">MyFRITZ!</a> service
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:landevice" title="Property:landevice">landevice</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td><a href="/w/index.php?title=Network&amp;action=edit&amp;redlink=1" class="new" title="Network (page does not exist)">Network</a> device list
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:nexus" title="Property:nexus">nexus</a></b>
</td>
<td style="text-align:center;">69
</td>
<td style="text-align:center;">6.84 - <b>7.50</b>
</td>
<td><a href="/wiki/Mesh" title="Mesh">Mesh</a> devices and linkup
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:remoteman" title="Property:remoteman">remoteman</a></b>
</td>
<td style="text-align:center;">98
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Remote-HTTPS&amp;action=edit&amp;redlink=1" class="new" title="Remote-HTTPS (page does not exist)">Remote-HTTPS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:rext" title="Property:rext">rext</a></b>
</td>
<td style="text-align:center;">41
</td>
<td style="text-align:center;">6.90 - <b>7.50</b>
</td>
<td>Reach extender (<a href="/w/index.php?title=Repeater&amp;action=edit&amp;redlink=1" class="new" title="Repeater (page does not exist)">Repeater</a>)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:rights" title="Property:rights">rights</a></b>
</td>
<td style="text-align:center;">69
</td>
<td style="text-align:center;">6.54 - <b>7.50</b>
</td>
<td>Status of the currently logged in user
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:sar_(uimod)" title="Property:sar (uimod)">sar</a></b> (uimod)
</td>
<td style="text-align:center;">22
</td>
<td style="text-align:center;">6.10 - 6.64
</td>
<td><a href="/w/index.php?title=DSL&amp;action=edit&amp;redlink=1" class="new" title="DSL (page does not exist)">DSL</a> or <a href="/w/index.php?title=Fiber&amp;action=edit&amp;redlink=1" class="new" title="Fiber (page does not exist)">Fiber</a> modem subsystem
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:sipextra" title="Property:sipextra">sipextra</a></b>
</td>
<td style="text-align:center;">44
</td>
<td style="text-align:center;">6.36 - 6.93
</td>
<td>Global <a href="/wiki/VoIP" class="mw-redirect" title="VoIP">VoIP</a> settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:tam_(uimod)" title="Property:tam (uimod)">tam</a></b> (uimod)
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td><a href="/wiki/TAM" class="mw-redirect" title="TAM">TAM</a> - telephone answering machine
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:telcfg" title="Property:telcfg">telcfg</a></b>
</td>
<td style="text-align:center;">98
</td>
<td style="text-align:center;">4.85 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Telephony&amp;action=edit&amp;redlink=1" class="new" title="Telephony (page does not exist)">Telephony</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:uimodlogic" title="Property:uimodlogic">uimodlogic</a></b>
</td>
<td style="text-align:center;">69
</td>
<td style="text-align:center;">6.84 - <b>7.50</b>
</td>
<td><a href="/wiki/uptime" title="uptime">uptime</a> and <a href="/w/index.php?title=Firmware&amp;action=edit&amp;redlink=1" class="new" title="Firmware (page does not exist)">Firmware</a> version
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:userglobal" title="Property:userglobal">userglobal</a></b>
</td>
<td style="text-align:center;">83
</td>
<td style="text-align:center;">6.10 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=Parental-Control&amp;action=edit&amp;redlink=1" class="new" title="Parental-Control (page does not exist)">Parental-Control</a> - Global settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:webui" title="Property:webui">webui</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:wlan_(uimod)" title="Property:wlan (uimod)">wlan</a></b> (uimod)
</td>
<td style="text-align:center;">92
</td>
<td style="text-align:center;">5.07 - <b>7.50</b>
</td>
<td><a href="/w/index.php?title=WLAN&amp;action=edit&amp;redlink=1" class="new" title="WLAN (page does not exist)">WLAN</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="/wiki/Property:libluadsl.so" title="Property:libluadsl.so">libluadsl.so</a></b>
</td>
<td style="text-align:center;">18
</td>
<td style="text-align:center;">6.10 - 6.60
</td>
<td><a href="/w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a> for accessing <a href="/w/index.php?title=DSL&amp;action=edit&amp;redlink=1" class="new" title="DSL (page does not exist)">DSL</a> information
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:cmtable.lua" title="Property:cmtable.lua">cmtable.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.01 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:config.lua" title="Property:config.lua">config.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:convert_file_size.lua" title="Property:convert file size.lua">convert_file_size.lua</a></b>
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:core.lua" title="Property:core.lua">core.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">6.10 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dbg.lua" title="Property:dbg.lua">dbg.lua</a></b>
</td>
<td style="text-align:center;">29
</td>
<td style="text-align:center;">5.01 - 5.59
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:internet.lua" title="Property:internet.lua">internet.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:menu_data.lua" title="Property:menu data.lua">menu_data.lua</a></b>
</td>
<td style="text-align:center;">63
</td>
<td style="text-align:center;">6.98 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:opmode.lua" title="Property:opmode.lua">opmode.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:pcp_port_range.lua" title="Property:pcp port range.lua">pcp_port_range.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:textdb.lua" title="Property:textdb.lua">textdb.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:umts.lua" title="Property:umts.lua">umts.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">6.36 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:add_by_mac.lua" title="Property:add by mac.lua">add_by_mac.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ajax_files_browse.lua" title="Property:ajax files browse.lua">ajax_files_browse.lua</a></b>
</td>
<td style="text-align:center;">26
</td>
<td style="text-align:center;">5.09 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:alarm.lua" title="Property:alarm.lua">alarm.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_ab_extern.lua" title="Property:assi ab extern.lua">assi_ab_extern.lua</a></b>
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_ab_intern.lua" title="Property:assi ab intern.lua">assi_ab_intern.lua</a></b>
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">4.85
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_doorline.lua" title="Property:assi doorline.lua">assi_doorline.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_fax_extern.lua" title="Property:assi fax extern.lua">assi_fax_extern.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_fax_intern.lua" title="Property:assi fax intern.lua">assi_fax_intern.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_fondevices_list.lua" title="Property:assi fondevices list.lua">assi_fondevices_list.lua</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_fon_nums.lua" title="Property:assi fon nums.lua">assi_fon_nums.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_isdn_telefonanlage.lua" title="Property:assi isdn telefonanlage.lua">assi_isdn_telefonanlage.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_tam_extern.lua" title="Property:assi tam extern.lua">assi_tam_extern.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_tam_intern.lua" title="Property:assi tam intern.lua">assi_tam_intern.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_telefon.lua" title="Property:assi telefon.lua">assi_telefon.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:assi_telefon_start.lua" title="Property:assi telefon start.lua">assi_telefon_start.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:boxnet_ipv6.lua" title="Property:boxnet ipv6.lua">boxnet_ipv6.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.09 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:callthrough.lua" title="Property:callthrough.lua">callthrough.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:capture.lua" title="Property:capture.lua">capture.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:check_commands.lua" title="Property:check commands.lua">check_commands.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">6.10 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:check_sid.lua" title="Property:check sid.lua">check_sid.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.07 - 5.09
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:comfort.lua" title="Property:comfort.lua">comfort.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.06 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:connection.lua" title="Property:connection.lua">connection.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:connections.lua" title="Property:connections.lua">connections.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.06 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:country.lua" title="Property:country.lua">country.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.50 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:date.lua" title="Property:date.lua">date.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dectmoni_ex.lua" title="Property:dectmoni ex.lua">dectmoni_ex.lua</a></b>
</td>
<td style="text-align:center;">25
</td>
<td style="text-align:center;">5.05 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dect_list.lua" title="Property:dect list.lua">dect_list.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dect_moni.lua" title="Property:dect moni.lua">dect_moni.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.50 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dect_moni_ex.lua" title="Property:dect moni ex.lua">dect_moni_ex.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.50 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dect_settings.lua" title="Property:dect settings.lua">dect_settings.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:diagnosis.lua" title="Property:diagnosis.lua">diagnosis.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dialrul_edit.lua" title="Property:dialrul edit.lua">dialrul_edit.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dialrul_list.lua" title="Property:dialrul list.lua">dialrul_list.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dialrul_provider.lua" title="Property:dialrul provider.lua">dialrul_provider.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.50 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dial_fonbook.lua" title="Property:dial fonbook.lua">dial_fonbook.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dial_foncalls.lua" title="Property:dial foncalls.lua">dial_foncalls.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dial_foonbook.lua" title="Property:dial foonbook.lua">dial_foonbook.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dsldiagstop.lua" title="Property:dsldiagstop.lua">dsldiagstop.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dsl_line_settings.lua" title="Property:dsl line settings.lua">dsl_line_settings.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dsl_overview.lua" title="Property:dsl overview.lua">dsl_overview.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dsl_spectrum.lua" title="Property:dsl spectrum.lua">dsl_spectrum.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dsl_stats_tab.lua" title="Property:dsl stats tab.lua">dsl_stats_tab.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:dyn_dns.lua" title="Property:dyn dns.lua">dyn_dns.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ecosettings.lua" title="Property:ecosettings.lua">ecosettings.lua</a></b>
</td>
<td style="text-align:center;">22
</td>
<td style="text-align:center;">5.06 - 5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_dect_num.lua" title="Property:edit dect num.lua">edit_dect_num.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_dect_option.lua" title="Property:edit dect option.lua">edit_dect_option.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_dect_ring_block.lua" title="Property:edit dect ring block.lua">edit_dect_ring_block.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_dect_ring_tone.lua" title="Property:edit dect ring tone.lua">edit_dect_ring_tone.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_device.lua" title="Property:edit device.lua">edit_device.lua</a></b>
</td>
<td style="text-align:center;">37
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_doorline_num.lua" title="Property:edit doorline num.lua">edit_doorline_num.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_fax_num.lua" title="Property:edit fax num.lua">edit_fax_num.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_fax_option.lua" title="Property:edit fax option.lua">edit_fax_option.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_fon_num.lua" title="Property:edit fon num.lua">edit_fon_num.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_fon_option.lua" title="Property:edit fon option.lua">edit_fon_option.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_fon_ring_block.lua" title="Property:edit fon ring block.lua">edit_fon_ring_block.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_ipfon_num.lua" title="Property:edit ipfon num.lua">edit_ipfon_num.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_ipfon_option.lua" title="Property:edit ipfon option.lua">edit_ipfon_option.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_isdn_name.lua" title="Property:edit isdn name.lua">edit_isdn_name.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_isdn_num.lua" title="Property:edit isdn num.lua">edit_isdn_num.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_isdn_option.lua" title="Property:edit isdn option.lua">edit_isdn_option.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_isdn_ring_block.lua" title="Property:edit isdn ring block.lua">edit_isdn_ring_block.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_plc.lua" title="Property:edit plc.lua">edit_plc.lua</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;">5.50 - 6.05
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:edit_tam.lua" title="Property:edit tam.lua">edit_tam.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.55 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:encrypt.lua" title="Property:encrypt.lua">encrypt.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:energy.lua" title="Property:energy.lua">energy.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fax_option.lua" title="Property:fax option.lua">fax_option.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fax_send.lua" title="Property:fax send.lua">fax_send.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fboxservices.lua" title="Property:fboxservices.lua">fboxservices.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.09 - 5.24
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:feedback.lua" title="Property:feedback.lua">feedback.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:files.lua" title="Property:files.lua">files.lua</a></b>
</td>
<td style="text-align:center;">44
</td>
<td style="text-align:center;">6.98 - <b>7.50</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:first.lua" title="Property:first.lua">first.lua</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">6.00 - 6.05
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fonbook_addnum.lua" title="Property:fonbook addnum.lua">fonbook_addnum.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fonbook_list.lua" title="Property:fonbook list.lua">fonbook_list.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fonbook_onlinetest.lua" title="Property:fonbook onlinetest.lua">fonbook_onlinetest.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:foncalls.lua" title="Property:foncalls.lua">foncalls.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.06 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fondevices_list.lua" title="Property:fondevices list.lua">fondevices_list.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_book.lua" title="Property:fon book.lua">fon_book.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_devices.lua" title="Property:fon devices.lua">fon_devices.lua</a></b>
</td>
<td style="text-align:center;">54
</td>
<td style="text-align:center;">4.85 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_devices_html.lua" title="Property:fon devices html.lua">fon_devices_html.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_nr_config.lua" title="Property:fon nr config.lua">fon_nr_config.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_numbers.lua" title="Property:fon numbers.lua">fon_numbers.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_numbers_html.lua" title="Property:fon numbers html.lua">fon_numbers_html.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fon_num_list.lua" title="Property:fon num list.lua">fon_num_list.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:fritzinfo.lua" title="Property:fritzinfo.lua">fritzinfo.lua</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;">5.07
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:global_lua.lua" title="Property:global lua.lua">global_lua.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.01 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:guest_access.lua" title="Property:guest access.lua">guest_access.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ha_func_lib.lua" title="Property:ha func lib.lua">ha_func_lib.lua</a></b>
</td>
<td style="text-align:center;">22
</td>
<td style="text-align:center;">5.50 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ha_switch_timer.lua" title="Property:ha switch timer.lua">ha_switch_timer.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:hilfe_syslog_214.html" title="Property:hilfe syslog 214.html">hilfe_syslog_214.html</a></b>
</td>
<td style="text-align:center;">8
</td>
<td style="text-align:center;">5.53 - 5.59
</td>
<td><a href="/w/index.php?title=Event-Log&amp;action=edit&amp;redlink=1" class="new" title="Event-Log (page does not exist)">Event-Log</a>: Email delivery failed: Internal error.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home.lua" title="Property:home.lua">home.lua</a></b>
</td>
<td style="text-align:center;">54
</td>
<td style="text-align:center;">4.85 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_edit_view.lua" title="Property:home auto edit view.lua">home_auto_edit_view.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_energy_view.lua" title="Property:home auto energy view.lua">home_auto_energy_view.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_group_config.lua" title="Property:home auto group config.lua">home_auto_group_config.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_install_gcal.lua" title="Property:home auto install gcal.lua">home_auto_install_gcal.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_overview.lua" title="Property:home auto overview.lua">home_auto_overview.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_registering.lua" title="Property:home auto registering.lua">home_auto_registering.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_timer_view.lua" title="Property:home auto timer view.lua">home_auto_timer_view.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:html_check.lua" title="Property:html check.lua">html_check.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:http_file_download.lua" title="Property:http file download.lua">http_file_download.lua</a></b>
</td>
<td style="text-align:center;">29
</td>
<td style="text-align:center;">6.10 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:index.lua" title="Property:index.lua">index.lua</a></b>
</td>
<td style="text-align:center;">25
</td>
<td style="text-align:center;">5.07 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:inetstat_budget.lua" title="Property:inetstat budget.lua">inetstat_budget.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:inetstat_counter.lua" title="Property:inetstat counter.lua">inetstat_counter.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.24 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:inetstat_monitor.lua" title="Property:inetstat monitor.lua">inetstat_monitor.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">5.24 - 6.06
</td>
<td><a href="/w/index.php?title=Internet&amp;action=edit&amp;redlink=1" class="new" title="Internet (page does not exist)">Internet</a> &gt;&gt; <a href="/w/index.php?title=Online-Monitor&amp;action=edit&amp;redlink=1" class="new" title="Online-Monitor (page does not exist)">Online-Monitor</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:internetradio.lua" title="Property:internetradio.lua">internetradio.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ipv6.lua" title="Property:ipv6.lua">ipv6.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">4.86 - 5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ipv6_fw.lua" title="Property:ipv6 fw.lua">ipv6_fw.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ipv6_fw_edit.lua" title="Property:ipv6 fw edit.lua">ipv6_fw_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:keylock.lua" title="Property:keylock.lua">keylock.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:kids.lua" title="Property:kids.lua">kids.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:kids_edit.lua" title="Property:kids edit.lua">kids_edit.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:kids_parental.lua" title="Property:kids parental.lua">kids_parental.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">5.01 - 5.04
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:kids_parental_edit.lua" title="Property:kids parental edit.lua">kids_parental_edit.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">5.01 - 5.04
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:lazyTableAra.lua" title="Property:lazyTableAra.lua">lazyTableAra.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:led_display.lua" title="Property:led display.lua">led_display.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:lisp.lua" title="Property:lisp.lua">lisp.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:login.lua" title="Property:login.lua">login.lua</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.21 - 5.25
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:lte_feedback.lua" title="Property:lte feedback.lua">lte_feedback.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">6.10 - 6.34
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:mail_edit.lua" title="Property:mail edit.lua">mail_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:media_settings.lua" title="Property:media settings.lua">media_settings.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:msn_pots_edit.lua" title="Property:msn pots edit.lua">msn_pots_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:myfritz.lua" title="Property:myfritz.lua">myfritz.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:myfritz_access.lua" title="Property:myfritz access.lua">myfritz_access.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.59 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:net.lua" title="Property:net.lua">net.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.06 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:networkchange.lua" title="Property:networkchange.lua">networkchange.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.06 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:network_settings.lua" title="Property:network settings.lua">network_settings.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:network_user_devices.lua" title="Property:network user devices.lua">network_user_devices.lua</a></b>
</td>
<td style="text-align:center;">37
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:net_devices.lua" title="Property:net devices.lua">net_devices.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:net_overview.lua" title="Property:net overview.lua">net_overview.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">6.35 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:newdevice.lua" title="Property:newdevice.lua">newdevice.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:new_static_route.lua" title="Property:new static route.lua">new_static_route.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:plc_tonemaps.lua" title="Property:plc tonemaps.lua">plc_tonemaps.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:podcast.lua" title="Property:podcast.lua">podcast.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ports.lua" title="Property:ports.lua">ports.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.06 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:port_fw.lua" title="Property:port fw.lua">port_fw.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.09 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:port_fw_edit.lua" title="Property:port fw edit.lua">port_fw_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.09 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:radiochannel.lua" title="Property:radiochannel.lua">radiochannel.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:radiopodcast.lua" title="Property:radiopodcast.lua">radiopodcast.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:remote_https.lua" title="Property:remote https.lua">remote_https.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:rep_channels.lua" title="Property:rep channels.lua">rep_channels.lua</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">5.09 - 6.05
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:rep_settings.lua" title="Property:rep settings.lua">rep_settings.lua</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">5.09 - 6.05
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:rep_sta.lua" title="Property:rep sta.lua">rep_sta.lua</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">5.09 - 6.05
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:require.lua" title="Property:require.lua">require.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ring_block.lua" title="Property:ring block.lua">ring_block.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:rss.lua" title="Property:rss.lua">rss.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:rul_list.lua" title="Property:rul list.lua">rul_list.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:security.lua" title="Property:security.lua">security.lua</a></b>
</td>
<td style="text-align:center;">28
</td>
<td style="text-align:center;">4.85 - 5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:select_dir.lua" title="Property:select dir.lua">select_dir.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">5.01 - 5.09
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:select_usb.lua" title="Property:select usb.lua">select_usb.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">5.01 - 5.09
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:services.lua" title="Property:services.lua">services.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.09 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:settings.lua" title="Property:settings.lua">settings.lua</a></b>
</td>
<td style="text-align:center;">26
</td>
<td style="text-align:center;">4.85 - 5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:share.lua" title="Property:share.lua">share.lua</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">5.29 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:show_mail.lua" title="Property:show mail.lua">show_mail.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:show_usb_devices.lua" title="Property:show usb devices.lua">show_usb_devices.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sip_edit.lua" title="Property:sip edit.lua">sip_edit.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sip_feedback.lua" title="Property:sip feedback.lua">sip_feedback.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sip_option.lua" title="Property:sip option.lua">sip_option.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sip_quality.lua" title="Property:sip quality.lua">sip_quality.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:source_edit.lua" title="Property:source edit.lua">source_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sperre.lua" title="Property:sperre.lua">sperre.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sperre_edit.lua" title="Property:sperre edit.lua">sperre_edit.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:staticnet.lua" title="Property:staticnet.lua">staticnet.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">6.25 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:static_route_table.lua" title="Property:static route table.lua">static_route_table.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">4.86 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:sta_reboot.lua" title="Property:sta reboot.lua">sta_reboot.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.07 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:store.lua" title="Property:store.lua">store.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:support.lua" title="Property:support.lua">support.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:syslog.lua" title="Property:syslog.lua">syslog.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tam_edit.lua" title="Property:tam edit.lua">tam_edit.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">5.29 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tam_list.lua" title="Property:tam list.lua">tam_list.lua</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tam_upload.lua" title="Property:tam upload.lua">tam_upload.lua</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tc01.lua" title="Property:tc01.lua">tc01.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tc02.lua" title="Property:tc02.lua">tc02.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tc04.lua" title="Property:tc04.lua">tc04.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:touchdisplay.lua" title="Property:touchdisplay.lua">touchdisplay.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.07 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tr069startcode.lua" title="Property:tr069startcode.lua">tr069startcode.lua</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:tr069vodafone.lua" title="Property:tr069vodafone.lua">tr069vodafone.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:trafficappl.lua" title="Property:trafficappl.lua">trafficappl.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:trafficappl_edit.lua" title="Property:trafficappl edit.lua">trafficappl_edit.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:trafficprio.lua" title="Property:trafficprio.lua">trafficprio.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:trafficprio_edit.lua" title="Property:trafficprio edit.lua">trafficprio_edit.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:trafficprotocol_edit.lua" title="Property:trafficprotocol edit.lua">trafficprotocol_edit.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:update.lua" title="Property:update.lua">update.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:update_auto.lua" title="Property:update auto.lua">update_auto.lua</a></b>
</td>
<td style="text-align:center;">20
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:update_file.lua" title="Property:update file.lua">update_file.lua</a></b>
</td>
<td style="text-align:center;">35
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:usbdisk_freigabe.lua" title="Property:usbdisk freigabe.lua">usbdisk_freigabe.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.05 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:usb_devices.lua" title="Property:usb devices.lua">usb_devices.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">4.85 - 4.92
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:usb_diskcut.lua" title="Property:usb diskcut.lua">usb_diskcut.lua</a></b>
</td>
<td style="text-align:center;">34
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:usb_mode.lua" title="Property:usb mode.lua">usb_mode.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:usb_remote_settings.lua" title="Property:usb remote settings.lua">usb_remote_settings.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:userlist.lua" title="Property:userlist.lua">userlist.lua</a></b>
</td>
<td style="text-align:center;">28
</td>
<td style="text-align:center;">5.07 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:varTable.lua" title="Property:varTable.lua">varTable.lua</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:vergessen.lua" title="Property:vergessen.lua">vergessen.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.10 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:vpn.lua" title="Property:vpn.lua">vpn.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">5.05 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:vpn_edit.lua" title="Property:vpn edit.lua">vpn_edit.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.58 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:vpn_print.lua" title="Property:vpn print.lua">vpn_print.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.53 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wds.lua" title="Property:wds.lua">wds.lua</a></b>
</td>
<td style="text-align:center;">32
</td>
<td style="text-align:center;">5.01 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wds2.lua" title="Property:wds2.lua">wds2.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:webdav.lua" title="Property:webdav.lua">webdav.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wlandev.lua" title="Property:wlandev.lua">wlandev.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">6.25 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wlan_night.lua" title="Property:wlan night.lua">wlan_night.lua</a></b>
</td>
<td style="text-align:center;">42
</td>
<td style="text-align:center;">4.85 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wlan_settings.lua" title="Property:wlan settings.lua">wlan_settings.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wps.lua" title="Property:wps.lua">wps.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:wps_test.lua" title="Property:wps test.lua">wps_test.lua</a></b>
</td>
<td style="text-align:center;">36
</td>
<td style="text-align:center;">5.04 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><th scope="row" colspan="7">244 dependencies for this script
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this script for each model. Last update: 2022-12-09 06:33 GMT.<br><b>Showing all models using this script.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom)</code> label in the <code>Model</code> column shows which CPU is meant for models with multiple Linux instances.<br>
Note that this list is merged from <b><a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="/wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="/wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size/Bytes
</th></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270" title="FRITZ!Box WLAN 3270">FRITZ!Box WLAN 3270</a></b>
</td>
<td style="text-align:center;">4.86 - 5.54
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k - 20.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270_v3" title="FRITZ!Box WLAN 3270 v3">FRITZ!Box WLAN 3270 v3</a></b>
</td>
<td style="text-align:center;">4.86 - 5.54
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k - 20.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270_IT" title="FRITZ!Box WLAN 3270 IT">FRITZ!Box WLAN 3270 IT</a></b>
</td>
<td style="text-align:center;">5.23 - 5.52
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">15.1k - 20.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3272" title="FRITZ!Box 3272">FRITZ!Box 3272</a></b>
</td>
<td style="text-align:center;">5.50 - 6.88
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.4k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3370" title="FRITZ!Box WLAN 3370">FRITZ!Box WLAN 3370</a></b>
</td>
<td style="text-align:center;">5.01 - 6.55
</td>
<td>/usr/lua, /usr/www.info/&lt;oem&gt;/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 26.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3390" title="FRITZ!Box 3390">FRITZ!Box 3390</a></b>
</td>
<td style="text-align:center;">5.50 - 6.55
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.3k - 26.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;">6.20 - <b>7.30</b>
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">22.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_4020" title="FRITZ!Box 4020">FRITZ!Box 4020</a></b>
</td>
<td style="text-align:center;">6.27 - <b>7.02</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">23.1k - 33.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_4040" title="FRITZ!Box 4040">FRITZ!Box 4040</a></b>
</td>
<td style="text-align:center;">6.50 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.4k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_4060" title="FRITZ!Box 4060">FRITZ!Box 4060</a></b>
</td>
<td style="text-align:center;">7.26 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.4k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">26.7k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;">7.01 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.21 - <b>7.30</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">36.7k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (arm)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6320_Cable_v1" title="FRITZ!Box 6320 Cable v1">FRITZ!Box 6320 Cable v1</a></b>
</td>
<td style="text-align:center;">6.03 - 6.04
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">21.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6320_Cable_v2" title="FRITZ!Box 6320 Cable v2">FRITZ!Box 6320 Cable v2</a></b>
</td>
<td style="text-align:center;">6.21
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">22.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6340_Cable" title="FRITZ!Box 6340 Cable">FRITZ!Box 6340 Cable</a></b>
</td>
<td style="text-align:center;">5.24
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">15.1k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6360_Cable" title="FRITZ!Box 6360 Cable">FRITZ!Box 6360 Cable</a></b>
</td>
<td style="text-align:center;">4.86 - 6.51
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.7k - 26.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">29.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">29.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.20 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">20.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.20 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">20.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6810_LTE" title="FRITZ!Box 6810 LTE">FRITZ!Box 6810 LTE</a></b>
</td>
<td style="text-align:center;">5.27 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.3k - 23.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6820_LTE_v1" title="FRITZ!Box 6820 LTE v1">FRITZ!Box 6820 LTE v1</a></b>
</td>
<td style="text-align:center;">6.40 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">25.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6820_LTE_v2" title="FRITZ!Box 6820 LTE v2">FRITZ!Box 6820 LTE v2</a></b>
</td>
<td style="text-align:center;">6.40 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">25.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6820_LTE_v3" title="FRITZ!Box 6820 LTE v3">FRITZ!Box 6820 LTE v3</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">36.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6840_LTE" title="FRITZ!Box 6840 LTE">FRITZ!Box 6840 LTE</a></b>
</td>
<td style="text-align:center;">5.07 - 6.87
</td>
<td>/usr/lua, /usr/www.info/&lt;oem&gt;/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6842_LTE" title="FRITZ!Box 6842 LTE">FRITZ!Box 6842 LTE</a></b>
</td>
<td style="text-align:center;">6.01 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.4k - 23.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;">7.21 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;">7.24 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.4k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7112" title="FRITZ!Box Fon WLAN 7112">FRITZ!Box Fon WLAN 7112</a></b>
</td>
<td style="text-align:center;">4.86 - 4.88
</td>
<td>/usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7170" class="mw-redirect" title="FRITZ!Box Fon WLAN 7170">FRITZ!Box Fon WLAN 7170</a></b>
</td>
<td style="text-align:center;">4.86 - 4.88
</td>
<td>/usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7170_v1" title="FRITZ!Box Fon WLAN 7170 v1">FRITZ!Box Fon WLAN 7170 v1</a></b>
</td>
<td style="text-align:center;">4.86 - 4.88
</td>
<td>/usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7170_v2" title="FRITZ!Box Fon WLAN 7170 v2">FRITZ!Box Fon WLAN 7170 v2</a></b>
</td>
<td style="text-align:center;">4.86 - 4.88
</td>
<td>/usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7240" title="FRITZ!Box Fon WLAN 7240">FRITZ!Box Fon WLAN 7240</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.2k - 21.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v1" title="FRITZ!Box Fon WLAN 7270 v1">FRITZ!Box Fon WLAN 7270 v1</a></b>
</td>
<td style="text-align:center;">4.85 - 4.89
</td>
<td>/usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.2k - 10.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v2" title="FRITZ!Box Fon WLAN 7270 v2">FRITZ!Box Fon WLAN 7270 v2</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.2k - 22.1k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v3" title="FRITZ!Box Fon WLAN 7270 v3">FRITZ!Box Fon WLAN 7270 v3</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.info/&lt;oem&gt;/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.2k - 22.1k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7272" title="FRITZ!Box 7272">FRITZ!Box 7272</a></b>
</td>
<td style="text-align:center;">5.55 - 6.88
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.8k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7312" title="FRITZ!Box 7312">FRITZ!Box 7312</a></b>
</td>
<td style="text-align:center;">5.23 - 6.55
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">15.1k - 26.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7320" title="FRITZ!Box Fon WLAN 7320">FRITZ!Box Fon WLAN 7320</a></b>
</td>
<td style="text-align:center;">4.85 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k - 23.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330" title="FRITZ!Box 7330">FRITZ!Box 7330</a></b>
</td>
<td style="text-align:center;">5.06 - 6.55
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 26.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330_SL" title="FRITZ!Box 7330 SL">FRITZ!Box 7330 SL</a></b>
</td>
<td style="text-align:center;">5.08 - 6.55
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 26.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7340" title="FRITZ!Box Fon WLAN 7340">FRITZ!Box Fon WLAN 7340</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.4k - 23.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_SL" title="FRITZ!Box Fon WLAN 7360 SL">FRITZ!Box Fon WLAN 7360 SL</a></b>
</td>
<td style="text-align:center;">5.04 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 23.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v1" title="FRITZ!Box Fon WLAN 7360 v1">FRITZ!Box Fon WLAN 7360 v1</a></b>
</td>
<td style="text-align:center;">5.06 - 6.35
</td>
<td>/usr/www.info/&lt;oem&gt;/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.2k - 23.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v2" title="FRITZ!Box Fon WLAN 7360 v2">FRITZ!Box Fon WLAN 7360 v2</a></b>
</td>
<td style="text-align:center;">5.22 - 6.87
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">15.1k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b>
</td>
<td style="text-align:center;">5.53 - <b>7.13</b>
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.4k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7369" title="FRITZ!Box 7369">FRITZ!Box 7369</a></b>
</td>
<td style="text-align:center;">6.30 - 6.32
</td>
<td>/usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">23.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7390" title="FRITZ!Box Fon WLAN 7390">FRITZ!Box Fon WLAN 7390</a></b>
</td>
<td style="text-align:center;">4.85 - 6.87
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.2k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7412" title="FRITZ!Box 7412">FRITZ!Box 7412</a></b>
</td>
<td style="text-align:center;">6.21 - 6.87
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">22.2k - 31.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b>
</td>
<td style="text-align:center;">6.26 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">23.0k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">5.57 - <b>7.39</b>
</td>
<td>/usr/lua, /usr/www.myfritz/&lt;oem&gt;/lua, /usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">19.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;"><b>7.30</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7520" title="FRITZ!Box 7520">FRITZ!Box 7520</a></b>
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (arm)
</td>
<td style="text-align:center;">7.30 - <b>7.31</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">6.93 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">31.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7560" title="FRITZ!Box 7560">FRITZ!Box 7560</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.4k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7570_vDSL" title="FRITZ!Box Fon WLAN 7570 vDSL">FRITZ!Box Fon WLAN 7570 vDSL</a></b>
</td>
<td style="text-align:center;">4.90 - 4.92
</td>
<td>/usr/www.nas/&lt;oem&gt;/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">10.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.4k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7581" title="FRITZ!Box 7581">FRITZ!Box 7581</a></b>
</td>
<td style="text-align:center;">6.54 - <b>7.16</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.5k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7582" title="FRITZ!Box 7582">FRITZ!Box 7582</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.16</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.8k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b>
</td>
<td style="text-align:center;">7.01 - <b>7.31</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.31</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">36.7k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.50</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">28.9k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_300E" title="FRITZ!WLAN Repeater 300E">FRITZ!WLAN Repeater 300E</a></b>
</td>
<td style="text-align:center;">5.01 - 6.33
</td>
<td>/usr/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">12.4k - 22.3k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_310_A" title="FRITZ!WLAN Repeater 310 A">FRITZ!WLAN Repeater 310 A</a></b>
</td>
<td style="text-align:center;">5.24 - <b>7.15</b>
</td>
<td>/usr/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">19.3k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_310_B" title="FRITZ!WLAN Repeater 310 B">FRITZ!WLAN Repeater 310 B</a></b>
</td>
<td style="text-align:center;">6.30 - <b>7.15</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">22.3k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_450E" title="FRITZ!WLAN Repeater 450E">FRITZ!WLAN Repeater 450E</a></b>
</td>
<td style="text-align:center;">6.00 - <b>7.14</b>
</td>
<td>/usr/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.0k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_600" title="FRITZ!Repeater 600">FRITZ!Repeater 600</a></b>
</td>
<td style="text-align:center;">7.11 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_600_v2" title="FRITZ!Repeater 600 v2">FRITZ!Repeater 600 v2</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.30</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">36.6k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_1160" title="FRITZ!WLAN Repeater 1160">FRITZ!WLAN Repeater 1160</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.14</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">27.2k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_1200" title="FRITZ!Repeater 1200">FRITZ!Repeater 1200</a></b>
</td>
<td style="text-align:center;">7.11 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_1200_AX" title="FRITZ!Repeater 1200 AX">FRITZ!Repeater 1200 AX</a></b>
</td>
<td style="text-align:center;">7.27 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.4k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_1750E" title="FRITZ!WLAN Repeater 1750E">FRITZ!WLAN Repeater 1750E</a></b>
</td>
<td style="text-align:center;">6.12 - <b>7.30</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">20.0k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_2400" title="FRITZ!Repeater 2400">FRITZ!Repeater 2400</a></b>
</td>
<td style="text-align:center;">7.12 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_3000" title="FRITZ!Repeater 3000">FRITZ!Repeater 3000</a></b>
</td>
<td style="text-align:center;">6.98 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_3000_AX" title="FRITZ!Repeater 3000 AX">FRITZ!Repeater 3000 AX</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.41</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.2k - 34.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Repeater_6000" title="FRITZ!Repeater 6000">FRITZ!Repeater 6000</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.39</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">34.4k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!WLAN_Repeater_DVB-C" title="FRITZ!WLAN Repeater DVB-C">FRITZ!WLAN Repeater DVB-C</a></b>
</td>
<td style="text-align:center;">6.12 - <b>7.02</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">20.0k - 33.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_540E" title="FRITZ!Powerline 540E">FRITZ!Powerline 540E</a></b>
</td>
<td style="text-align:center;">5.58 - <b>7.14</b>
</td>
<td>/usr/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.2k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_546E" title="FRITZ!Powerline 546E">FRITZ!Powerline 546E</a></b>
</td>
<td style="text-align:center;">5.50 - <b>7.10</b>
</td>
<td>/usr/lua, /usr/www/&lt;oem&gt;/lua
</td>
<td style="text-align:center;">20.2k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_1240E" title="FRITZ!Powerline 1240E">FRITZ!Powerline 1240E</a></b>
</td>
<td style="text-align:center;">6.33 - <b>7.14</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">22.3k - 34.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_1260E" title="FRITZ!Powerline 1260E">FRITZ!Powerline 1260E</a></b>
</td>
<td style="text-align:center;">6.90 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">31.1k - 39.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_1260" title="FRITZ!Powerline 1260">FRITZ!Powerline 1260</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.29</b>
</td>
<td>/usr/lua
</td>
<td style="text-align:center;">33.8k - 39.2k
</td></tr><tr><th scope="row" colspan="4">98 models use this script
</th></tr></tbody></table><h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="general.lua#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="https://www.semantic-mediawiki.org/wiki/Help:%24smwgBrowseByApi">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="/wiki/Property:general.lua" title="Property:general.lua">Property:general.lua</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="https://boxmatrix.info/w/index.php?title=Property:general.lua&amp;oldid=40222">https://boxmatrix.info/w/index.php?title=Property:general.lua&amp;oldid=40222</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="/wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="/w/index.php?title=Category:Lua-Scripts&amp;action=edit&amp;redlink=1" class="new" title="Category:Lua-Scripts (page does not exist)">Lua-Scripts</a></li><li><a href="/w/index.php?title=Category:Webinterface&amp;action=edit&amp;redlink=1" class="new" title="Category:Webinterface (page does not exist)">Webinterface</a></li><li><a href="/w/index.php?title=Category:Webif-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Webif-Index (page does not exist)">Webif-Index</a></li><li><a href="/w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="/wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="/wiki/Property:general.lua">Property</a></li><li id="ca-talk" class="new"><a href="/w/index.php?title=Property_talk:general.lua&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="/w/index.php?title=Property:general.lua&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="/w/index.php?title=Property:general.lua&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="/w/index.php?title=Special:UserLogin&amp;returnto=Property%3Ageneral.lua" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="/wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="/wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="/wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="/wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="/wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="/wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="/w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="/wiki/Special:WhatLinksHere/Property:general.lua" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="/wiki/Special:RecentChangesLinked/Property:general.lua" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="/wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="/w/index.php?title=Property:general.lua&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="/w/index.php?title=Property:general.lua&amp;oldid=40222" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="/w/index.php?title=Property:general.lua&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="/wiki/Special:Browse/:Property:general.lua" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="/wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="/wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="/wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="/wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="/wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="/wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="/wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="/wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="/wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="/wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="/wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="/wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="/wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="/wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="/wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="/wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="/wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="/wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="/wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="https://creativecommons.org/licenses/by-sa/3.0/"><img src="/w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="//www.mediawiki.org/"><img src="/w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="https://www.semantic-mediawiki.org/wiki/Semantic_MediaWiki"><img src="/w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 4 September 2018, at 20:21.</li><li id="copyright">Content is available under <a href="/wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="/wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="/wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="/wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.009},"limitreport":{"cputime":"0.516","walltime":"3.131","ppvisitednodes":{"value":11636,"limit":1000000},"ppgeneratednodes":{"value":17732,"limit":1000000},"postexpandincludesize":{"value":312350,"limit":4194304},"templateargumentsize":{"value":26223,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1473,"limit":5000000},"timingprofile":["100.00% 2077.759      1 -total","100.00% 2077.759      1 Template:LuaScript"," 96.70% 2009.141      1 Template:Webif"," 49.53% 1029.122    244 Template:dependency"," 17.96%  373.153     98 Template:webif_model","  3.46%   71.951      1 Template:Navi","  2.78%   57.658      2 Template:updated","  2.28%   47.464      1 Template:seo","  2.21%   45.891      1 Template:Navi-Webif-Sections","  2.13%   44.176      1 Template:nolink"]},"cachereport":{"timestamp":"20221210044212","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":16392});});</script></body></html>