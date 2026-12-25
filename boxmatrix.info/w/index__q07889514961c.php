<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>kill - BusyBox-Commands - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:kill_(bbcmd)","wgTitle":"kill (bbcmd)","wgCurRevisionId":71856,"wgRevisionId":71856,"wgArticleId":8651,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Collision-Objects","BusyBox-Commands","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:kill_(bbcmd)","wgRelevantArticleId":8651,"wgRequestId":"Y6Od72rslQoWBgqj-gV@rgAAABg","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":[],"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@17qjk6x",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;printable=1&amp;skin=monobook"></script>
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,follow"/>
<meta name="description" content="kill - Send a signal (default: TERM) to given PIDs - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:kill (bbcmd)" href="../w/index.php?title=Special:ExportRDF/Property:kill_(bbcmd)&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_kill_bbcmd rootpage-Property_kill_bbcmd skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 23:58, 21 December 2022" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:kill (bbcmd)</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; kill (bbcmd)</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q87519887b669/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q9eab24590302/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q05dd28131a0a/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q0163d8611169/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q93836d4b72f2/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q341b2a0d7dd6/index.html" target="_blank">pl</a></span></span>
</td></tr></tbody></table><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><a href="../wiki/News" title="News">News</a>
</td>
<td align="left"><a href="../wiki/Selectors" title="Selectors">Selectors</a>
</td>
<td align="left"><a href="../wiki/Box-Models" title="Box-Models">Models</a>
</td>
<td align="left"><a href="../wiki/Accessories" title="Accessories">Accessories</a>
</td>
<td align="left"><a href="../wiki/Components" title="Components">Components</a>
</td>
<td align="left"><a href="../wiki/Environment" title="Environment">Environment</a>
</td>
<td align="left"><a href="../wiki/Configuration" title="Configuration">Config</a>
</td>
<td align="left"><b><a href="../wiki/Shell-Commands" title="Shell-Commands">Commands</a></b>
</td>
<td align="left"><a href="../wiki/System" title="System">System</a>
</td>
<td align="left"><a href="../wiki/Webinterface" title="Webinterface">Webif</a>
</td>
<td align="left"><a href="../wiki/Software" title="Software">Software</a>
</td>
<td align="left"><a href="../wiki/Development" title="Development">Develop</a>
</td>
<td align="left"><a href="../wiki/Lexicon" title="Lexicon">Lexicon</a>
</td>
<td align="left"><a href="../wiki/Community" title="Community">Community</a>
</td>
<td align="left"><a href="../wiki/Project-Info" title="Project-Info">Project</a>
</td>
<td align="right"><a href="../wiki/Gallery" title="Gallery">Gallery</a>
</td></tr></tbody></table><hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F1FFF7;"><tbody><tr><td><a href="../wiki/Startup-Scripts" title="Startup-Scripts">Startup-Scr</a>
</td>
<td align="left"><a href="../wiki/Hotplug-Scripts" title="Hotplug-Scripts">Hotplug-Scr</a>
</td>
<td align="left"><b><a href="../wiki/BusyBox-Commands" title="BusyBox-Commands">BusyBox-Cmds</a></b>
</td>
<td align="left"><a href="../wiki/Bash-Commands" title="Bash-Commands">Bash-Cmds</a>
</td>
<td align="left"><a href="../wiki/AVM-Commands" title="AVM-Commands">AVM-Cmds</a>
</td>
<td align="left"><a href="../wiki/Chipset-Commands" title="Chipset-Commands">Chipset-Cmds</a>
</td>
<td align="left"><a href="../wiki/Linux-Commands" title="Linux-Commands">Linux-Cmds</a>
</td>
<td align="left"><a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libs</a>
</td>
<td align="left"><a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Mods</a>
</td>
<td align="right"><a href="../wiki/Commands-Research" title="Commands-Research">Research</a>
</td></tr></tbody></table><hr><table border="0" cellpadding="0" cellspacing="0"><tbody><tr><td><div class="floatleft"><a href="../wiki/File:Disambig.png" class="image" title="Info"><img alt="Info" src="../w/images/thumb/6/69/Disambig.png/48px-Disambig.png" width="48" height="38" srcset="/w/images/thumb/6/69/Disambig.png/72px-Disambig.png 1.5x, /w/images/thumb/6/69/Disambig.png/96px-Disambig.png 2x"></a></div>  </td>
<td><b><a href="../wiki/kill" title="kill">Name-Collision</a> - multiple objects in this wiki use the name <a href="../wiki/kill" title="kill">kill</a>!</b>
<table class="sortable wikitable smwtable"><tbody><tr><td><b><a href="../wiki/Property:kill_(bashcmd)" title="Property:kill (bashcmd)">kill</a></b> (bashcmd)
</td>
<td>Send a signal to a job.
</td></tr><tr><td><b><a class="mw-selflink selflink">kill</a></b> (bbcmd)
</td>
<td>Send a signal (default: TERM) to given PIDs
</td></tr></tbody></table></td></tr></tbody></table><hr><h2><span class="mw-headline" id="BusyBox-Command">BusyBox-Command</span></h2>
<p id="wikiseoc941"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>kill</b> (bbcmd)   -   type <b><a href="../wiki/busybox" title="busybox">Link</a></b>, <a href="../wiki/ash" class="mw-redirect" title="ash">ash</a></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q419d529fba42/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qe15faac7b80a/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1d9ab70f5ecf/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1ad914292f70/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q5fed06d4ef5f/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qf1984f644b27/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/BusyBox-Commands" title="BusyBox-Commands">BusyBox-Commands</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>busybox</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /bin, &lt;ash&gt;<br>Lab+Rel: /bin, &lt;ash&gt;
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: Link   -   Firmware: 1.63 - <b>7.51</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Send a signal (default: TERM) to given PIDs
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
Excerpt from:   <span class="pops"><a rel="nofollow" class="external text" href="../downloads/BusyBox.html" target="_blank">BusyBox manual</a>   &gt;&gt;   <a rel="nofollow" class="external text" href="../downloads/BusyBox.html#kill" target="_blank">kill command</a></span>   -   Last update: 2009-10-02 09:23 GMT.</p><pre>kill [-l] [-SIG] PID...
Send a signal (default: TERM) to given PIDs
Options:
        -l      List all signal names and numbers</pre>
