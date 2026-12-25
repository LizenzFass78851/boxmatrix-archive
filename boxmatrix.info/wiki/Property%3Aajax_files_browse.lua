<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>ajax_files_browse.lua - Lua-Scripts - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:ajax_files_browse.lua","wgTitle":"ajax files browse.lua","wgCurRevisionId":40030,"wgRevisionId":40030,"wgArticleId":20095,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Lua-Scripts","Webinterface","Webif-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:ajax_files_browse.lua","wgRelevantArticleId":20095,"wgRequestId":"Yqz9jIBTntV5ECP2p5zsFgAAABY","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"wmodel":["FRITZ!Box WLAN 3270","FRITZ!Box WLAN 3270 v3","FRITZ!Box WLAN 3270 IT","FRITZ!Box 3272","FRITZ!Box WLAN 3370","FRITZ!Box 3390","FRITZ!Box 3490 (main)","FRITZ!Box 4020","FRITZ!Box 4040","FRITZ!Box 5490 (main)","FRITZ!Box 6340 Cable","FRITZ!Box 6360 Cable","FRITZ!Box 6430 Cable (arm)","FRITZ!Box 6430 Cable (atom)","FRITZ!Box 6490 Cable (arm)","FRITZ!Box 6490 Cable (atom)","FRITZ!Box 6590 Cable (arm)","FRITZ!Box 6590 Cable (atom)","FRITZ!Box 6810 LTE","FRITZ!Box 6840 LTE","FRITZ!Box 6842 LTE","FRITZ!Box 6890 LTE","FRITZ!Box 6890 LTE v1","FRITZ!Box 6890 LTE v2","FRITZ!Box Fon WLAN 7240","FRITZ!Box Fon WLAN 7270 v2","FRITZ!Box Fon WLAN 7270 v3","FRITZ!Box 7272","FRITZ!Box 7312","FRITZ!Box Fon WLAN 7320","FRITZ!Box 7330","FRITZ!Box 7330 SL","FRITZ!Box Fon WLAN 7340","FRITZ!Box Fon WLAN 7360 SL","FRITZ!Box Fon WLAN 7360 v1","FRITZ!Box Fon WLAN 7360 v2","FRITZ!Box 7362 SL","FRITZ!Box 7369","FRITZ!Box Fon WLAN 7390","FRITZ!Box 7430","FRITZ!Box 7490 (main)","FRITZ!Box 7530","FRITZ!Box 7560","FRITZ!Box Fon WLAN 7570 vDSL","FRITZ!Box 7580","FRITZ!Box 7581","FRITZ!Box 7582","FRITZ!Box 7590"],"path":["/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.myfritz/\u003Coem\u003E, /usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E","/usr/www.nas/\u003Coem\u003E"],"size":["1.4k - 3.9k","1.4k - 3.9k","2.1k - 3.9k","1.9k - 3.9k","1.3k - 3.9k","1.9k - 3.8k","3.7k - 3.9k","3.8k - 3.9k","3.9k","3.8k - 3.9k","2.6k","1.3k - 3.9k","3.9k","3.9k","3.8k - 3.9k","3.8k - 3.9k","3.9k","3.9k","2.1k - 2.7k","1.9k - 3.9k","1.9k - 3.8k","3.9k","3.9k","3.9k","1.4k - 4.0k","1.4k - 4.0k","1.4k - 4.0k","1.9k - 3.9k","2.1k - 2.6k","1.4k - 4.0k","1.9k - 3.9k","1.9k - 3.9k","1.4k - 3.8k","1.9k - 3.9k","1.9k - 3.9k","1.9k - 3.9k","1.9k - 3.9k","3.8k","1.4k - 4.0k","3.8k - 3.9k","1.9k - 3.9k","3.9k","3.9k","1.4k","3.9k","3.9k","3.9k","3.9k"],"firmw":["4.86 - 5.54","4.86 - 5.54","5.23 - 5.52","5.50 - 6.88","5.01 - 6.55","5.50 - 6.55","6.20 - 6.83","6.27 - 6.83","6.50 - 6.98","6.51 - 6.84","5.24","4.86 - 6.51","6.84 - 6.85","6.84 - 6.87","6.20 - 6.85","6.20 - 6.87","6.83 - 6.110","6.83 - 6.110","5.27 - 5.56","5.07 - 6.87","5.50 - 6.34","6.84 - 6.87","6.84 - 6.87","6.84 - 6.87","4.85 - 6.06","4.85 - 6.06","4.85 - 6.06","5.55 - 6.88","5.23 - 5.51","4.85 - 6.34","5.06 - 6.55","5.08 - 6.55","4.85 - 6.25","5.04 - 6.34","5.06 - 6.35","5.22 - 6.87","5.53 - 6.98","6.30 - 6.32","4.85 - 6.87","6.26 - 6.98","5.57 - 6.98","6.93","6.51 - 6.98","4.90 - 4.92","6.51 - 6.98","6.54 - 6.85","6.83","6.83 - 6.98"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@1f5fan8",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="/w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="description" content="ajax_files_browse.lua - TODO - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="https://boxmatrix.info"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:ajax files browse.lua" href="/w/index.php?title=Special:ExportRDF/Property:ajax_files_browse.lua&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="/w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="https://boxmatrix.info/w/api.php?action=rsd"/>
<link rel="license" href="/wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="/w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_ajax_files_browse_lua rootpage-Property_ajax_files_browse_lua skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="/wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="/wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="/wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 22:02, 17 June 2022" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:ajax files browse.lua</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; ajax_files_browse.lua</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="https://boxmatrix.info/wiki/BoxMatrix">BoxMatrix</a>   -   <a href="/wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=de&amp;ie=UTF-8&amp;sl=en&amp;tl=de&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">de</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=es&amp;ie=UTF-8&amp;sl=en&amp;tl=es&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">es</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=fr&amp;ie=UTF-8&amp;sl=en&amp;tl=fr&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">fr</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=it&amp;ie=UTF-8&amp;sl=en&amp;tl=it&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">it</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=nl&amp;ie=UTF-8&amp;sl=en&amp;tl=nl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">nl</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=pl&amp;ie=UTF-8&amp;sl=en&amp;tl=pl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Aajax_files_browse.lua&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">pl</a></span></span>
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
<p id="wikiseo551a"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Lua-Script:</b></td>
<td style="border-color:#F0F5FF;"><b>ajax_files_browse.lua</b>    -   type Script</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22+wiki" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22&amp;domains=svn.freetz.org%3Bfreetz.org&amp;sitesearch=freetz.org" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22&amp;domains=www.ip-phone-forum.de%3Bwiki.ip-phone-forum.de&amp;sitesearch=www.ip-phone-forum.de" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22&amp;domains=www.wehavemorefun.de&amp;sitesearch=www.wehavemorefun.de" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22&amp;domains=avm.de&amp;sitesearch=avm.de" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22ajax_files_browse.lua%22" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="/wiki/Webinterface" title="Webinterface">Webinterface</a> &gt;&gt; <a href="/wiki/Lua-Scripts" title="Lua-Scripts">Lua-Scripts</a>   -   <a href="/w/index.php?title=Property:Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;<br>Lab+Rel: /usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 1.3k - 4.0k   -   Firmware: 4.85 - 6.110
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
</th></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:filelinks" title="Property:filelinks">filelinks</a></b>
</td>
<td style="text-align:center;">38
</td>
<td style="text-align:center;">6.10 - 6.110
</td>
<td><a href="/w/index.php?title=MyFRITZ!&amp;action=edit&amp;redlink=1" class="new" title="MyFRITZ! (page does not exist)">MyFRITZ!</a> <a href="/w/index.php?title=NAS&amp;action=edit&amp;redlink=1" class="new" title="NAS (page does not exist)">NAS</a> links
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:storageusers" title="Property:storageusers">storageusers</a></b>
</td>
<td style="text-align:center;">20
</td>
<td style="text-align:center;">5.09 - 5.27
</td>
<td>User permissions to access storage
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Accesses
</td>
<td style="text-align:center;">uimod
</td>
<td><b><a href="/wiki/Property:webdavclient" title="Property:webdavclient">webdavclient</a></b>
</td>
<td style="text-align:center;">38
</td>
<td style="text-align:center;">6.10 - 6.110
</td>
<td><a href="/w/index.php?title=WebDAV&amp;action=edit&amp;redlink=1" class="new" title="WebDAV (page does not exist)">WebDAV</a> <a href="/w/index.php?title=Online-Storage&amp;action=edit&amp;redlink=1" class="new" title="Online-Storage (page does not exist)">Online-Storage</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="/wiki/Property:libwebusb.so" title="Property:libwebusb.so">libwebusb.so</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td><a href="/w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a> for maintaining the <a href="/w/index.php?title=NAS&amp;action=edit&amp;redlink=1" class="new" title="NAS (page does not exist)">NAS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:call_webusb.lua" title="Property:call webusb.lua">call_webusb.lua</a></b>
</td>
<td style="text-align:center;">26
</td>
<td style="text-align:center;">5.01 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:check_sid.lua" title="Property:check sid.lua">check_sid.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">4.85 - 5.27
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
<td style="text-align:center;">27
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:cr_error.lua" title="Property:cr error.lua">cr_error.lua</a></b>
</td>
<td style="text-align:center;">26
</td>
<td style="text-align:center;">5.04 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:documents_browse.lua" title="Property:documents browse.lua">documents_browse.lua</a></b>
</td>
<td style="text-align:center;">10
</td>
<td style="text-align:center;">5.01 - 5.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:files_browse.lua" title="Property:files browse.lua">files_browse.lua</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">4.85 - 6.07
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
<td style="text-align:center;">27
</td>
<td style="text-align:center;">5.09 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:get_param_line.lua" title="Property:get param line.lua">get_param_line.lua</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:info_init.lua" title="Property:info init.lua">info_init.lua</a></b>
</td>
<td style="text-align:center;">26
</td>
<td style="text-align:center;">5.09 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:movies_browse.lua" title="Property:movies browse.lua">movies_browse.lua</a></b>
</td>
<td style="text-align:center;">10
</td>
<td style="text-align:center;">5.01 - 5.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:music_browse.lua" title="Property:music browse.lua">music_browse.lua</a></b>
</td>
<td style="text-align:center;">10
</td>
<td style="text-align:center;">5.01 - 5.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:nas_href.lua" title="Property:nas href.lua">nas_href.lua</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">4.85 - 5.27
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:nas_init.lua" title="Property:nas init.lua">nas_init.lua</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">4.85 - 6.64
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:overview_browse.lua" title="Property:overview browse.lua">overview_browse.lua</a></b>
</td>
<td style="text-align:center;">10
</td>
<td style="text-align:center;">5.01 - 5.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:pictures_browse.lua" title="Property:pictures browse.lua">pictures_browse.lua</a></b>
</td>
<td style="text-align:center;">10
</td>
<td style="text-align:center;">5.01 - 5.06
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:search_browse.lua" title="Property:search browse.lua">search_browse.lua</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">5.01
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Requires
</td>
<td style="text-align:center;">lua
</td>
<td><b><a href="/wiki/Property:store.lua" title="Property:store.lua">store.lua</a></b>
</td>
<td style="text-align:center;">20
</td>
<td style="text-align:center;">5.04 - 5.52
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
<td style="text-align:center;">27
</td>
<td style="text-align:center;">4.85 - 5.57
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext2
</td>
<td><b><a href="/wiki/Property:ntext_230" title="Property:ntext 230">ntext_230</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">5.09
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Text from
</td>
<td style="text-align:center;">htext2
</td>
<td><b><a href="/wiki/Property:ntext_8948" title="Property:ntext 8948">ntext_8948</a></b>
</td>
<td style="text-align:center;">23
</td>
<td style="text-align:center;">5.01 - 6.07
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><th scope="row" colspan="7">24 dependencies for this script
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
</th></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270" title="FRITZ!Box WLAN 3270">FRITZ!Box WLAN 3270</a></b>
</td>
<td style="text-align:center;">4.86 - 5.54
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270_v3" title="FRITZ!Box WLAN 3270 v3">FRITZ!Box WLAN 3270 v3</a></b>
</td>
<td style="text-align:center;">4.86 - 5.54
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3270_IT" title="FRITZ!Box WLAN 3270 IT">FRITZ!Box WLAN 3270 IT</a></b>
</td>
<td style="text-align:center;">5.23 - 5.52
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">2.1k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3272" title="FRITZ!Box 3272">FRITZ!Box 3272</a></b>
</td>
<td style="text-align:center;">5.50 - 6.88
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_WLAN_3370" title="FRITZ!Box WLAN 3370">FRITZ!Box WLAN 3370</a></b>
</td>
<td style="text-align:center;">5.01 - 6.55
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.3k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3390" title="FRITZ!Box 3390">FRITZ!Box 3390</a></b>
</td>
<td style="text-align:center;">5.50 - 6.55
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;">6.20 - 6.83
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.7k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_4020" title="FRITZ!Box 4020">FRITZ!Box 4020</a></b>
</td>
<td style="text-align:center;">6.27 - 6.83
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_4040" title="FRITZ!Box 4040">FRITZ!Box 4040</a></b>
</td>
<td style="text-align:center;">6.50 - 6.98
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">6.51 - 6.84
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6340_Cable" title="FRITZ!Box 6340 Cable">FRITZ!Box 6340 Cable</a></b>
</td>
<td style="text-align:center;">5.24
</td>
<td>/usr/www.myfritz/&lt;oem&gt;
</td>
<td style="text-align:center;">2.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6360_Cable" title="FRITZ!Box 6360 Cable">FRITZ!Box 6360 Cable</a></b>
</td>
<td style="text-align:center;">4.86 - 6.51
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.3k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.84 - 6.85
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.84 - 6.87
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.20 - 6.85
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.20 - 6.87
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.83 - 6.110
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - 6.110
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6810_LTE" title="FRITZ!Box 6810 LTE">FRITZ!Box 6810 LTE</a></b>
</td>
<td style="text-align:center;">5.27 - 5.56
</td>
<td>/usr/www.myfritz/&lt;oem&gt;
</td>
<td style="text-align:center;">2.1k - 2.7k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6840_LTE" title="FRITZ!Box 6840 LTE">FRITZ!Box 6840 LTE</a></b>
</td>
<td style="text-align:center;">5.07 - 6.87
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6842_LTE" title="FRITZ!Box 6842 LTE">FRITZ!Box 6842 LTE</a></b>
</td>
<td style="text-align:center;">5.50 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b>
</td>
<td style="text-align:center;">6.84 - 6.87
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b>
</td>
<td style="text-align:center;">6.84 - 6.87
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b>
</td>
<td style="text-align:center;">6.84 - 6.87
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7240" title="FRITZ!Box Fon WLAN 7240">FRITZ!Box Fon WLAN 7240</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 4.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v2" title="FRITZ!Box Fon WLAN 7270 v2">FRITZ!Box Fon WLAN 7270 v2</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 4.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7270_v3" title="FRITZ!Box Fon WLAN 7270 v3">FRITZ!Box Fon WLAN 7270 v3</a></b>
</td>
<td style="text-align:center;">4.85 - 6.06
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 4.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7272" title="FRITZ!Box 7272">FRITZ!Box 7272</a></b>
</td>
<td style="text-align:center;">5.55 - 6.88
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7312" title="FRITZ!Box 7312">FRITZ!Box 7312</a></b>
</td>
<td style="text-align:center;">5.23 - 5.51
</td>
<td>/usr/www.myfritz/&lt;oem&gt;
</td>
<td style="text-align:center;">2.1k - 2.6k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7320" title="FRITZ!Box Fon WLAN 7320">FRITZ!Box Fon WLAN 7320</a></b>
</td>
<td style="text-align:center;">4.85 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 4.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330" title="FRITZ!Box 7330">FRITZ!Box 7330</a></b>
</td>
<td style="text-align:center;">5.06 - 6.55
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7330_SL" title="FRITZ!Box 7330 SL">FRITZ!Box 7330 SL</a></b>
</td>
<td style="text-align:center;">5.08 - 6.55
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7340" title="FRITZ!Box Fon WLAN 7340">FRITZ!Box Fon WLAN 7340</a></b>
</td>
<td style="text-align:center;">4.85 - 6.25
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 3.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_SL" title="FRITZ!Box Fon WLAN 7360 SL">FRITZ!Box Fon WLAN 7360 SL</a></b>
</td>
<td style="text-align:center;">5.04 - 6.34
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v1" title="FRITZ!Box Fon WLAN 7360 v1">FRITZ!Box Fon WLAN 7360 v1</a></b>
</td>
<td style="text-align:center;">5.06 - 6.35
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7360_v2" title="FRITZ!Box Fon WLAN 7360 v2">FRITZ!Box Fon WLAN 7360 v2</a></b>
</td>
<td style="text-align:center;">5.22 - 6.87
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b>
</td>
<td style="text-align:center;">5.53 - 6.98
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7369" title="FRITZ!Box 7369">FRITZ!Box 7369</a></b>
</td>
<td style="text-align:center;">6.30 - 6.32
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7390" title="FRITZ!Box Fon WLAN 7390">FRITZ!Box Fon WLAN 7390</a></b>
</td>
<td style="text-align:center;">4.85 - 6.87
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k - 4.0k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b>
</td>
<td style="text-align:center;">6.26 - 6.98
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.8k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">5.57 - 6.98
</td>
<td>/usr/www.myfritz/&lt;oem&gt;, /usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.9k - 3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">6.93
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7560" title="FRITZ!Box 7560">FRITZ!Box 7560</a></b>
</td>
<td style="text-align:center;">6.51 - 6.98
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_Fon_WLAN_7570_vDSL" title="FRITZ!Box Fon WLAN 7570 vDSL">FRITZ!Box Fon WLAN 7570 vDSL</a></b>
</td>
<td style="text-align:center;">4.90 - 4.92
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">1.4k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b>
</td>
<td style="text-align:center;">6.51 - 6.98
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7581" title="FRITZ!Box 7581">FRITZ!Box 7581</a></b>
</td>
<td style="text-align:center;">6.54 - 6.85
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7582" title="FRITZ!Box 7582">FRITZ!Box 7582</a></b>
</td>
<td style="text-align:center;">6.83
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b>
</td>
<td style="text-align:center;">6.83 - 6.98
</td>
<td>/usr/www.nas/&lt;oem&gt;
</td>
<td style="text-align:center;">3.9k
</td></tr><tr><th scope="row" colspan="4">48 models use this script
</th></tr></tbody></table><h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="ajax_files_browse.lua#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="https://www.semantic-mediawiki.org/wiki/Help:%24smwgBrowseByApi">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="/wiki/Property:ajax_files_browse.lua" title="Property:ajax files browse.lua">Property:ajax files browse.lua</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="https://boxmatrix.info/w/index.php?title=Property:ajax_files_browse.lua&amp;oldid=40030">https://boxmatrix.info/w/index.php?title=Property:ajax_files_browse.lua&amp;oldid=40030</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="/wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="/w/index.php?title=Category:Lua-Scripts&amp;action=edit&amp;redlink=1" class="new" title="Category:Lua-Scripts (page does not exist)">Lua-Scripts</a></li><li><a href="/w/index.php?title=Category:Webinterface&amp;action=edit&amp;redlink=1" class="new" title="Category:Webinterface (page does not exist)">Webinterface</a></li><li><a href="/w/index.php?title=Category:Webif-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Webif-Index (page does not exist)">Webif-Index</a></li><li><a href="/w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="/wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="/wiki/Property:ajax_files_browse.lua">Property</a></li><li id="ca-talk" class="new"><a href="/w/index.php?title=Property_talk:ajax_files_browse.lua&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="/w/index.php?title=Property:ajax_files_browse.lua&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="/w/index.php?title=Property:ajax_files_browse.lua&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="/w/index.php?title=Special:UserLogin&amp;returnto=Property%3Aajax+files+browse.lua" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="/wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="/wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="/wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="/wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="/wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="/wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="/w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="/wiki/Special:WhatLinksHere/Property:ajax_files_browse.lua" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="/wiki/Special:RecentChangesLinked/Property:ajax_files_browse.lua" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="/wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="/w/index.php?title=Property:ajax_files_browse.lua&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="/w/index.php?title=Property:ajax_files_browse.lua&amp;oldid=40030" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="/w/index.php?title=Property:ajax_files_browse.lua&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="/wiki/Special:Browse/:Property:ajax-5Ffiles-5Fbrowse.lua" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="/wiki/IRC-Channels">IRC-Channels</a></li><li id="n-BoxMatrix-Bot"><a href="/wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="/wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="/wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="/wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="/wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="/wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="/wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="/wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="/wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="/wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="/wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="/wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="/wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="/wiki/Special:UserLogin">Admin log in</a></li><li id="n-Freetz-findings"><a href="/wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="/wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="https://creativecommons.org/licenses/by-sa/3.0/"><img src="/w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="//www.mediawiki.org/"><img src="/w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="https://www.semantic-mediawiki.org/wiki/Semantic_MediaWiki"><img src="/w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 4 September 2018, at 21:18.</li><li id="copyright">Content is available under <a href="/wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="/wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="/wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="/wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.143","walltime":"0.549","ppvisitednodes":{"value":2746,"limit":1000000},"ppgeneratednodes":{"value":4892,"limit":1000000},"postexpandincludesize":{"value":74277,"limit":4194304},"templateargumentsize":{"value":6304,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1525,"limit":5000000},"timingprofile":["100.00%  319.013      1 -total","100.00%  319.013      1 Template:LuaScript"," 98.97%  315.712      1 Template:Webif"," 52.53%  167.570     48 Template:webif_model"," 17.88%   57.052     24 Template:dependency","  3.97%   12.680      1 Template:seo","  3.65%   11.657      2 Template:updated","  2.71%    8.649      1 Template:Navi","  2.23%    7.118      1 Template:sb","  1.49%    4.757      1 Template:check_collisions"]},"cachereport":{"timestamp":"20220617221749","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1546});});</script></body></html>