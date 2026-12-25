<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>home_auto_energy_view.lua - Lua-Scripts - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:home_auto_energy_view.lua","wgTitle":"home auto energy view.lua","wgCurRevisionId":40241,"wgRevisionId":40241,"wgArticleId":20306,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Lua-Scripts","Webinterface","Webif-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:home_auto_energy_view.lua","wgRelevantArticleId":20306,"wgRequestId":"Yqz9gec7kIu-YUYg2PkLtAAAAGc","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"wmodel":["FRITZ!Box 4060","FRITZ!Box 5490 (main)","FRITZ!Box 5491 (main)","FRITZ!Box 5530 Fiber (main)","FRITZ!Box 5590 Fiber (arm)","FRITZ!Box 6320 Cable v1","FRITZ!Box 6320 Cable v2","FRITZ!Box 6360 Cable","FRITZ!Box 6430 Cable (arm)","FRITZ!Box 6430 Cable (atom)","FRITZ!Box 6490 Cable (arm)","FRITZ!Box 6490 Cable (atom)","FRITZ!Box 6590 Cable (arm)","FRITZ!Box 6590 Cable (atom)","FRITZ!Box 6591 Cable (arm)","FRITZ!Box 6591 Cable (atom)","FRITZ!Box 6660 Cable (arm)","FRITZ!Box 6660 Cable (atom)","FRITZ!Box 6690 Cable (arm)","FRITZ!Box 6690 Cable (atom)","FRITZ!Box 6810 LTE","FRITZ!Box 6840 LTE","FRITZ!Box 6842 LTE","FRITZ!Box 6850 LTE","FRITZ!Box 6850 5G","FRITZ!Box 6890 LTE","FRITZ!Box 6890 LTE v1","FRITZ!Box 6890 LTE v2","FRITZ!Box Fon WLAN 7240","FRITZ!Box Fon WLAN 7270 v2","FRITZ!Box Fon WLAN 7270 v3","FRITZ!Box 7272","FRITZ!Box 7312","FRITZ!Box Fon WLAN 7320","FRITZ!Box 7330","FRITZ!Box 7330 SL","FRITZ!Box Fon WLAN 7340","FRITZ!Box Fon WLAN 7360 SL","FRITZ!Box Fon WLAN 7360 v1","FRITZ!Box Fon WLAN 7360 v2","FRITZ!Box 7362 SL","FRITZ!Box 7369","FRITZ!Box Fon WLAN 7390","FRITZ!Box 7430","FRITZ!Box 7490 (main)","FRITZ!Box 7510","FRITZ!Box 7520","FRITZ!Box 7530","FRITZ!Box 7530 AX","FRITZ!Box 7560","FRITZ!Box 7580","FRITZ!Box 7581","FRITZ!Box 7582","FRITZ!Box 7583","FRITZ!Box 7583 VDSL","FRITZ!Box 7590","FRITZ!Box 7590 AX","FRITZ!Powerline 540E","FRITZ!Powerline 546E"],"path":["/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/net","/usr/www/\u003Coem\u003E/mobile, /usr/www/\u003Coem\u003E/net"],"size":["49.5k","46.2k - 49.5k","47.8k - 49.5k","49.4k - 49.5k","49.5k","35.0k","48.8k","35.0k - 46.2k","47.0k - 49.5k","47.0k - 49.5k","46.2k - 49.5k","47.0k - 49.5k","47.0k - 49.5k","47.0k - 49.5k","47.8k - 50.9k","47.8k - 50.9k","48.7k - 50.9k","48.7k - 50.9k","49.5k - 50.9k","49.5k - 50.9k","14.8k - 48.8k","14.8k - 48.8k","14.8k - 48.8k","49.4k - 49.5k","49.5k","47.0k - 50.8k","47.0k - 50.9k","47.0k - 50.9k","14.8k - 40.5k","14.8k - 40.5k","14.8k - 40.5k","33.6k - 48.8k","14.8k - 40.5k","14.8k - 48.8k","14.8k - 48.8k","14.8k - 48.8k","10.6k - 48.8k","14.8k - 48.8k","14.8k - 48.8k","14.8k - 48.8k","14.8k - 48.8k","48.8k","10.6k - 48.8k","46.2k - 49.5k","33.6k - 49.5k","49.5k","47.8k - 49.5k","47.0k - 50.9k","49.4k - 50.9k","46.6k - 49.5k","46.6k - 49.5k","47.0k - 48.7k","47.0k - 48.7k","47.8k - 49.5k","49.4k - 49.5k","47.0k - 50.9k","49.4k - 50.9k","46.2k","10.6k - 48.9k"],"firmw":["7.26 - '''7.30'''","6.51 - '''7.29'''","7.01 - '''7.29'''","7.21 - '''7.29'''","7.27 - '''7.29'''","6.03 - 6.04","6.21","6.04 - 6.51","6.84 - '''7.29'''","6.84 - '''7.29'''","6.20 - '''7.29'''","6.83 - '''7.29'''","6.83 - '''7.29'''","6.83 - '''7.29'''","7.04 - '''7.39'''","7.04 - '''7.39'''","7.14 - '''7.39'''","7.14 - '''7.39'''","7.28 - '''7.39'''","7.28 - '''7.39'''","5.29 - 6.34","5.29 - 6.87","5.50 - 6.34","7.21 - '''7.29'''","7.24 - '''7.30'''","6.84 - '''7.39'''","6.84 - '''7.39'''","6.84 - '''7.39'''","5.29 - 6.06","5.29 - 6.06","5.29 - 6.06","5.55 - 6.88","5.29","5.29 - 6.34","5.29 - 6.55","5.29 - 6.55","5.51 - 6.25","5.29 - 6.34","5.29 - 6.35","5.29 - 6.87","5.53 - '''7.13'''","6.30 - 6.32","5.27 - 6.87","6.26 - '''7.29'''","5.57 - '''7.29'''","'''7.30'''","6.98 - '''7.29'''","6.93 - '''7.39'''","7.20 - '''7.39'''","6.51 - '''7.29'''","6.51 - '''7.29'''","6.54 - '''7.16'''","6.83 - '''7.16'''","7.01 - '''7.31'''","7.19 - '''7.31'''","6.83 - '''7.39'''","7.19 - '''7.39'''","6.50","5.50 - '''7.14'''"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@1f5fan8",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="/w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="description" content="home_auto_energy_view.lua - TODO - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="https://boxmatrix.info"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:home auto energy view.lua" href="/w/index.php?title=Special:ExportRDF/Property:home_auto_energy_view.lua&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="/w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="https://boxmatrix.info/w/api.php?action=rsd"/>
<link rel="license" href="/wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="/w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_home_auto_energy_view_lua rootpage-Property_home_auto_energy_view_lua skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="/wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="/wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="/wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 22:02, 17 June 2022" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:home auto energy view.lua</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; home_auto_energy_view.lua</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="https://boxmatrix.info/wiki/BoxMatrix">BoxMatrix</a>   -   <a href="/wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=de&amp;ie=UTF-8&amp;sl=en&amp;tl=de&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">de</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=es&amp;ie=UTF-8&amp;sl=en&amp;tl=es&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">es</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=fr&amp;ie=UTF-8&amp;sl=en&amp;tl=fr&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">fr</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=it&amp;ie=UTF-8&amp;sl=en&amp;tl=it&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">it</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=nl&amp;ie=UTF-8&amp;sl=en&amp;tl=nl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">nl</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=pl&amp;ie=UTF-8&amp;sl=en&amp;tl=pl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Ahome_auto_energy_view.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">pl</a></span></span>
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
<p id="wikiseod650"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Lua-Script:</b></td>
<td style="border-color:#F0F5FF;"><b>home_auto_energy_view.lua</b>    -   type Script</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22+wiki" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22&amp;domains=svn.freetz.org%3Bfreetz.org&amp;sitesearch=freetz.org" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22&amp;domains=www.ip-phone-forum.de%3Bwiki.ip-phone-forum.de&amp;sitesearch=www.ip-phone-forum.de" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22&amp;domains=www.wehavemorefun.de&amp;sitesearch=www.wehavemorefun.de" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22&amp;domains=avm.de&amp;sitesearch=avm.de" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22home_auto_energy_view.lua%22" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; <a href="/wiki/Lua-Scripts" title="Lua-Scripts">Lua-Scripts</a>   -   <a href="/w/index.php?title=Property:Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net<br>Lab+Rel: /usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 10.6k - 50.9k   -   Firmware: 5.27 - <b>7.39</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">TODO
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><p><b>  </b>
</p><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this script. Last update: 2022-03-25 07:45 GMT.<br>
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
</th></tr><tr><td>Help from
</td>
<td style="text-align:center;">help
</td>
<td><b><a href="/wiki/Property:hilfe_home_auto_energy_view" title="Property:hilfe home auto energy view">hilfe_home_auto_energy_view</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:box" title="Property:box">box</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>Global box settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:emailnotify" title="Property:emailnotify">emailnotify</a></b>
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">5.27 - 5.57
</td>
<td><a href="/w/index.php?title=Push-Mail&amp;action=edit&amp;redlink=1" class="new" title="Push-Mail (page does not exist)">Push-Mail</a> settings
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="/wiki/Property:libaha.so" title="Property:libaha.so">libaha.so</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td><a href="/w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a> for AVM home automation
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:boxvars2.lua" title="Property:boxvars2.lua">boxvars2.lua</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:cmtable.lua" title="Property:cmtable.lua">cmtable.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:elem.lua" title="Property:elem.lua">elem.lua</a></b>
</td>
<td style="text-align:center;">25
</td>
<td style="text-align:center;">5.27 - 6.36
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:general.lua" title="Property:general.lua">general.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:ha_func_lib.lua" title="Property:ha func lib.lua">ha_func_lib.lua</a></b>
</td>
<td style="text-align:center;">58
</td>
<td style="text-align:center;">5.50 - <b>7.31</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:menu.lua" title="Property:menu.lua">menu.lua</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:smarthome.lua" title="Property:smarthome.lua">smarthome.lua</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;"><b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:val.lua" title="Property:val.lua">val.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">js
</td>
<td><b><a href="/wiki/Property:ajax.js" title="Property:ajax.js">ajax.js</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">js
</td>
<td><b><a href="/wiki/Property:box.js" title="Property:box.js">box.js</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">css
</td>
<td><b><a href="/wiki/Property:chart.css" title="Property:chart.css">chart.css</a></b>
</td>
<td style="text-align:center;">38
</td>
<td style="text-align:center;">6.98 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">css
</td>
<td><b><a href="/wiki/Property:chartist.css" title="Property:chartist.css">chartist.css</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">6.98 - <b>7.19</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">css
</td>
<td><b><a href="/wiki/Property:chartistplugins.css" title="Property:chartistplugins.css">chartistplugins.css</a></b>
</td>
<td style="text-align:center;">38
</td>
<td style="text-align:center;">6.98 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:global_lua.lua" title="Property:global lua.lua">global_lua.lua</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">js
</td>
<td><b><a href="/wiki/Property:ha_draw.js" title="Property:ha draw.js">ha_draw.js</a></b>
</td>
<td style="text-align:center;">58
</td>
<td style="text-align:center;">5.51 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">js
</td>
<td><b><a href="/wiki/Property:ha_sets.js" title="Property:ha sets.js">ha_sets.js</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_func_lib.lua" title="Property:home auto func lib.lua">home_auto_func_lib.lua</a></b>
</td>
<td style="text-align:center;">15
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">css
</td>
<td><b><a href="/wiki/Property:home_auto_mobile.css" title="Property:home auto mobile.css">home_auto_mobile.css</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:home_auto_x_view_tabs.lua" title="Property:home auto x view tabs.lua">home_auto_x_view_tabs.lua</a></b>
</td>
<td style="text-align:center;">48
</td>
<td style="text-align:center;">5.27 - <b>7.16</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:html_end.html" title="Property:html end.html">html_end.html</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:html_end_mobile.html" title="Property:html end mobile.html">html_end_mobile.html</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:html_head.html" title="Property:html head.html">html_head.html</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:html_head_mobile.html" title="Property:html head mobile.html">html_head_mobile.html</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:page_end.html" title="Property:page end.html">page_end.html</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:page_end_mobile.html" title="Property:page end mobile.html">page_end_mobile.html</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:page_head.html" title="Property:page head.html">page_head.html</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">html
</td>
<td><b><a href="/wiki/Property:page_head_mobile.html" title="Property:page head mobile.html">page_head_mobile.html</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">css
</td>
<td><b><a href="/wiki/Property:smarthome.css" title="Property:smarthome.css">smarthome.css</a></b>
</td>
<td style="text-align:center;">46
</td>
<td style="text-align:center;">6.25 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">js
</td>
<td><b><a href="/wiki/Property:validate.js" title="Property:validate.js">validate.js</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">5.27 - 6.35
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:balkeneinheit24-gruen.gif" title="Property:balkeneinheit24-gruen.gif">balkeneinheit24-gruen.gif</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:balkeneinheit24.gif" title="Property:balkeneinheit24.gif">balkeneinheit24.gif</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:balkenrand24-oben.gif" title="Property:balkenrand24-oben.gif">balkenrand24-oben.gif</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:buttons_aus.png" title="Property:buttons aus.png">buttons_aus.png</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:buttons_ein.png" title="Property:buttons ein.png">buttons_ein.png</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:ha_energy_bgrd.png" title="Property:ha energy bgrd.png">ha_energy_bgrd.png</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:ha_energy_scale_left.png" title="Property:ha energy scale left.png">ha_energy_scale_left.png</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:ha_energy_scale_right.png" title="Property:ha energy scale right.png">ha_energy_scale_right.png</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:ha_energy_scale_right_10.png" title="Property:ha energy scale right 10.png">ha_energy_scale_right_10.png</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.27 - 5.54
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:icon_schalter_off.png" title="Property:icon schalter off.png">icon_schalter_off.png</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:icon_schalter_on.png" title="Property:icon schalter on.png">icon_schalter_on.png</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:led_gray.gif" title="Property:led gray.gif">led_gray.gif</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Includes
</td>
<td style="text-align:center;">gfx
</td>
<td><b><a href="/wiki/Property:led_green.gif" title="Property:led green.gif">led_green.gif</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext2
</td>
<td><b><a href="/wiki/Property:ntext_303" title="Property:ntext 303">ntext_303</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext2
</td>
<td><b><a href="/wiki/Property:ntext_8968" title="Property:ntext 8968">ntext_8968</a></b>
</td>
<td style="text-align:center;">59
</td>
<td style="text-align:center;">5.27 - <b>7.39</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext1
</td>
<td><b><a href="/wiki/Property:txtApply" title="Property:txtApply">txtApply</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext1
</td>
<td><b><a href="/wiki/Property:txtBackward" title="Property:txtBackward">txtBackward</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext1
</td>
<td><b><a href="/wiki/Property:txtCancel" title="Property:txtCancel">txtCancel</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext1
</td>
<td><b><a href="/wiki/Property:txtClassicView" title="Property:txtClassicView">txtClassicView</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">5.27 - 5.55
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><th scope="row" colspan="7">52 dependencies for this script
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this script for each model. Last update: 2022-06-17 05:19 GMT.<br><b>Showing all models using this script.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom)</code> label in the <code>Model</code> column shows which CPU is meant for models with multiple Linux instances.<br>
Note that this list is merged from <b><a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="/wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="/wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size/Bytes
</th></tr><tr><td><b><a href="/wiki/FRITZ!Box_4060" title="FRITZ!Box 4060">FRITZ!Box 4060</a></b>
</td>
<td style="text-align:center;">7.26 - <b>7.30</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.2k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;">7.01 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.8k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.21 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.4k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (arm)
</td>
<td style="text-align:center;">7.27 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6320_Cable_v1" title="FRITZ!Box 6320 Cable v1">FRITZ!Box 6320 Cable v1</a></b>
</td>
<td style="text-align:center;">6.03 - 6.04
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">35.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6320_Cable_v2" title="FRITZ!Box 6320 Cable v2">FRITZ!Box 6320 Cable v2</a></b>
</td>
<td style="text-align:center;">6.21
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6360_Cable" title="FRITZ!Box 6360 Cable">FRITZ!Box 6360 Cable</a></b>
</td>
<td style="text-align:center;">6.04 - 6.51
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">35.0k - 46.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.20 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.2k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.83 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.8k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.8k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">48.7k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">48.7k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6810_LTE" title="FRITZ!Box 6810 LTE">FRITZ!Box 6810 LTE</a></b>
</td>
<td style="text-align:center;">5.29 - 6.34
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6840_LTE" title="FRITZ!Box 6840 LTE">FRITZ!Box 6840 LTE</a></b>
</td>
<td style="text-align:center;">5.29 - 6.87
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6842_LTE" title="FRITZ!Box 6842 LTE">FRITZ!Box 6842 LTE</a></b>
</td>
<td style="text-align:center;">5.50 - 6.34
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;">7.21 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.4k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;">7.24 - <b>7.30</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 50.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7240" title="FRITZ!Box Fon WLAN 7240">FRITZ!Box Fon WLAN 7240</a></b>
</td>
<td style="text-align:center;">5.29 - 6.06
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 40.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v2" title="FRITZ!Box Fon WLAN 7270 v2">FRITZ!Box Fon WLAN 7270 v2</a></b>
</td>
<td style="text-align:center;">5.29 - 6.06
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 40.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v3" title="FRITZ!Box Fon WLAN 7270 v3">FRITZ!Box Fon WLAN 7270 v3</a></b>
</td>
<td style="text-align:center;">5.29 - 6.06
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 40.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7272" title="FRITZ!Box 7272">FRITZ!Box 7272</a></b>
</td>
<td style="text-align:center;">5.55 - 6.88
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">33.6k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7312" title="FRITZ!Box 7312">FRITZ!Box 7312</a></b>
</td>
<td style="text-align:center;">5.29
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 40.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7320" title="FRITZ!Box Fon WLAN 7320">FRITZ!Box Fon WLAN 7320</a></b>
</td>
<td style="text-align:center;">5.29 - 6.34
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330" title="FRITZ!Box 7330">FRITZ!Box 7330</a></b>
</td>
<td style="text-align:center;">5.29 - 6.55
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330_SL" title="FRITZ!Box 7330 SL">FRITZ!Box 7330 SL</a></b>
</td>
<td style="text-align:center;">5.29 - 6.55
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7340" title="FRITZ!Box Fon WLAN 7340">FRITZ!Box Fon WLAN 7340</a></b>
</td>
<td style="text-align:center;">5.51 - 6.25
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">10.6k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_SL" title="FRITZ!Box Fon WLAN 7360 SL">FRITZ!Box Fon WLAN 7360 SL</a></b>
</td>
<td style="text-align:center;">5.29 - 6.34
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v1" title="FRITZ!Box Fon WLAN 7360 v1">FRITZ!Box Fon WLAN 7360 v1</a></b>
</td>
<td style="text-align:center;">5.29 - 6.35
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v2" title="FRITZ!Box Fon WLAN 7360 v2">FRITZ!Box Fon WLAN 7360 v2</a></b>
</td>
<td style="text-align:center;">5.29 - 6.87
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b>
</td>
<td style="text-align:center;">5.53 - <b>7.13</b>
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">14.8k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7369" title="FRITZ!Box 7369">FRITZ!Box 7369</a></b>
</td>
<td style="text-align:center;">6.30 - 6.32
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7390" title="FRITZ!Box Fon WLAN 7390">FRITZ!Box Fon WLAN 7390</a></b>
</td>
<td style="text-align:center;">5.27 - 6.87
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">10.6k - 48.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b>
</td>
<td style="text-align:center;">6.26 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.2k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">5.57 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">33.6k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;"><b>7.30</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7520" title="FRITZ!Box 7520">FRITZ!Box 7520</a></b>
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.8k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">6.93 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.4k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7560" title="FRITZ!Box 7560">FRITZ!Box 7560</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.6k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.6k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7581" title="FRITZ!Box 7581">FRITZ!Box 7581</a></b>
</td>
<td style="text-align:center;">6.54 - <b>7.16</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 48.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7582" title="FRITZ!Box 7582">FRITZ!Box 7582</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.16</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 48.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b>
</td>
<td style="text-align:center;">7.01 - <b>7.31</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.8k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.31</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.4k - 49.5k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">47.0k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.39</b>
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">49.4k - 50.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_540E" title="FRITZ!Powerline 540E">FRITZ!Powerline 540E</a></b>
</td>
<td style="text-align:center;">6.50
</td>
<td>/usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">46.2k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Powerline_546E" title="FRITZ!Powerline 546E">FRITZ!Powerline 546E</a></b>
</td>
<td style="text-align:center;">5.50 - <b>7.14</b>
</td>
<td>/usr/www/&lt;oem&gt;/mobile, /usr/www/&lt;oem&gt;/net
</td>
<td style="text-align:center;">10.6k - 48.9k
</td></tr><tr><th scope="row" colspan="4">59 models use this script
</th></tr></tbody></table><h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="home_auto_energy_view.lua#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="https://www.semantic-mediawiki.org/wiki/Help:%24smwgBrowseByApi">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="/wiki/Property:home_auto_energy_view.lua" title="Property:home auto energy view.lua">Property:home auto energy view.lua</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="https://boxmatrix.info/w/index.php?title=Property:home_auto_energy_view.lua&amp;oldid=40241">https://boxmatrix.info/w/index.php?title=Property:home_auto_energy_view.lua&amp;oldid=40241</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="/wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="/w/index.php?title=Category:Lua-Scripts&amp;action=edit&amp;redlink=1" class="new" title="Category:Lua-Scripts (page does not exist)">Lua-Scripts</a></li><li><a href="/w/index.php?title=Category:Webinterface&amp;action=edit&amp;redlink=1" class="new" title="Category:Webinterface (page does not exist)">Webinterface</a></li><li><a href="/w/index.php?title=Category:Webif-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Webif-Index (page does not exist)">Webif-Index</a></li><li><a href="/w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="/wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="/wiki/Property:home_auto_energy_view.lua">Property</a></li><li id="ca-talk" class="new"><a href="/w/index.php?title=Property_talk:home_auto_energy_view.lua&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="/w/index.php?title=Property:home_auto_energy_view.lua&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="/w/index.php?title=Property:home_auto_energy_view.lua&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="/w/index.php?title=Special:UserLogin&amp;returnto=Property%3Ahome+auto+energy+view.lua" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="/wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="/wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="/wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="/wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="/wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="/wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="/w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="/wiki/Special:WhatLinksHere/Property:home_auto_energy_view.lua" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="/wiki/Special:RecentChangesLinked/Property:home_auto_energy_view.lua" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="/wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="/w/index.php?title=Property:home_auto_energy_view.lua&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="/w/index.php?title=Property:home_auto_energy_view.lua&amp;oldid=40241" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="/w/index.php?title=Property:home_auto_energy_view.lua&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="/wiki/Special:Browse/:Property:home-5Fauto-5Fenergy-5Fview.lua" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="/wiki/IRC-Channels">IRC-Channels</a></li><li id="n-BoxMatrix-Bot"><a href="/wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="/wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="/wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="/wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="/wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="/wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="/wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="/wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="/wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="/wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="/wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="/wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="/wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="/wiki/Special:UserLogin">Admin log in</a></li><li id="n-Freetz-findings"><a href="/wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="/wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="https://creativecommons.org/licenses/by-sa/3.0/"><img src="/w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="//www.mediawiki.org/"><img src="/w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="https://www.semantic-mediawiki.org/wiki/Semantic_MediaWiki"><img src="/w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 4 September 2018, at 21:21.</li><li id="copyright">Content is available under <a href="/wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="/wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="/wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="/wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.193","walltime":"0.238","ppvisitednodes":{"value":4038,"limit":1000000},"ppgeneratednodes":{"value":6656,"limit":1000000},"postexpandincludesize":{"value":107993,"limit":4194304},"templateargumentsize":{"value":9274,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1549,"limit":5000000},"timingprofile":["100.00%  160.709      1 -total","100.00%  160.709      1 Template:LuaScript"," 99.22%  159.448      1 Template:Webif"," 27.79%   44.665     52 Template:dependency"," 26.62%   42.777     59 Template:webif_model","  3.88%    6.231      1 Template:Navi","  2.74%    4.399      1 Template:seo","  2.34%    3.754      2 Template:updated","  1.56%    2.515      1 Template:sb","  1.54%    2.476      1 Template:Navi-Sections"]},"cachereport":{"timestamp":"20220617221738","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":976});});</script></body></html>