<p>Excerpt from:   <span class="pops"><a rel="nofollow" class="external text" href="../busybox/tree/index.html" target="_blank">BusyBox source</a>   &gt;&gt;   <a rel="nofollow" class="external text" href="../busybox/tree/procps/kill.c" target="_blank">kill command</a></span>   -   Last update: 2018-11-14 09:14 GMT.
</p><pre>Usage:
    kill [-l] [-SIG] PID...

Send a signal (default: TERM) to given PIDs

        -l        List all signal names and numbers

Example:
$ ps | grep apache
252 root     root     S [apache]
263 www-data www-data S [apache]
264 www-data www-data S [apache]
265 www-data www-data S [apache]
266 www-data www-data S [apache]
267 www-data www-data S [apache]
$ kill 252

Usage:
    kill [-lq] [-SIG] PROCESS_NAME...

Send a signal (default: TERM) to given processes

        -l        List all signal names and numbers
        -q        Don't complain if no processes were killed

Example:
$ killall apache

Usage:
    kill [-l] [-SIG] [-o PID]...

Send a signal (default: TERM) to all processes outside current session

        -l        List all signal names and numbers
        -o PID        Don't signal this PID</pre><p>Note that some options may not be compiled in. If Usage: is shown multiple times these are compile options.  
</p><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this command. Last update: 2022-12-21 07:17 GMT.<br>
A <code>*</code> in the <code>Mod</code> column marks info from <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a>, which will always stay incomplete.<br></p>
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
<p>Daily updated index of the presence, path and size of this command for each model. Last update: 2022-12-21 05:53 GMT.<br><b>Showing all models using this command.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom)</code> label in the <code>Model</code> column shows which CPU is meant for models with multiple Linux instances.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br>
The path <b>&lt;bb&gt;</b> means the applet could be located in the busybox binary and could be called <b><a href="../wiki/busybox" title="busybox">busybox</a> kill</b>.<br>If a path is shown and no <b>&lt;bb&gt;</b> marker, then this is a dead link to a missing applet.
</p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box" title="FRITZ!Box">FRITZ!Box</a></b>
</td>
<td style="text-align:center;">2.76 - 4.02
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (prx)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/bin
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_SL" title="FRITZ!Box SL">FRITZ!Box SL</a></b>
</td>
<td style="text-align:center;">1.63 - 3.94
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_2030" title="FRITZ!Box 2030">FRITZ!Box 2030</a></b>
</td>
<td style="text-align:center;">3.73 - 3.93
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_2031" title="FRITZ!Box 2031">FRITZ!Box 2031</a></b>
</td>
<td style="text-align:center;">4.15
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_2070" title="FRITZ!Box 2070">FRITZ!Box 2070</a></b>
</td>
<td style="text-align:center;">3.87 - 4.15
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_2110" title="FRITZ!Box 2110">FRITZ!Box 2110</a></b>
</td>
<td style="text-align:center;">4.47 - 4.52
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_2170" title="FRITZ!Box 2170">FRITZ!Box 2170</a></b>
</td>
<td style="text-align:center;">4.31 - 4.57
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_SL_WLAN" title="FRITZ!Box SL WLAN">FRITZ!Box SL WLAN</a></b>
</td>
<td style="text-align:center;">3.23 - 4.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3020" title="FRITZ!Box WLAN 3020">FRITZ!Box WLAN 3020</a></b>
</td>
<td style="text-align:center;">3.23 - 4.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3030" title="FRITZ!Box WLAN 3030">FRITZ!Box WLAN 3030</a></b>
</td>
<td style="text-align:center;">3.65 - 4.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3050" title="FRITZ!Box WLAN 3050">FRITZ!Box WLAN 3050</a></b>
</td>
<td style="text-align:center;">3.63 - 4.07
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3070" title="FRITZ!Box WLAN 3070">FRITZ!Box WLAN 3070</a></b>
</td>
<td style="text-align:center;">3.87 - 4.15
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3130" title="FRITZ!Box WLAN 3130">FRITZ!Box WLAN 3130</a></b>
</td>
<td style="text-align:center;">4.21 - 4.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3131" title="FRITZ!Box WLAN 3131">FRITZ!Box WLAN 3131</a></b>
</td>
<td style="text-align:center;">4.29 - 4.57
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3170" title="FRITZ!Box WLAN 3170">FRITZ!Box WLAN 3170</a></b>
</td>
<td style="text-align:center;">4.31 - 4.58
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3270" title="FRITZ!Box WLAN 3270">FRITZ!Box WLAN 3270</a></b>
</td>
<td style="text-align:center;">4.57 - 5.54
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3270_v3" title="FRITZ!Box WLAN 3270 v3">FRITZ!Box WLAN 3270 v3</a></b>
</td>
<td style="text-align:center;">4.77 - 5.54
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3270_IT" title="FRITZ!Box WLAN 3270 IT">FRITZ!Box WLAN 3270 IT</a></b>
</td>
<td style="text-align:center;">5.23 - 5.52
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3272" title="FRITZ!Box 3272">FRITZ!Box 3272</a></b>
</td>
<td style="text-align:center;">5.50 - 6.88
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3370" title="FRITZ!Box WLAN 3370">FRITZ!Box WLAN 3370</a></b>
</td>
<td style="text-align:center;">5.01 - 6.55
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3390" title="FRITZ!Box 3390">FRITZ!Box 3390</a></b>
</td>
<td style="text-align:center;">5.50 - 6.55
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;">6.20 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (scrpn)
</td>
<td style="text-align:center;">6.98 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_ata" title="FRITZ!Box Fon ata">FRITZ!Box Fon ata</a></b>
</td>
<td style="text-align:center;">3.23 - 4.28
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_ata_1020" title="FRITZ!Box Fon ata 1020">FRITZ!Box Fon ata 1020</a></b>
</td>
<td style="text-align:center;">3.23 - 4.28
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4020" title="FRITZ!Box 4020">FRITZ!Box 4020</a></b>
</td>
<td style="text-align:center;">6.27 - <b>7.02</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4040" title="FRITZ!Box 4040">FRITZ!Box 4040</a></b>
</td>
<td style="text-align:center;">6.50 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4060" title="FRITZ!Box 4060">FRITZ!Box 4060</a></b>
</td>
<td style="text-align:center;">7.26 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon" title="FRITZ!Box Fon">FRITZ!Box Fon</a></b>
</td>
<td style="text-align:center;">1.120 - 4.49
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5010" title="FRITZ!Box Fon 5010">FRITZ!Box Fon 5010</a></b>
</td>
<td style="text-align:center;">3.88 - 4.43
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5012" title="FRITZ!Box Fon 5012">FRITZ!Box Fon 5012</a></b>
</td>
<td style="text-align:center;">3.88 - 4.27
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5050" title="FRITZ!Box Fon 5050">FRITZ!Box Fon 5050</a></b>
</td>
<td style="text-align:center;">3.23 - 4.31
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5113" title="FRITZ!Box Fon 5113">FRITZ!Box Fon 5113</a></b>
</td>
<td style="text-align:center;">4.82 - 4.83
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5124" title="FRITZ!Box Fon 5124">FRITZ!Box Fon 5124</a></b>
</td>
<td style="text-align:center;">4.47 - 4.77
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5140" title="FRITZ!Box Fon 5140">FRITZ!Box Fon 5140</a></b>
</td>
<td style="text-align:center;">4.25 - 4.67
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/VoIP_Gateway_5188" title="VoIP Gateway 5188">VoIP Gateway 5188</a></b>
</td>
<td style="text-align:center;">4.28 - 4.81
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (scrpn)
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (scrpn)
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (boot)
</td>
<td style="text-align:center;">7.21 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.21 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (arm)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (boot)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (prx)
</td>
<td style="text-align:center;">7.27 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6320_Cable_v1" title="FRITZ!Box 6320 Cable v1">FRITZ!Box 6320 Cable v1</a></b>
</td>
<td style="text-align:center;">6.03 - 6.04
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6320_Cable_v2" title="FRITZ!Box 6320 Cable v2">FRITZ!Box 6320 Cable v2</a></b>
</td>
<td style="text-align:center;">6.21
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6340_Cable" title="FRITZ!Box 6340 Cable">FRITZ!Box 6340 Cable</a></b>
</td>
<td style="text-align:center;">5.24
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6360_Cable" title="FRITZ!Box 6360 Cable">FRITZ!Box 6360 Cable</a></b>
</td>
<td style="text-align:center;">4.85 - 6.51
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.84 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.20 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.20 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.04 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.14 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.28 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6810_LTE" title="FRITZ!Box 6810 LTE">FRITZ!Box 6810 LTE</a></b>
</td>
<td style="text-align:center;">5.27 - 6.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v1" title="FRITZ!Box 6820 LTE v1">FRITZ!Box 6820 LTE v1</a></b>
</td>
<td style="text-align:center;">6.40 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v2" title="FRITZ!Box 6820 LTE v2">FRITZ!Box 6820 LTE v2</a></b>
</td>
<td style="text-align:center;">6.40 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v3" title="FRITZ!Box 6820 LTE v3">FRITZ!Box 6820 LTE v3</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6840_LTE" title="FRITZ!Box 6840 LTE">FRITZ!Box 6840 LTE</a></b>
</td>
<td style="text-align:center;">5.07 - 6.87
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6842_LTE" title="FRITZ!Box 6842 LTE">FRITZ!Box 6842 LTE</a></b>
</td>
<td style="text-align:center;">6.01 - 6.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;">7.21 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;">7.24 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b>
</td>
<td style="text-align:center;">6.84 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN" title="FRITZ!Box Fon WLAN">FRITZ!Box Fon WLAN</a></b>
</td>
<td style="text-align:center;">3.14 - 4.49
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7050" title="FRITZ!Box Fon WLAN 7050">FRITZ!Box Fon WLAN 7050</a></b>
</td>
<td style="text-align:center;">3.29 - 4.50
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7112" title="FRITZ!Box Fon WLAN 7112">FRITZ!Box Fon WLAN 7112</a></b>
</td>
<td style="text-align:center;">4.76 - 4.88
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7113" class="mw-redirect" title="FRITZ!Box Fon WLAN 7113">FRITZ!Box Fon WLAN 7113</a></b>
</td>
<td style="text-align:center;">4.40 - 4.86
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7113_DE" title="FRITZ!Box Fon WLAN 7113 DE">FRITZ!Box Fon WLAN 7113 DE</a></b>
</td>
<td style="text-align:center;">4.40 - 4.77
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7113_INT" title="FRITZ!Box Fon WLAN 7113 INT">FRITZ!Box Fon WLAN 7113 INT</a></b>
</td>
<td style="text-align:center;">4.82 - 4.86
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7140" title="FRITZ!Box Fon WLAN 7140">FRITZ!Box Fon WLAN 7140</a></b>
</td>
<td style="text-align:center;">4.02 - 4.77
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7141" title="FRITZ!Box Fon WLAN 7141">FRITZ!Box Fon WLAN 7141</a></b>
</td>
<td style="text-align:center;">4.14 - 4.77
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Fon_7150" title="FRITZ!Fon 7150">FRITZ!Fon 7150</a></b>
</td>
<td style="text-align:center;">4.27 - 4.77
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7170" class="mw-redirect" title="FRITZ!Box Fon WLAN 7170">FRITZ!Box Fon WLAN 7170</a></b>
</td>
<td style="text-align:center;">3.91 - 4.99
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7170_v1" title="FRITZ!Box Fon WLAN 7170 v1">FRITZ!Box Fon WLAN 7170 v1</a></b>
</td>
<td style="text-align:center;">3.91 - 4.99
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7170_v2" title="FRITZ!Box Fon WLAN 7170 v2">FRITZ!Box Fon WLAN 7170 v2</a></b>
</td>
<td style="text-align:center;">3.91 - 4.99
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7240" title="FRITZ!Box Fon WLAN 7240">FRITZ!Box Fon WLAN 7240</a></b>
</td>
<td style="text-align:center;">4.65 - 6.06
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7270_v1" title="FRITZ!Box Fon WLAN 7270 v1">FRITZ!Box Fon WLAN 7270 v1</a></b>
</td>
<td style="text-align:center;">4.44 - 4.99
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7270_v2" title="FRITZ!Box Fon WLAN 7270 v2">FRITZ!Box Fon WLAN 7270 v2</a></b>
</td>
<td style="text-align:center;">4.63 - 6.06
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7270_v3" title="FRITZ!Box Fon WLAN 7270 v3">FRITZ!Box Fon WLAN 7270 v3</a></b>
</td>
<td style="text-align:center;">4.70 - 6.06
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7272" title="FRITZ!Box 7272">FRITZ!Box 7272</a></b>
</td>
<td style="text-align:center;">5.55 - 6.88
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7312" title="FRITZ!Box 7312">FRITZ!Box 7312</a></b>
</td>
<td style="text-align:center;">5.23 - 6.55
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7320" title="FRITZ!Box Fon WLAN 7320">FRITZ!Box Fon WLAN 7320</a></b>
</td>
<td style="text-align:center;">4.85 - 6.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7330" title="FRITZ!Box 7330">FRITZ!Box 7330</a></b>
</td>
<td style="text-align:center;">5.06 - 6.55
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7330_SL" title="FRITZ!Box 7330 SL">FRITZ!Box 7330 SL</a></b>
</td>
<td style="text-align:center;">5.08 - 6.55
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7340" title="FRITZ!Box Fon WLAN 7340">FRITZ!Box Fon WLAN 7340</a></b>
</td>
<td style="text-align:center;">4.83 - 6.06
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7360_SL" title="FRITZ!Box Fon WLAN 7360 SL">FRITZ!Box Fon WLAN 7360 SL</a></b>
</td>
<td style="text-align:center;">5.04 - 6.34
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7360_v1" title="FRITZ!Box Fon WLAN 7360 v1">FRITZ!Box Fon WLAN 7360 v1</a></b>
</td>
<td style="text-align:center;">5.06 - 6.35
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7360_v2" title="FRITZ!Box Fon WLAN 7360 v2">FRITZ!Box Fon WLAN 7360 v2</a></b>
</td>
<td style="text-align:center;">5.22 - 6.87
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b>
</td>
<td style="text-align:center;">5.53 - <b>7.13</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7369" title="FRITZ!Box 7369">FRITZ!Box 7369</a></b>
</td>
<td style="text-align:center;">6.30 - 6.32
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7390" title="FRITZ!Box Fon WLAN 7390">FRITZ!Box Fon WLAN 7390</a></b>
</td>
<td style="text-align:center;">4.81 - 6.87
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7412" title="FRITZ!Box 7412">FRITZ!Box 7412</a></b>
</td>
<td style="text-align:center;">6.21 - 6.87
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b>
</td>
<td style="text-align:center;">6.26 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">5.57 - <b>7.51</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (scrpn)
</td>
<td style="text-align:center;">6.98 - <b>7.51</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;"><b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520" title="FRITZ!Box 7520">FRITZ!Box 7520</a></b>
</td>
<td style="text-align:center;">6.98 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (arm)
</td>
<td style="text-align:center;">7.30 - <b>7.31</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (rtl)
</td>
<td style="text-align:center;">
</td>
<td>/bin
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">6.93 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7560" title="FRITZ!Box 7560">FRITZ!Box 7560</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7570_vDSL" title="FRITZ!Box Fon WLAN 7570 vDSL">FRITZ!Box Fon WLAN 7570 vDSL</a></b>
</td>
<td style="text-align:center;">4.70 - 4.94
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7581" title="FRITZ!Box 7581">FRITZ!Box 7581</a></b>
</td>
<td style="text-align:center;">6.54 - <b>7.16</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7582" title="FRITZ!Box 7582">FRITZ!Box 7582</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.16</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b>
</td>
<td style="text-align:center;">7.01 - <b>7.31</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.31</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b>
</td>
<td style="text-align:center;">6.83 - <b>7.51</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_N/G" title="FRITZ!WLAN Repeater N/G">FRITZ!WLAN Repeater N/G</a></b>
</td>
<td style="text-align:center;">4.65 - 4.88
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_300E" title="FRITZ!WLAN Repeater 300E">FRITZ!WLAN Repeater 300E</a></b>
</td>
<td style="text-align:center;">5.01 - 6.33
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_310_A" title="FRITZ!WLAN Repeater 310 A">FRITZ!WLAN Repeater 310 A</a></b>
</td>
<td style="text-align:center;">5.24 - <b>7.15</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_310_B" title="FRITZ!WLAN Repeater 310 B">FRITZ!WLAN Repeater 310 B</a></b>
</td>
<td style="text-align:center;">6.30 - <b>7.15</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_450E" title="FRITZ!WLAN Repeater 450E">FRITZ!WLAN Repeater 450E</a></b>
</td>
<td style="text-align:center;">6.00 - <b>7.14</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_600" title="FRITZ!Repeater 600">FRITZ!Repeater 600</a></b>
</td>
<td style="text-align:center;">7.11 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_600_v2" title="FRITZ!Repeater 600 v2">FRITZ!Repeater 600 v2</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_1160" title="FRITZ!WLAN Repeater 1160">FRITZ!WLAN Repeater 1160</a></b>
</td>
<td style="text-align:center;">6.51 - <b>7.14</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_1200" title="FRITZ!Repeater 1200">FRITZ!Repeater 1200</a></b>
</td>
<td style="text-align:center;">7.11 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_1200_AX" title="FRITZ!Repeater 1200 AX">FRITZ!Repeater 1200 AX</a></b>
</td>
<td style="text-align:center;">7.27 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_1750E" title="FRITZ!WLAN Repeater 1750E">FRITZ!WLAN Repeater 1750E</a></b>
</td>
<td style="text-align:center;">6.12 - <b>7.30</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_2400" title="FRITZ!Repeater 2400">FRITZ!Repeater 2400</a></b>
</td>
<td style="text-align:center;">7.12 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_3000" title="FRITZ!Repeater 3000">FRITZ!Repeater 3000</a></b>
</td>
<td style="text-align:center;">6.98 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_3000_AX" title="FRITZ!Repeater 3000 AX">FRITZ!Repeater 3000 AX</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.41</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_6000" title="FRITZ!Repeater 6000">FRITZ!Repeater 6000</a></b>
</td>
<td style="text-align:center;">7.19 - <b>7.39</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_DVB-C" title="FRITZ!WLAN Repeater DVB-C">FRITZ!WLAN Repeater DVB-C</a></b>
</td>
<td style="text-align:center;">6.12 - <b>7.02</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_540E" title="FRITZ!Powerline 540E">FRITZ!Powerline 540E</a></b>
</td>
<td style="text-align:center;">5.58 - <b>7.14</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_546E" title="FRITZ!Powerline 546E">FRITZ!Powerline 546E</a></b>
</td>
<td style="text-align:center;">5.50 - <b>7.10</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_1240E" title="FRITZ!Powerline 1240E">FRITZ!Powerline 1240E</a></b>
</td>
<td style="text-align:center;">6.33 - <b>7.14</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_1260E" title="FRITZ!Powerline 1260E">FRITZ!Powerline 1260E</a></b>
</td>
<td style="text-align:center;">6.90 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_1260" title="FRITZ!Powerline 1260">FRITZ!Powerline 1260</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.29</b>
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/congstar_DSL-Box" title="congstar DSL-Box">congstar DSL-Box</a></b>
</td>
<td style="text-align:center;">4.25 - 4.81
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/congstar_komplett_Box" title="congstar komplett Box">congstar komplett Box</a></b>
</td>
<td style="text-align:center;">4.68 - 4.81
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_501V" title="Speedport W 501V">Speedport W 501V</a></b>
</td>
<td style="text-align:center;">3.93 - 4.38
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_503V" title="Speedport W 503V">Speedport W 503V</a></b>
</td>
<td style="text-align:center;">4.68 - 4.81
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_503V_MK" title="Speedport W 503V MK">Speedport W 503V MK</a></b>
</td>
<td style="text-align:center;">4.79
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_701V" title="Speedport W 701V">Speedport W 701V</a></b>
</td>
<td style="text-align:center;">4.25 - 4.81
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_721V" title="Speedport W 721V">Speedport W 721V</a></b>
</td>
<td style="text-align:center;">4.74 - 4.75
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_722V" title="Speedport W 722V">Speedport W 722V</a></b>
</td>
<td style="text-align:center;">4.76 - 4.79
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_900V" title="Speedport W 900V">Speedport W 900V</a></b>
</td>
<td style="text-align:center;">4.21 - 4.57
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_920V" title="Speedport W 920V">Speedport W 920V</a></b>
</td>
<td style="text-align:center;">4.78 - 4.79
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Speedport_W_101_Bridge" title="Speedport W 101 Bridge">Speedport W 101 Bridge</a></b>
</td>
<td style="text-align:center;">4.68
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Eumex_300_IP" title="Eumex 300 IP">Eumex 300 IP</a></b>
</td>
<td style="text-align:center;">3.29 - 4.44
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Alice_IAD_5130" title="Alice IAD 5130">Alice IAD 5130</a></b>
</td>
<td style="text-align:center;">4.65 - 4.71
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Alice_IAD_WLAN_3331" title="Alice IAD WLAN 3331">Alice IAD WLAN 3331</a></b>
</td>
<td style="text-align:center;">4.90
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><td><b><a href="../wiki/Alice_IAD_7570_vDSL" title="Alice IAD 7570 vDSL">Alice IAD 7570 vDSL</a></b>
</td>
<td style="text-align:center;">4.86 - 5.09
</td>
<td>/bin, &lt;ash&gt;
</td>
<td style="text-align:center;">Link
</td></tr><tr><th scope="row" colspan="4">156 models use this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this command. Last update: 2022-12-21 07:17 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><th scope="row" colspan="2">0 symbols for this command
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="kill_(bbcmd)#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:kill_(bbcmd)" title="Property:kill (bbcmd)">Property:kill (bbcmd)</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q25bfa477a497.php">https://boxmatrix.info/w/index.php?title=Property:kill_(bbcmd)&amp;oldid=71856</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:Collision-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:Collision-Objects (page does not exist)">Collision-Objects</a></li><li><a href="../w/index.php?title=Category:BusyBox-Commands&amp;action=edit&amp;redlink=1" class="new" title="Category:BusyBox-Commands (page does not exist)">BusyBox-Commands</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:kill_(bbcmd)">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:kill_(bbcmd)&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:kill_(bbcmd)&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:kill_(bbcmd)&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Akill+%28bbcmd%29&amp;returntoquery=printable%3Dyes" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:kill_(bbcmd)" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:kill_(bbcmd)" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:kill_(bbcmd)&amp;oldid=71856" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:kill_(bbcmd)&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:kill-5F(bbcmd)" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="../wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 27 February 2020, at 12:10.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.267","walltime":"0.783","ppvisitednodes":{"value":5587,"limit":1000000},"ppgeneratednodes":{"value":7033,"limit":1000000},"postexpandincludesize":{"value":121227,"limit":4194304},"templateargumentsize":{"value":11288,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1473,"limit":5000000},"timingprofile":["100.00%  492.386      1 -total","100.00%  492.386      1 Template:BusyBoxCommand"," 98.01%  482.576      1 Template:Command"," 41.47%  204.214    156 Template:command_model","  9.32%   45.885      1 Template:show_collision","  8.24%   40.558      1 Template:doshow_collision","  6.86%   33.794      1 Template:Navi","  4.03%   19.850      4 Template:updated","  3.07%   15.114      2 Template:collision-entry","  3.03%   14.941      1 Template:translate"]},"cachereport":{"timestamp":"20221221235945","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1999});});</script></body></html>