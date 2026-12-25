<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>libusp.so - Shared-Libraries - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:libusp.so","wgTitle":"libusp.so","wgCurRevisionId":176871,"wgRevisionId":176871,"wgArticleId":61932,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Shared-Libraries","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:libusp.so","wgRelevantArticleId":61932,"wgRequestId":"ZwXkEDXPXSCeUaZeyOGlmgAAAAU","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"dbnum":["9"],"firmw":["7.90 - '''8.00'''","7.39 - '''7.81'''","7.39 - '''8.00'''","7.39 - '''8.00'''","7.39 - '''8.00'''","7.39 - '''8.00'''","7.39 - '''8.00'''","7.39 - '''8.00'''"],"symbol":["usp_controller_deleted","usp_controller_id_changed","usp_controllers_changed","usp_exit","usp_get_controller_status","usp_init","usp_notify_uimod_object_added","usp_notify_uimod_object_deleted"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false,"wgDiffOldId":163941,"wgDiffNewId":176871});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.diff.styles":"ready","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@06zhnt7",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.diff.styles%7Cmediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,nofollow"/>
<meta name="description" content="libusp.so - ctlmgr plugin library for TR-369 / USP configuration - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:libusp.so" href="../w/index.php?title=Special:ExportRDF/Property:libusp.so&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_libusp_so rootpage-Property_libusp_so skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 02:01, 9 October 2024" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:libusp.so</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><table class="diff diff-contentalign-left" data-mw="interface">
				<col class="diff-marker" />
				<col class="diff-content" />
				<col class="diff-marker" />
				<col class="diff-content" />
				<tr class="diff-title" lang="en">
				<td colspan="2" class="diff-otitle"><div id="mw-diff-otitle1"><strong><a href="../w/index.php?title=Property:libusp.so&amp;oldid=163941" title="Property:libusp.so">Revision as of 16:23, 2 March 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:libusp.so&amp;action=edit&amp;oldid=163941" title="Property:libusp.so">view source</a>)</span></strong></div><div id="mw-diff-otitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span></div><div id="mw-diff-otitle3"></div><div id="mw-diff-otitle5"></div><div id="mw-diff-otitle4"><a href="../w/index.php?title=Property:libusp.so&amp;diff=prev&amp;oldid=163941" title="Property:libusp.so" id="differences-prevlink">← Older edit</a></div></td>
				<td colspan="2" class="diff-ntitle"><div id="mw-diff-ntitle1"><strong><a href="../w/index.php?title=Property:libusp.so&amp;oldid=176871" title="Property:libusp.so">Latest revision as of 21:38, 8 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:libusp.so&amp;action=edit" title="Property:libusp.so">view source</a>)</span> </strong></div><div id="mw-diff-ntitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span> </div><div id="mw-diff-ntitle3"></div><div id="mw-diff-ntitle5"></div><div id="mw-diff-ntitle4">&#160;</div></td>
				</tr><tr>
  <td colspan="2" class="diff-lineno">Line 1:</td>
  <td colspan="2" class="diff-lineno">Line 1:</td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{SharedLibrary</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{SharedLibrary</div></td>
</tr>
<tr>
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>| Goto = {{go|Logs}}{{go|Source}}</div></td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>| Goto = <ins class="diffchange diffchange-inline">{{go|Endpoints}}{{go|Listeners}}</ins>{{go|Logs}}{{go|Source}}</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>| Details =</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>| Details =</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>todo</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>todo</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>{{endpoint-lib}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>{{aicmd-usp}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>{{endpoint-listeners}}</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{logs}}</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{logs}}</div></td>
</tr>
</table><hr class='diff-hr' id='mw-oldid' />
		<h2 class='diff-currentversion-title'>Latest revision as of 21:38, 8 October 2024</h2>
<div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; libusp.so</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__qa1b65751cb2a/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__qe84c442002c0/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q0a86b20686f2/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q4c4f318a7025/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q64e6f7761ae3/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q8f31cf06b35f/index.html" target="_blank">pl</a></span></span>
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
<td align="left"><a href="../wiki/BusyBox-Commands" title="BusyBox-Commands">BusyBox-Cmds</a>
</td>
<td align="left"><a href="../wiki/Bash-Commands" title="Bash-Commands">Bash-Cmds</a>
</td>
<td align="left"><a href="../wiki/AVM-Commands" title="AVM-Commands">AVM-Cmds</a>
</td>
<td align="left"><a href="../wiki/Chipset-Commands" title="Chipset-Commands">Chipset-Cmds</a>
</td>
<td align="left"><a href="../wiki/Linux-Commands" title="Linux-Commands">Linux-Cmds</a>
</td>
<td align="left"><b><a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libs</a></b>
</td>
<td align="left"><a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Mods</a>
</td>
<td align="right"><a href="../wiki/Commands-Research" title="Commands-Research">Research</a>
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="Shared-Library">Shared-Library</span></h2>
<p id="wikiseofeb0"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>libusp.so</b>    -   type Lib</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1e887dd5d65e/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qe9f21d359a92/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qc35d46022782/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q7cc3a97c08cd/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qc426d7f47572/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q6707078a8945/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libraries</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/share/ctlmgr<br>Lab+Rel: /usr/share/ctlmgr
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 166k - 325k   -   Firmware: 7.39 - <b>8.00</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=TR-369&amp;action=edit&amp;redlink=1" class="new" title="TR-369 (page does not exist)">TR-369</a> / <a href="../w/index.php?title=USP&amp;action=edit&amp;redlink=1" class="new" title="USP (page does not exist)">USP</a> configuration
</td></tr></tbody></table><p><b>Goto:   <a href="#Endpoints">Endpoints</a>  -  <a href="#Listeners">Listeners</a>  -  <a href="#Logs">Logs</a>  -  <a href="#Source">Source</a>  -  <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p>todo
</p>
<span class="mw-headline"> <h2><span class="mw-headline" id="Endpoints">Endpoints</span></h2> </span>
<p><b><a href="../wiki/aicmd" title="aicmd">aicmd</a> enhanced daemons</b> using libusp.so inherit these functions:
</p>
<pre><b># provided by <a href="../wiki/libusp.so" class="mw-redirect" title="libusp.so">libusp.so</a>:</b> - <b>fw 7.90+</b>
 
usp agent obr                            - Send OnBoard Request to controller
usp agent bootevent                      - Send Device.Boot! notification to controller
usp agent open                           - Open connection
usp agent close                          - Close connection
usp agent controllers                    - Show all controllers
usp agent subscriptions                  - Show all subscriptions
usp agent bulkdata                       - Show all bulkdata profiles
</pre>
<span class="mw-headline"> <h2><span class="mw-headline" id="Listeners">Listeners</span></h2> </span>
<p><b><a href="../wiki/aicmd" title="aicmd">aicmd</a> enhanced daemons</b> inheriting functions from libusp.so:<br>
The <code>Firmw</code> column shows the <code>Listener</code>'s <a href="../wiki/aicmd" title="aicmd">aicmd</a> compatiblity, the enhancement by libusp.so startet with fw 7.90.
</p>
<table class="sortable wikitable smwtable"><tbody><tr><th>Listener
</th>
<th>Firmw
</th>
<th>Libraries
</th></tr><tr><td><b><a href="../wiki/Property:ctlmgr_(avmcmd)" title="Property:ctlmgr (avmcmd)">ctlmgr</a></b> (avmcmd)
</td>
<td style="text-align:center;">7.01
</td>
<td><a href="../wiki/Property:libavmcsock.so" title="Property:libavmcsock.so">libavmcsock.so</a>, <a href="../wiki/Property:libavmpcp.so" title="Property:libavmpcp.so">libavmpcp.so</a>, <a href="../wiki/Property:libcmapi.so" title="Property:libcmapi.so">libcmapi.so</a>, <a href="../wiki/Property:libewnwlinux.so" title="Property:libewnwlinux.so">libewnwlinux.so</a>, <a href="../wiki/Property:libtr064.so" title="Property:libtr064.so">libtr064.so</a>, <a href="../wiki/Property:libwebsrv.so" title="Property:libwebsrv.so">libwebsrv.so</a>, <a class="mw-selflink selflink">libusp.so</a>
</td></tr><tr><th scope="row" colspan="3">1 listeners inherit libusp.so functions
</th></tr></tbody></table><span class="mw-headline"> <h2><span class="mw-headline" id="Logs">Logs</span></h2> </span>
<p>This is a subset of the <a href="../wiki/Temp-Files" title="Temp-Files">Temp-Files</a> section, filtered for logfiles of libusp.so:
</p><p>Daily updated index of all libusp.so logfiles found scanning <b><a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a></b>. Last update: 2024-10-08 06:11 GMT.<br>
The label <code>(temp)</code> in the <code>Logfile</code> column shows there are other objects in this wiki using this name.<br>
The <code>Mod</code> column shows the amount of models using the respective logfile. Click the column header to sort by this number.<br></p>
<table class="wikitable sortable plainlinks"><tbody><tr><th>Logfile
</th>
<th>Mod
</th>
<th>Firmware
</th>
<th>Description
</th>
<th>Path
</th>
<th>Size/Bytes
</th>
<th>Type
</th>
<th>Origin
</th></tr><tr><td><span id="."></span><b><a href="../wiki/Property:.srb_usp" title="Property:.srb usp">.srb_usp</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td><a href="../wiki/shringbuf" class="mw-redirect" title="shringbuf">shringbuf</a> log for <a href="../wiki/libusp.so" class="mw-redirect" title="libusp.so">libusp.so</a>
</td>
<td>/var
</td>
<td style="text-align:center;">16.1k
</td>
<td style="text-align:center;">
</td>
<td style="text-align:center;"><a href="../wiki/AVM" class="mw-redirect" title="AVM">AVM</a>
</td></tr><tr><th scope="row" colspan="8">1 logfiles
</th></tr></tbody></table><span class="mw-headline"> <h2><span class="mw-headline" id="Source">Source</span></h2> </span>
<p>The names of source files compiled into an executable often help to understand function blocks (and show gaps in the docs).<br>fw 7.56 source files:
</p>
<pre>$ <a href="../wiki/strings" class="mw-redirect" title="strings">strings</a> /usr/share/ctlmgr/libusp.so | <a href="../wiki/grep" class="mw-redirect" title="grep">grep</a> -e '\.c$' -e '\.cpp$'

ar7/ctlmgr/src/usp/data/common_callbacks.c
ar7/ctlmgr/src/usp/data/async_request_manager.c
ar7/ctlmgr/src/usp/data/bulkdata_manager.c
ar7/ctlmgr/src/usp/data/node.c
ar7/ctlmgr/src/usp/data/subscription_manager.c
ar7/ctlmgr/src/usp/data/table_backing_store.c
ar7/ctlmgr/src/usp/data/transaction_cache.c
ar7/ctlmgr/src/usp/data/transfer_manager.c
ar7/ctlmgr/src/usp/data/uimod_list_mapper.c
ar7/ctlmgr/src/usp/data/usp_data_message.c
ar7/ctlmgr/src/usp/data/usp_list.c
ar7/ctlmgr/src/usp/data/usp_path.c
ar7/ctlmgr/src/usp/data/usp_msg_processor.c
ar7/ctlmgr/src/usp/data/usp_vector.c
ar7/ctlmgr/src/usp/data/model/device2.c
ar7/ctlmgr/src/usp/data/model/usp_prov_utils.c
ar7/ctlmgr/src/usp/data/model/common/bulkdata.c
ar7/ctlmgr/src/usp/data/model/common/deviceinfo.c
ar7/ctlmgr/src/usp/data/model/common/ethernet.c
ar7/ctlmgr/src/usp/data/model/common/localagent.c
ar7/ctlmgr/src/usp/data/model/common/time.c
ar7/ctlmgr/src/usp/data/model/ieee1905/ieee1905.c
ar7/ctlmgr/src/usp/data/model/inet/cellular.c
ar7/ctlmgr/src/usp/data/model/wifi/wifi.c
ar7/ctlmgr/src/usp/data/model/inet/ppp.c
ar7/ctlmgr/src/usp/data/model/inet/dns.c
ar7/ctlmgr/src/usp/data/model/inet/ip.c
ar7/ctlmgr/src/usp/data/model/inet/ip_diagnostics.c
ar7/ctlmgr/src/usp/data/model/lan/hosts.c
ar7/ctlmgr/src/usp/data/model/mtp/mqtt.c
ar7/ctlmgr/src/usp/data/model/smarthome/smarthome.c
ar7/ctlmgr/src/usp/data/model/services/voip/voip.c
ar7/ctlmgr/src/usp/roles/agent.c
ar7/ctlmgr/src/usp/roles/agent_security.c
ar7/ctlmgr/src/usp/roles/agent_websocket.c
ar7/ctlmgr/src/usp/roles/agent_myfritz.c
ar7/ctlmgr/src/usp/roles/agent_mqtt.c
ar7/ctlmgr/src/usp/roles/agent_conn_retry.c
ar7/ctlmgr/src/usp/messages/record.c
ar7/ctlmgr/src/usp/messages/message.c  
</pre>
<h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this library. Last update: 2024-10-08 06:53 GMT.<br>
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
</th></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:ld.so" title="Property:ld.so">ld.so</a></b>
</td>
<td style="text-align:center;">11
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Dynamic linker / loader
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libar7cfg.so" title="Property:libar7cfg.so">libar7cfg.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/ar7.cfg" title="ar7.cfg">ar7.cfg</a> and many more.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libasset_bundle.so" title="Property:libasset bundle.so">libasset_bundle.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Asset-Bundle&amp;action=edit&amp;redlink=1" class="new" title="Asset-Bundle (page does not exist)">Asset-Bundles</a> helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavm_event.so" title="Property:libavm event.so">libavm_event.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/AVM-Events" title="AVM-Events">AVM-Events</a> management <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmauth.so" title="Property:libavmauth.so">libavmauth.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Fritzbox authentification helpers
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmcipher.so" title="Property:libavmcipher.so">libavmcipher.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=AES&amp;action=edit&amp;redlink=1" class="new" title="AES (page does not exist)">AES</a> / <a href="../w/index.php?title=DES&amp;action=edit&amp;redlink=1" class="new" title="DES (page does not exist)">DES</a> / <a href="../w/index.php?title=Rijndael&amp;action=edit&amp;redlink=1" class="new" title="Rijndael (page does not exist)">Rijndael</a> encryption / decryption.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmcrypto.so" title="Property:libavmcrypto.so">libavmcrypto.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=JWE&amp;action=edit&amp;redlink=1" class="new" title="JWE (page does not exist)">JWE</a> encryption / decryption / key generator
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmcsock.so" title="Property:libavmcsock.so">libavmcsock.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Networking, I/O and helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmdnsnotify.so" title="Property:libavmdnsnotify.so">libavmdnsnotify.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.51 - <b>8.00</b>
</td>
<td>Client / server <a href="../wiki/DNS" class="mw-redirect" title="DNS">DNS</a> notification <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmfbconf.so" title="Property:libavmfbconf.so">libavmfbconf.so</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to hardcoded <a href="../wiki/fbconf.cfg" class="mw-redirect" title="fbconf.cfg">fbconf.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmfbstate.so" title="Property:libavmfbstate.so">libavmfbstate.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=IPC&amp;action=edit&amp;redlink=1" class="new" title="IPC (page does not exist)">IPC</a> fritzbox state notification
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmfwnotify.so" title="Property:libavmfwnotify.so">libavmfwnotify.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Firewall&amp;action=edit&amp;redlink=1" class="new" title="Firewall (page does not exist)">Firewall</a> state notification.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmhmac.so" title="Property:libavmhmac.so">libavmhmac.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=HMAC&amp;action=edit&amp;redlink=1" class="new" title="HMAC (page does not exist)">HMAC</a> / <a href="../w/index.php?title=SHA&amp;action=edit&amp;redlink=1" class="new" title="SHA (page does not exist)">SHA</a> / <a href="../w/index.php?title=MD5&amp;action=edit&amp;redlink=1" class="new" title="MD5 (page does not exist)">MD5</a> hashing.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmipchomenet.so" title="Property:libavmipchomenet.so">libavmipchomenet.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexus.so" title="Property:libavmnexus.so">libavmnexus.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/avmnexusd" title="avmnexusd">avmnexusd</a> worker socket <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexus_tab.so" title="Property:libavmnexus tab.so">libavmnexus_tab.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/avmnexus.cfg" class="mw-redirect" title="avmnexus.cfg">avmnexus.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexuscfg.so" title="Property:libavmnexuscfg.so">libavmnexuscfg.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexuscpp.so" title="Property:libavmnexuscpp.so">libavmnexuscpp.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/Mesh" title="Mesh">Mesh</a> client / server C++ <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> class
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexusmail.so" title="Property:libavmnexusmail.so">libavmnexusmail.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Push-Mail&amp;action=edit&amp;redlink=1" class="new" title="Push-Mail (page does not exist)">Push-Mail</a> across a <a href="../wiki/Mesh" title="Mesh">Mesh</a> network
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmpcp.so" title="Property:libavmpcp.so">libavmpcp.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Port Control Protocol (PCP) API library
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmprotobuf.so" title="Property:libavmprotobuf.so">libavmprotobuf.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Protocol Buffers (<a href="../w/index.php?title=Protobuf&amp;action=edit&amp;redlink=1" class="new" title="Protobuf (page does not exist)">Protobuf</a>) mechanism for serializing structured data
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmrrdstate.so" title="Property:libavmrrdstate.so">libavmrrdstate.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> wrapping <a href="../wiki/rrdinfo" class="mw-redirect" title="rrdinfo">rrdinfo</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmssl.so" title="Property:libavmssl.so">libavmssl.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/SSL" class="mw-redirect" title="SSL">SSL</a> certificate creation / validation
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmudpst.so" title="Property:libavmudpst.so">libavmudpst.so</a></b>
</td>
<td style="text-align:center;">24
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/UDP" title="UDP">UDP</a> speed test client / server <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmupnpbig.so" title="Property:libavmupnpbig.so">libavmupnpbig.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=UPnP&amp;action=edit&amp;redlink=1" class="new" title="UPnP (page does not exist)">UPnP</a> support <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> (big version)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmuspmesh.so" title="Property:libavmuspmesh.so">libavmuspmesh.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmvpnnotify.so" title="Property:libavmvpnnotify.so">libavmvpnnotify.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=VPN&amp;action=edit&amp;redlink=1" class="new" title="VPN (page does not exist)">VPN</a> state notification.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmwdt.so" title="Property:libavmwdt.so">libavmwdt.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/AVM-Watchdogs" title="AVM-Watchdogs">AVM-Watchdogs</a> management <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxenv.so" title="Property:libboxenv.so">libboxenv.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/rc.conf" class="mw-redirect" title="rc.conf">rc.conf</a> enhanced <a href="../wiki/Config-Environment" title="Config-Environment">Config-Environment</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxlib.so" title="Property:libboxlib.so">libboxlib.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Box status, logging and statistics functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxnotify.so" title="Property:libboxnotify.so">libboxnotify.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/boxnotifyd" title="boxnotifyd">boxnotifyd</a> client <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> (old)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxnotifycsock.so" title="Property:libboxnotifycsock.so">libboxnotifycsock.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/boxnotifyd" title="boxnotifyd">boxnotifyd</a> client <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> (new)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libbroadband.so" title="Property:libbroadband.so">libbroadband.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libc.so" title="Property:libc.so">libc.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Standard C library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcfgimpexp.so" title="Property:libcfgimpexp.so">libcfgimpexp.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> for configuration import and export.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcm.so" title="Property:libcm.so">libcm.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> / <a href="../wiki/cm_logic" class="mw-redirect" title="cm logic">cm_logic</a> messaging <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcmapi.so" title="Property:libcmapi.so">libcmapi.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> library for <a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> and its plugins.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcmquery.so" title="Property:libcmquery.so">libcmquery.so</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td>Asynchronous <a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> query
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcore.so" title="Property:libcore.so">libcore.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Gathers the <a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> addresses of the device and maintains its device mode.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcrypt.so" title="Property:libcrypt.so">libcrypt.so</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Encoding and decoding handling routines.
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcrypto.so" title="Property:libcrypto.so">libcrypto.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=OpenSSL&amp;action=edit&amp;redlink=1" class="new" title="OpenSSL (page does not exist)">OpenSSL</a> general crypto and X.509 library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libdl.so" title="Property:libdl.so">libdl.so</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Dynamic linking library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libdocsisinfodata.so" title="Property:libdocsisinfodata.so">libdocsisinfodata.so</a></b>
</td>
<td style="text-align:center;">6
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Puma
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libdputil.so" title="Property:libdputil.so">libdputil.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>DataPipe / packet utilities
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libeventlog.so" title="Property:libeventlog.so">libeventlog.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>System <a href="../w/index.php?title=Event-Log&amp;action=edit&amp;redlink=1" class="new" title="Event-Log (page does not exist)">Event-Log</a> management <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libewnwjson.so" title="Property:libewnwjson.so">libewnwjson.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=JSON&amp;action=edit&amp;redlink=1" class="new" title="JSON (page does not exist)">JSON</a> helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libewnwled.so" title="Property:libewnwled.so">libewnwled.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/LED" class="mw-redirect" title="LED">LED</a> event helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libewnwlinux.so" title="Property:libewnwlinux.so">libewnwlinux.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a> networking functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libewnwnet.so" title="Property:libewnwnet.so">libewnwnet.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Internet helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfbconf.so" title="Property:libfbconf.so">libfbconf.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to hardcoded <a href="../wiki/fbconf.cfg" class="mw-redirect" title="fbconf.cfg">fbconf.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfbsync.so" title="Property:libfbsync.so">libfbsync.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfcctl.so" title="Property:libfcctl.so">libfcctl.so</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/Broadcom" class="mw-redirect" title="Broadcom">Broadcom</a> Packet Flow Cache driver.
</td>
<td style="text-align:center;">Broadcom
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwsign.so" title="Property:libfwsign.so">libfwsign.so</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td>Firmware signature validation
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwupdate.so" title="Property:libfwupdate.so">libfwupdate.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwupdate_via_nexus.so" title="Property:libfwupdate via nexus.so">libfwupdate_via_nexus.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Firmware update across a <a href="../wiki/Mesh" title="Mesh">Mesh</a> network
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwupdatetrace.so" title="Property:libfwupdatetrace.so">libfwupdatetrace.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/fwupdatetrace.cfg" class="mw-redirect" title="fwupdatetrace.cfg">fwupdatetrace.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libhtmltemplate.so" title="Property:libhtmltemplate.so">libhtmltemplate.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Template preprocessor for <a href="../w/index.php?title=HTML&amp;action=edit&amp;redlink=1" class="new" title="HTML (page does not exist)">HTML</a> / <a href="../w/index.php?title=XML&amp;action=edit&amp;redlink=1" class="new" title="XML (page does not exist)">XML</a> markup
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libikeapi.so" title="Property:libikeapi.so">libikeapi.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/avmike" title="avmike">avmike</a> client / server communication <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libjuisclient.so" title="Property:libjuisclient.so">libjuisclient.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Update-Search&amp;action=edit&amp;redlink=1" class="new" title="Update-Search (page does not exist)">Update-Search</a> - second generation - <a href="../w/index.php?title=JUIS&amp;action=edit&amp;redlink=1" class="new" title="JUIS (page does not exist)">JUIS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:liblandev.so" title="Property:liblandev.so">liblandev.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libled2.so" title="Property:libled2.so">libled2.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/LED" class="mw-redirect" title="LED">LED</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> - second+third generation
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:liblocalize.so" title="Property:liblocalize.so">liblocalize.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../wiki/Charset" class="mw-redirect" title="Charset">Charset</a> conversion helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:liblrwpan_tools.so" title="Property:liblrwpan tools.so">liblrwpan_tools.so</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td><a href="../wiki/ZigBee" class="mw-redirect" title="ZigBee">ZigBee</a> configuration import / export helper functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libm.so" title="Property:libm.so">libm.so</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>C math library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmove_helper.so" title="Property:libmove helper.so">libmove_helper.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmoved.so" title="Property:libmoved.so">libmoved.so</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/moved" title="moved">moved</a> service.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmovetrace.so" title="Property:libmovetrace.so">libmovetrace.so</a></b>
</td>
<td style="text-align:center;">30
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmqtt.so" title="Property:libmqtt.so">libmqtt.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/MQTT" class="mw-redirect" title="MQTT">MQTT</a> client <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmxml.so" title="Property:libmxml.so">libmxml.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Mini-<a href="../w/index.php?title=XML&amp;action=edit&amp;redlink=1" class="new" title="XML (page does not exist)">XML</a> parser / generator
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libneighbour.so" title="Property:libneighbour.so">libneighbour.so</a></b>
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Neighbour discovery and notification <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:liboauth2.so" title="Property:liboauth2.so">liboauth2.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/OAuth" class="mw-redirect" title="OAuth">OAuth</a> v2.0 authentificator
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libpthread.so" title="Property:libpthread.so">libpthread.so</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=POSIX&amp;action=edit&amp;redlink=1" class="new" title="POSIX (page does not exist)">POSIX</a> threading library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:librt.so" title="Property:librt.so">librt.so</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=POSIX&amp;action=edit&amp;redlink=1" class="new" title="POSIX (page does not exist)">POSIX</a> realtime extensions library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libslab_c%2B%2B.so" title="Property:libslab c++.so">libslab_c++.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>C++ slab allocator
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libspeedtest.so" title="Property:libspeedtest.so">libspeedtest.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Kernel speedtest <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libssl.so" title="Property:libssl.so">libssl.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=OpenSSL&amp;action=edit&amp;redlink=1" class="new" title="OpenSSL (page does not exist)">OpenSSL</a> implementations of <a href="../wiki/SSL" class="mw-redirect" title="SSL">SSL</a> and <a href="../wiki/TLS" class="mw-redirect" title="TLS">TLS</a>
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libsvctl.so" title="Property:libsvctl.so">libsvctl.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/supervisor" title="supervisor">supervisor</a> notification library
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libtiinterpreter.so" title="Property:libtiinterpreter.so">libtiinterpreter.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Preprocessor for <a href="../wiki/SSI-Files" title="SSI-Files">SSI-Files</a> by <a href="../w/index.php?title=TI&amp;action=edit&amp;redlink=1" class="new" title="TI (page does not exist)">TI</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libupnpdev.so" title="Property:libupnpdev.so">libupnpdev.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=UPnP&amp;action=edit&amp;redlink=1" class="new" title="UPnP (page does not exist)">UPnP</a> root device helper library
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libwdt.so" title="Property:libwdt.so">libwdt.so</a></b>
</td>
<td style="text-align:center;">27
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td><a href="../wiki/AVM-Watchdogs" title="AVM-Watchdogs">AVM-Watchdogs</a> management <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libwebkpiclient.so" title="Property:libwebkpiclient.so">libwebkpiclient.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/KPI" class="mw-redirect" title="KPI">KPI</a> sensor for system parts which use <a href="../wiki/HTTP" class="mw-redirect" title="HTTP">HTTP</a> / <a href="../wiki/HTTPS" title="HTTPS">HTTPS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libwebsrv.so" title="Property:libwebsrv.so">libwebsrv.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../wiki/HTTP" class="mw-redirect" title="HTTP">HTTP</a> / <a href="../wiki/HTTPS" title="HTTPS">HTTPS</a> webserver and tools.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libyajl.so" title="Property:libyajl.so">libyajl.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>Event-driven <a href="../w/index.php?title=JSON&amp;action=edit&amp;redlink=1" class="new" title="JSON (page does not exist)">JSON</a> parser
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libz.so" title="Property:libz.so">libz.so</a></b>
</td>
<td style="text-align:center;">31
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Zlib&amp;action=edit&amp;redlink=1" class="new" title="Zlib (page does not exist)">Zlib</a> compressor / decompressor
</td>
<td style="text-align:center;">Linux
</td></tr><tr><th scope="row" colspan="7">84 dependencies for this library
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this library for each model. Last update: 2024-10-08 05:00 GMT.<br><b>Showing all models using this library.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom/rtl)</code> label in the <code>Model</code> column shows which <a href="../w/index.php?title=CPU&amp;action=edit&amp;redlink=1" class="new" title="CPU (page does not exist)">CPU</a> is meant for <a href="../wiki/Multi-Linux" class="mw-redirect" title="Multi-Linux">Multi-Linux</a> models.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_4040" title="FRITZ!Box 4040">FRITZ!Box 4040</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">210k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4050" title="FRITZ!Box 4050">FRITZ!Box 4050</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4060" title="FRITZ!Box 4060">FRITZ!Box 4060</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">202k - 214k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">277k - 295k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (arm)
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">206k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5690_Pro" title="FRITZ!Box 5690 Pro">FRITZ!Box 5690 Pro</a></b> (arm)
</td>
<td style="text-align:center;"><b>7.62</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.39 - <b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k - 266k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.39 - <b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k - 266k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">222k - 274k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k - 274k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">246k - 274k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.39 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">230k - 274k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v1" title="FRITZ!Box 6820 LTE v1">FRITZ!Box 6820 LTE v1</a></b> (main)
</td>
<td style="text-align:center;"><b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">260k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v2" title="FRITZ!Box 6820 LTE v2">FRITZ!Box 6820 LTE v2</a></b> (main)
</td>
<td style="text-align:center;"><b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">260k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v3" title="FRITZ!Box 6820 LTE v3">FRITZ!Box 6820 LTE v3</a></b> (main)
</td>
<td style="text-align:center;">7.51 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">260k - 273k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">174k - 248k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">210k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">235k - 299k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">235k - 299k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>7.57</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">235k - 299k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;"><b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">278k - 295k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">210k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520" title="FRITZ!Box 7520">FRITZ!Box 7520</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.51</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">210k - 222k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (arm)
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">210k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">166k - 242k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">182k - 254k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b> (main)
</td>
<td style="text-align:center;">7.50 - <b>7.59</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">282k - 299k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b> (main)
</td>
<td style="text-align:center;"><b>7.59</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">299k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>7.90</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k - 325k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b> (main)
</td>
<td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">226k - 325k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7690" title="FRITZ!Box 7690">FRITZ!Box 7690</a></b>
</td>
<td style="text-align:center;">7.61 - <b>7.62</b>
</td>
<td>/usr/share/ctlmgr
</td>
<td style="text-align:center;">222k
</td></tr><tr><th scope="row" colspan="4">31 models use this library
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this library. Last update: 2024-10-08 06:53 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><b>usp_controller_deleted</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>7.81</b>
</td>
<td><b>usp_controller_id_changed</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_controllers_changed</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_exit</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_get_controller_status</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_init</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_notify_uimod_object_added</b>
</td></tr><tr><td style="text-align:center;">7.39 - <b>8.00</b>
</td>
<td><b>usp_notify_uimod_object_deleted</b>
</td></tr><tr><th scope="row" colspan="2">8 symbols for this library
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="libusp.so#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:libusp.so" title="Property:libusp.so">Property:libusp.so</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>l</h3>
<ul><li><a href="../wiki/libusp.so" class="mw-redirect" title="libusp.so">libusp.so</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q63ae2b0f0983.php">https://boxmatrix.info/w/index.php?title=Property:libusp.so&amp;oldid=176871</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:Shared-Libraries&amp;action=edit&amp;redlink=1" class="new" title="Category:Shared-Libraries (page does not exist)">Shared-Libraries</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:libusp.so">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:libusp.so&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:libusp.so&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:libusp.so&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Alibusp.so&amp;returntoquery=oldid%3D163941%26curid%3D61932%26diff%3D176871" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:libusp.so" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:libusp.so" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="../w/index.php?title=Property:libusp.so&amp;oldid=163941&amp;curid=61932&amp;diff=176871&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:libusp.so&amp;oldid=176871" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:libusp.so&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:libusp.so" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 8 October 2024, at 21:38.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.002},"limitreport":{"cputime":"0.266","walltime":"0.355","ppvisitednodes":{"value":4652,"limit":1000000},"ppgeneratednodes":{"value":9201,"limit":1000000},"postexpandincludesize":{"value":152101,"limit":4194304},"templateargumentsize":{"value":26624,"limit":4194304},"expansiondepth":{"value":11,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1470,"limit":5000000},"timingprofile":["100.00%  245.484      1 -total","100.00%  245.484      1 Template:SharedLibrary"," 99.50%  244.246      1 Template:Command"," 20.04%   49.202     84 Template:dependency"," 15.35%   37.677      1 Template:endpoint-listeners","  9.83%   24.140      1 Template:logs","  9.78%   24.020     31 Template:command_model","  5.11%   12.540      1 Template:Navi","  4.40%   10.812      4 Template:updated","  3.77%    9.261      1 Template:source"]},"cachereport":{"timestamp":"20241009020154","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1597});});</script></body></html>