<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>su - BusyBox-Commands - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:su","wgTitle":"su","wgCurRevisionId":147278,"wgRevisionId":147278,"wgArticleId":12132,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["GPL-Browsers","BusyBox-Commands","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:su","wgRelevantArticleId":12132,"wgRequestId":"Z@s0e@@GLEDA9DRZceXY2QAAABA","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":[],"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@1b6gsw9",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;printable=1&amp;skin=monobook"></script>
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,follow"/>
<meta name="description" content="su - Change user id or become root. - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:su" href="../w/index.php?title=Special:ExportRDF/Property:su&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_su rootpage-Property_su skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 00:34, 1 April 2025" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:su</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; su</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q58f3c66ac4b9/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q0775b45a127d/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q3148e74f2ccd/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q3590af2e0e51/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q016d2a719770/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__qf61208ba3854/index.html" target="_blank">pl</a></span></span>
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
<td align="right"><a href="../wiki/Media" title="Media">Media</a>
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
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="BusyBox-Command">BusyBox-Command</span></h2>
<p id="wikiseo6681"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>su</b>    -   type Intern</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qdf6d9018a01a/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q5ef1a3e6e501/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q0fc30c3bc91e/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q6b3d17123589/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q8821ce635ab4/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qb51cee161349/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/BusyBox-Commands" title="BusyBox-Commands">BusyBox-Commands</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>busybox</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: &lt;bb&gt;<br>Lab+Rel: &lt;bb&gt;
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size:    -   Firmware: 4.86 - <b>8.00</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Change user id or become root.
</td></tr></tbody></table><p><b>Goto:   <a href="#GPL-Browser">GPL-Browser</a>  -  <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p>

Excerpt from:   <span class="pops"><a rel="nofollow" class="external text" href="../downloads/BusyBox.html" target="_blank">BusyBox manual</a>   &gt;&gt;   <a rel="nofollow" class="external text" href="../downloads/BusyBox.html#su" target="_blank">su command</a></span>

</p><pre>su [OPTIONS] [-] [username]
Change user id or become root
Options:
        -p, -m  Preserve environment
        -c CMD  Command to pass to 'sh -c'
        -s SH   Shell to use instead of default shell</pre><pre>No usage info for this command.</pre><p>Note that some options may not be compiled in. If Usage: is shown multiple times these are compile options.
