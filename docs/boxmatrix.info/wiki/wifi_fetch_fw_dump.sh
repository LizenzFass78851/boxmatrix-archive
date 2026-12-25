<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>wifi_fetch_fw_dump.sh - AVM-Commands - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:wifi_fetch_fw_dump.sh","wgTitle":"wifi fetch fw dump.sh","wgCurRevisionId":135192,"wgRevisionId":135192,"wgArticleId":38039,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["AVM-Commands","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:wifi_fetch_fw_dump.sh","wgRelevantArticleId":38039,"wgRequestId":"aWXax1e1TAUaW94xLT3XCwAAAAg","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"wgRedirectedFrom":"wifi_fetch_fw_dump.sh","srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":[],"wgPageFormsEDSettings":null,"wgAmericanDates":false,"wgInternalRedirectTargetUrl":"/wiki/Property:wifi_fetch_fw_dump.sh"});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@01be4yh",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["mediawiki.action.view.redirect","ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="/w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="/w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="/w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="description" content="wifi_fetch_fw_dump.sh - Inter-CPU WLAN firmware fetcher script for x490 models. - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="https://boxmatrix.info"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:wifi fetch fw dump.sh" href="/w/index.php?title=Special:ExportRDF/Property:wifi_fetch_fw_dump.sh&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="/favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="/w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="https://boxmatrix.info/w/api.php?action=rsd"/>
<link rel="license" href="/wiki/Project:Copyrights"/>
<link rel="canonical" href="https://boxmatrix.info/wiki/Property:wifi_fetch_fw_dump.sh"/>
<!--[if lt IE 9]><script src="/w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_wifi_fetch_fw_dump_sh rootpage-Property_wifi_fetch_fw_dump_sh skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="/wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="/wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="/wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 05:40, 13 January 2026" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:wifi fetch fw dump.sh</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"><span class="mw-redirectedfrom">(Redirected from <a href="/w/index.php?title=wifi_fetch_fw_dump.sh&amp;redirect=no" class="mw-redirect" title="wifi fetch fw dump.sh">wifi fetch fw dump.sh</a>)</span></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="/wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="/wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; wifi_fetch_fw_dump.sh</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="https://boxmatrix.info/wiki/BoxMatrix">BoxMatrix</a>   -   <a href="/wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=de&amp;ie=UTF-8&amp;sl=en&amp;tl=de&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">de</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=es&amp;ie=UTF-8&amp;sl=en&amp;tl=es&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">es</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=fr&amp;ie=UTF-8&amp;sl=en&amp;tl=fr&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">fr</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=it&amp;ie=UTF-8&amp;sl=en&amp;tl=it&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">it</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=nl&amp;ie=UTF-8&amp;sl=en&amp;tl=nl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">nl</a> <a rel="nofollow" class="external text" href="http://translate.googleusercontent.com/translate_c?hl=pl&amp;ie=UTF-8&amp;sl=en&amp;tl=pl&amp;u=https%3A%2F%2Fboxmatrix.info%2Fwiki%2FProperty%3Awifi_fetch_fw_dump.sh&amp;prev=_t&amp;rurl=translate.google.com" target="_blank">pl</a></span></span>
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
<td align="left"><b><a href="/wiki/Shell-Commands" title="Shell-Commands">Commands</a></b>
</td>
<td align="left"><a href="/wiki/System" title="System">System</a>
</td>
<td align="left"><a href="/wiki/Webinterface" title="Webinterface">Webif</a>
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
<td align="right"><a href="/wiki/Media" title="Media">Media</a>
</td></tr></tbody></table><hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F1FFF7;"><tbody><tr><td><a href="/wiki/Startup-Scripts" title="Startup-Scripts">Startup-Scr</a>
</td>
<td align="left"><a href="/wiki/Hotplug-Scripts" title="Hotplug-Scripts">Hotplug-Scr</a>
</td>
<td align="left"><a href="/wiki/BusyBox-Commands" title="BusyBox-Commands">BusyBox-Cmds</a>
</td>
<td align="left"><a href="/wiki/Bash-Commands" title="Bash-Commands">Bash-Cmds</a>
</td>
<td align="left"><b><a href="/wiki/AVM-Commands" title="AVM-Commands">AVM-Cmds</a></b>
</td>
<td align="left"><a href="/wiki/Chipset-Commands" title="Chipset-Commands">Chipset-Cmds</a>
</td>
<td align="left"><a href="/wiki/Linux-Commands" title="Linux-Commands">Linux-Cmds</a>
</td>
<td align="left"><a href="/wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libs</a>
</td>
<td align="left"><a href="/wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Mods</a>
</td>
<td align="right"><a href="/wiki/Commands-Research" title="Commands-Research">Research</a>
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="AVM-Command">AVM-Command</span></h2>
<p id="wikiseo1f26"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>wifi_fetch_fw_dump.sh</b>    -   type Exec</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22+wiki" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22&amp;domains=svn.freetz.org%3Bfreetz.org&amp;sitesearch=freetz.org" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22&amp;domains=www.ip-phone-forum.de%3Bwiki.ip-phone-forum.de&amp;sitesearch=www.ip-phone-forum.de" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22&amp;domains=www.wehavemorefun.de&amp;sitesearch=www.wehavemorefun.de" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22&amp;domains=avm.de&amp;sitesearch=avm.de" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="http://www.google.com/search?q=%22wifi_fetch_fw_dump.sh%22" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="/wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="/wiki/AVM-Commands" title="AVM-Commands">AVM-Commands</a>   -   <a href="/w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /sbin<br>Lab+Rel: /sbin
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 867   -   Firmware: 7.24 - <b>7.30</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="/wiki/Inter-CPU" title="Inter-CPU">Inter-CPU</a> WLAN firmware fetcher script for x490 models.
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p><b>wifi_fetch_fw_dump.sh</b> is an <a href="/wiki/Inter-CPU" title="Inter-CPU">Inter-CPU</a> WLAN firmware fetcher script for x490 models.
</p><p>It is called by <a href="/wiki/liboffload_X490.so" class="mw-redirect" title="liboffload X490.so">liboffload_X490.so</a> which is used by <a href="/wiki/wland" title="wland">wland</a> on the <a href="/wiki/VR9" class="mw-redirect" title="VR9">VR9</a> side of the <a href="/wiki/3490" class="mw-redirect" title="3490">3490</a>, <a href="/wiki/5490" class="mw-redirect" title="5490">5490</a>, <a href="/wiki/5491" class="mw-redirect" title="5491">5491</a> and <a href="/wiki/7490" class="mw-redirect" title="7490">7490</a> models.
</p><p>These models split the <a href="/w/index.php?title=WLAN&amp;action=edit&amp;redlink=1" class="new" title="WLAN (page does not exist)">WLAN</a> drivers over 2 <a href="/w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a> instances. <a href="/wiki/wland" title="wland">wland</a> on the <a href="/wiki/VR9" class="mw-redirect" title="VR9">VR9</a> and <a href="/wiki/wland_hal_remoted" title="wland hal remoted">wland_hal_remoted</a> on the <a href="/wiki/Scorpion" class="mw-redirect" title="Scorpion">Scorpion</a> side.
</p><p>This script does not require any arguments or a help function.
</p><p>Here a simplified list of what it does on a <a href="/wiki/7490" class="mw-redirect" title="7490">7490</a> fw 7.29:
</p><p>The <a href="/wiki/wasp" class="mw-redirect" title="wasp">wasp</a> interface is the link on the <a href="/wiki/VR9" class="mw-redirect" title="VR9">VR9</a> side.
</p>
<pre><a href="/wiki/log_server" title="log server">log_server</a> -b1024 -t5 -i <a href="/wiki/wasp" class="mw-redirect" title="wasp">wasp</a> 4221 <a href="/w/index.php?title=fw-core.b64.tmp&amp;action=edit&amp;redlink=1" class="new" title="fw-core.b64.tmp (page does not exist)">fw-core.b64.tmp</a> &amp;