</p><span class="mw-headline"> <h2><span class="mw-headline" id="GPL-Browser">GPL-Browser</span></h2> </span>
<p>Daily updated index of all su code findings on the <b><a href="../wiki/GPL-Browser" title="GPL-Browser">GPL-Browser</a></b>. Last update: 2025-03-31 04:04 GMT.<br>
The <code>Browse</code> column points to the <code>Path</code> containing the respective source code on the <b><span class="plainlinks"><a rel="nofollow" class="external text" href="../index.html">gpl.boxmatrix.info</a></span></b> service.<br>
The <code>SoC</code> column lists the <a href="../wiki/Chip-Codenames" title="Chip-Codenames">Chip-Codenames</a>, the <code>Model</code> column lists the nicks of the <a href="../wiki/Box-Models" title="Box-Models">Box-Models</a>.<br>
The <code>Diff</code> column links the comparison of the AVM Kernel to the pristine original from Kernel.org.<br>
The <code>Download</code> column links the full tarball the respective directory content is extracted from.<br>
The presence of the source does not mean it fits the respective model and architecture. See the <a href="#Model-Matrix">Model-Matrix</a> where it's used.
</p>
<table class="wikitable sortable plainlinks"><tbody><tr><th>Browse
</th>
<th>Path
</th>
<th>SoC
</th>
<th>Arch
</th>
<th>Model
</th>
<th>Firmw
</th>
<th>Diff
</th>
<th>Download
</th></tr><tr><th scope="row" colspan="8">0 directories containing su source code
</th></tr></tbody></table><p>Excerpt from:   <span class="pops"><a rel="nofollow" class="external text" href="../downloads/BusyBox.html" target="_blank">BusyBox manual</a>   &gt;&gt;   <a rel="nofollow" class="external text" href="../downloads/BusyBox.html#su" target="_blank">su command</a></span>   -   Last update: 2009-10-02 09:23 GMT.
</p><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this command. Last update: 2025-03-31 07:30 GMT.<br>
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
<p>Daily updated index of the presence, path and size of this command for each model. Last update: 2025-03-31 05:04 GMT.<br><b>Showing all models using this command.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom/rtl)</code> label in the <code>Model</code> column shows which <a href="../w/index.php?title=CPU&amp;action=edit&amp;redlink=1" class="new" title="CPU (page does not exist)">CPU</a> is meant for <a href="../wiki/Multi-Linux" class="mw-redirect" title="Multi-Linux">Multi-Linux</a> models.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br>
The path <b>&lt;bb&gt;</b> means the applet could be located in the busybox binary and could be called <b><a href="../wiki/busybox" title="busybox">busybox</a> su</b>.<br>If a path is shown and no <b>&lt;bb&gt;</b> marker, then this is a dead link to a missing applet.
</p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (scrpn)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (scrpn)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (scrpn)
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (boot)
</td>
<td style="text-align:center;">7.21 - <b>7.30</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (boot)
</td>
<td style="text-align:center;">7.29 - <b>7.30</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.29 - <b>7.30</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6320_Cable_v1" title="FRITZ!Box 6320 Cable v1">FRITZ!Box 6320 Cable v1</a></b>
</td>
<td style="text-align:center;">6.03 - 6.04
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6320_Cable_v2" title="FRITZ!Box 6320 Cable v2">FRITZ!Box 6320 Cable v2</a></b>
</td>
<td style="text-align:center;">6.21
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6340_Cable" title="FRITZ!Box 6340 Cable">FRITZ!Box 6340 Cable</a></b>
</td>
<td style="text-align:center;">5.24
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6360_Cable" title="FRITZ!Box 6360 Cable">FRITZ!Box 6360 Cable</a></b>
</td>
<td style="text-align:center;">4.86 - 6.51
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.85 - <b>7.29</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.51
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.20 - <b>7.51</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.51</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.04 - <b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.04 - <b>8.00</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.14 - <b>8.00</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.28 - <b>7.90</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v1" title="FRITZ!Box 6820 LTE v1">FRITZ!Box 6820 LTE v1</a></b> (main)
</td>
<td style="text-align:center;">7.08 - <b>7.59</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v2" title="FRITZ!Box 6820 LTE v2">FRITZ!Box 6820 LTE v2</a></b> (main)
</td>
<td style="text-align:center;">7.08 - <b>7.59</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v3" title="FRITZ!Box 6820 LTE v3">FRITZ!Box 6820 LTE v3</a></b> (main)
</td>
<td style="text-align:center;">7.51 - <b>7.57</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v4" title="FRITZ!Box 6820 LTE v4">FRITZ!Box 6820 LTE v4</a></b>
</td>
<td style="text-align:center;"><b>7.59</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b> (main)
</td>
<td style="text-align:center;"><b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b> (main)
</td>
<td style="text-align:center;"><b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b> (main)
</td>
<td style="text-align:center;"><b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b> (main)
</td>
<td style="text-align:center;">7.08 - <b>7.18</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b> (main)
</td>
<td style="text-align:center;">7.08 - <b>7.12</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">7.01 - <b>7.19</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (scrpn)
</td>
<td style="text-align:center;">7.01 - <b>7.19</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b> (main)
</td>
<td style="text-align:center;"><b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b> (main)
</td>
<td style="text-align:center;"><b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b> (main)
</td>
<td style="text-align:center;"><b>7.19</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b> (main)
</td>
<td style="text-align:center;">7.19 - <b>7.21</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b> (main)
</td>
<td style="text-align:center;"><b>7.19</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_310_A" title="FRITZ!WLAN Repeater 310 A">FRITZ!WLAN Repeater 310 A</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.16</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_310_B" title="FRITZ!WLAN Repeater 310 B">FRITZ!WLAN Repeater 310 B</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.16</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_450E" title="FRITZ!WLAN Repeater 450E">FRITZ!WLAN Repeater 450E</a></b>
</td>
<td style="text-align:center;"><b>7.15</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_600" title="FRITZ!Repeater 600">FRITZ!Repeater 600</a></b>
</td>
<td style="text-align:center;">7.11 - <b>7.12</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_1160" title="FRITZ!WLAN Repeater 1160">FRITZ!WLAN Repeater 1160</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.15</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!WLAN_Repeater_1750E" title="FRITZ!WLAN Repeater 1750E">FRITZ!WLAN Repeater 1750E</a></b>
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Repeater_2400" title="FRITZ!Repeater 2400">FRITZ!Repeater 2400</a></b>
</td>
<td style="text-align:center;"><b>7.12</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_540E" title="FRITZ!Powerline 540E">FRITZ!Powerline 540E</a></b>
</td>
<td style="text-align:center;">7.08 - <b>7.15</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_546E" title="FRITZ!Powerline 546E">FRITZ!Powerline 546E</a></b>
</td>
<td style="text-align:center;"><b>7.15</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><td><b><a href="../wiki/FRITZ!Powerline_1240E" title="FRITZ!Powerline 1240E">FRITZ!Powerline 1240E</a></b>
</td>
<td style="text-align:center;">7.15 - <b>7.16</b>
</td>
<td>&lt;bb&gt;
</td>
<td style="text-align:center;">
</td></tr><tr><th scope="row" colspan="4">48 models use this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this command. Last update: 2025-03-31 07:30 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><th scope="row" colspan="2">0 symbols for this command
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="su#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:su" title="Property:su">Property:su</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q6db4e9e6fe2b.php">https://boxmatrix.info/w/index.php?title=Property:su&amp;oldid=147278</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:GPL-Browsers&amp;action=edit&amp;redlink=1" class="new" title="Category:GPL-Browsers (page does not exist)">GPL-Browsers</a></li><li><a href="../w/index.php?title=Category:BusyBox-Commands&amp;action=edit&amp;redlink=1" class="new" title="Category:BusyBox-Commands (page does not exist)">BusyBox-Commands</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:su">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:su&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:su&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:su&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Asu&amp;returntoquery=printable%3Dyes" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:su" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:su" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:su&amp;oldid=147278" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:su&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:su" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 15 March 2023, at 20:04.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.137","walltime":"1.238","ppvisitednodes":{"value":2171,"limit":1000000},"ppgeneratednodes":{"value":4137,"limit":1000000},"postexpandincludesize":{"value":56599,"limit":4194304},"templateargumentsize":{"value":8848,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1433,"limit":5000000},"timingprofile":["100.00%  931.607      1 -total","100.00%  931.607      1 Template:BusyBoxCommand"," 98.87%  921.076      1 Template:Command"," 42.38%  394.803     48 Template:command_model"," 14.82%  138.049      1 Template:gplbrowser2","  3.82%   35.586      1 Template:Navi","  3.55%   33.069      5 Template:updated","  3.15%   29.386      1 Template:h2","  3.12%   29.078      1 Template:nopops","  2.39%   22.267      8 Template:-"]},"cachereport":{"timestamp":"20250401003407","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":4419});});</script></body></html>