<a href="/wiki/mkfifo" class="mw-redirect" title="mkfifo">mkfifo</a> <a href="/wiki/rcmd_scrpn" class="mw-redirect" title="rcmd scrpn">rcmd_scrpn</a>
<a href="/wiki/log_sink" title="log sink">log_sink</a> -s fe80::2de:adff:febe:efca -i <a href="/wiki/wasp" class="mw-redirect" title="wasp">wasp</a> <a href="/wiki/rcmd_scrpn" class="mw-redirect" title="rcmd scrpn">rcmd_scrpn</a> fe80::b8db:adff:fec0:ffee 4220 &amp;

<a href="/wiki/echo" title="echo">echo</a> "fw_dump" &gt; <a href="/wiki/rcmd_scrpn" class="mw-redirect" title="rcmd scrpn">rcmd_scrpn</a>
<a href="/wiki/sleep" title="sleep">sleep</a> 10

<a href="/wiki/if" title="if">if</a> [ `<a href="/wiki/base64" title="base64">base64</a> -d &lt; <a href="/w/index.php?title=fw-core.b64.tmp&amp;action=edit&amp;redlink=1" class="new" title="fw-core.b64.tmp (page does not exist)">fw-core.b64.tmp</a> | <a href="/wiki/gunzip" class="mw-redirect" title="gunzip">gunzip</a> -c | <a href="/wiki/wc" class="mw-redirect" title="wc">wc</a> -c` -eq 327680 ]; <a href="/wiki/then" class="mw-redirect" title="then">then</a>
    <a href="/wiki/mv" class="mw-redirect" title="mv">mv</a> <a href="/w/index.php?title=fw-core.b64.tmp&amp;action=edit&amp;redlink=1" class="new" title="fw-core.b64.tmp (page does not exist)">fw-core.b64.tmp</a> <a href="/w/index.php?title=fw-core.b64&amp;action=edit&amp;redlink=1" class="new" title="fw-core.b64 (page does not exist)">fw-core.b64</a>
<a href="/wiki/fi" class="mw-redirect" title="fi">fi</a>

<a href="/wiki/kill" title="kill">kill</a> -SIGUSR1 &lt;sink_pid&gt;
<a href="/wiki/kill" title="kill">kill</a> -SIGUSR1 &lt;server_pid&gt;  
</pre>
<h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this command. Last update: 2026-01-12 07:22 GMT.<br>
A <code>*</code> in the <code>Mod</code> column marks info from <a href="/wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a>, which will always stay incomplete.<br></p>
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
</th></tr><tr><th scope="row" colspan="7">0 dependencies for this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this command for each model. Last update: 2026-01-12 05:33 GMT.<br><b>Showing all models using this command.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom/rtl)</code> label in the <code>Model</code> column shows which <a href="/w/index.php?title=CPU&amp;action=edit&amp;redlink=1" class="new" title="CPU (page does not exist)">CPU</a> is meant for <a href="/wiki/Multi-Linux" class="mw-redirect" title="Multi-Linux">Multi-Linux</a> models.<br>
Note that this list is merged from <b><a href="/wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="/wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="/wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="/wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/sbin
</td>
<td style="text-align:center;">867
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">7.27 - <b>7.29</b>
</td>
<td>/sbin
</td>
<td style="text-align:center;">867
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;">7.27 - <b>7.29</b>
</td>
<td>/sbin
</td>
<td style="text-align:center;">867
</td></tr><tr><td><b><a href="/wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">7.24 - <b>7.29</b>
</td>
<td>/sbin
</td>
<td style="text-align:center;">867
</td></tr><tr><th scope="row" colspan="4">4 models use this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this command. Last update: 2026-01-12 07:22 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><th scope="row" colspan="2">0 symbols for this command
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="wifi_fetch_fw_dump.sh#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="https://www.semantic-mediawiki.org/wiki/Help:%24smwgBrowseByApi">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="/wiki/Property:wifi_fetch_fw_dump.sh" title="Property:wifi fetch fw dump.sh">Property:wifi fetch fw dump.sh</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>w</h3>
<ul><li><a href="/wiki/wifi_fetch_fw_dump.sh" class="mw-redirect" title="wifi fetch fw dump.sh">wifi fetch fw dump.sh</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="https://boxmatrix.info/w/index.php?title=Property:wifi_fetch_fw_dump.sh&amp;oldid=135192">https://boxmatrix.info/w/index.php?title=Property:wifi_fetch_fw_dump.sh&amp;oldid=135192</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="/wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="/w/index.php?title=Category:AVM-Commands&amp;action=edit&amp;redlink=1" class="new" title="Category:AVM-Commands (page does not exist)">AVM-Commands</a></li><li><a href="/wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="/w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="/w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="/wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="/wiki/Property:wifi_fetch_fw_dump.sh">Property</a></li><li id="ca-talk" class="new"><a href="/w/index.php?title=Property_talk:wifi_fetch_fw_dump.sh&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="/w/index.php?title=Property:wifi_fetch_fw_dump.sh&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="/w/index.php?title=Property:wifi_fetch_fw_dump.sh&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="/w/index.php?title=Special:UserLogin&amp;returnto=Property%3Awifi+fetch+fw+dump.sh" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="/wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="/wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-What-happened.3F"><a href="/wiki/Project:What_happened">What happened?</a></li><li id="n-Wiki-changes-blog"><a href="/wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="/wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="/wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-Random-property"><a href="/wiki/Special:Random/Property">Random property</a></li><li id="n-Random-image"><a href="/wiki/Special:Random/Image">Random image</a></li><li id="n-RSS-feeds"><a href="/wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="/w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="/wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="/wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="/wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="/wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="/wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="/wiki/Project:About">About BoxMatrix</a></li><li id="n-Accessibility"><a href="/wiki/Project:Accessibility">Accessibility</a></li><li id="n-Export-content"><a href="/wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="/wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="/wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="/wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="/wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="/wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="/wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="/wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="/wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="/wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="/wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="/wiki/Special:UserLogin">Admin log in</a></li><li id="n-Upload-file"><a href="/wiki/Special:Upload">Upload file</a></li><li id="n-AVM-wishlist"><a href="/wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="/wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="/wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="https://creativecommons.org/licenses/by-sa/3.0/"><img src="/w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="//www.mediawiki.org/"><img src="/w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="https://www.semantic-mediawiki.org/wiki/Semantic_MediaWiki"><img src="/w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 27 October 2022, at 12:46.</li><li id="copyright">Content is available under <a href="/wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="/wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="/wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="/wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0},"limitreport":{"cputime":"0.065","walltime":"0.088","ppvisitednodes":{"value":595,"limit":1000000},"ppgeneratednodes":{"value":2562,"limit":1000000},"postexpandincludesize":{"value":28162,"limit":4194304},"templateargumentsize":{"value":4288,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1531,"limit":5000000},"timingprofile":["100.00%   62.397      1 -total","100.00%   62.397      1 Template:AVMCommand"," 97.92%   61.099      1 Template:Command"," 13.06%    8.149      1 Template:Navi"," 11.81%    7.369      3 Template:updated","  7.17%    4.471      1 Template:seo","  6.56%    4.094      4 Template:command_model","  3.97%    2.478      1 Template:Navi-Sections","  3.68%    2.294      1 Template:translate","  3.59%    2.241      1 Template:sb"]},"cachereport":{"timestamp":"20260113054024","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1332});});</script></body></html>