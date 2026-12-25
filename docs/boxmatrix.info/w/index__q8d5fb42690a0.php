<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>libcore.so - Shared-Libraries - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:libcore.so","wgTitle":"libcore.so","wgCurRevisionId":176841,"wgRevisionId":176841,"wgArticleId":83645,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Shared-Libraries","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:libcore.so","wgRelevantArticleId":83645,"wgRequestId":"ZwX30rgnw@4dUZEyp3x@VQAAABA","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"dbnum":["3"],"firmw":["'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''","7.61 - '''8.00'''"],"symbol":["core_devicemode_get","core_devicemode_init","core_devicemode_is_supported","core_devicemode_iter_create","core_devicemode_iter_destroy","core_devicemode_iter_is_end_of_data","core_devicemode_iter_is_error","core_devicemode_iter_next","core_devicemode_set","core_devicemode_strerror","core_mac_addr_get","core_mac_addr_name_iter_create","core_mac_addr_name_iter_destroy","core_mac_addr_name_iter_is_end_of_data","core_mac_addr_name_iter_is_error","core_mac_addr_name_iter_next","core_mac_addr_strerror","core_mac_addr_to_str"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false,"wgDiffOldId":169090,"wgDiffNewId":176841});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.diff.styles":"ready","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@06zhnt7",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.diff.styles%7Cmediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,nofollow"/>
<meta name="description" content="libcore.so - Gathers the MAC addresses of the device and maintains its device mode. - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:libcore.so" href="../w/index.php?title=Special:ExportRDF/Property:libcore.so&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_libcore_so rootpage-Property_libcore_so skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 03:26, 9 October 2024" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:libcore.so</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><table class="diff diff-contentalign-left" data-mw="interface">
				<col class="diff-marker" />
				<col class="diff-content" />
				<col class="diff-marker" />
				<col class="diff-content" />
				<tr class="diff-title" lang="en">
				<td colspan="2" class="diff-otitle"><div id="mw-diff-otitle1"><strong><a href="../w/index.php?title=Property:libcore.so&amp;oldid=169090" title="Property:libcore.so">Revision as of 21:41, 15 April 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:libcore.so&amp;action=edit&amp;oldid=169090" title="Property:libcore.so">view source</a>)</span></strong></div><div id="mw-diff-otitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span></div><div id="mw-diff-otitle3"></div><div id="mw-diff-otitle5"></div><div id="mw-diff-otitle4"><a href="../w/index.php?title=Property:libcore.so&amp;diff=prev&amp;oldid=169090" title="Property:libcore.so" id="differences-prevlink">← Older edit</a></div></td>
				<td colspan="2" class="diff-ntitle"><div id="mw-diff-ntitle1"><strong><a href="../w/index.php?title=Property:libcore.so&amp;oldid=176841" title="Property:libcore.so">Latest revision as of 07:03, 8 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:libcore.so&amp;action=edit" title="Property:libcore.so">view source</a>)</span> </strong></div><div id="mw-diff-ntitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span> </div><div id="mw-diff-ntitle3"></div><div id="mw-diff-ntitle5"></div><div id="mw-diff-ntitle4">&#160;</div></td>
				</tr><tr><td colspan="4" class="diff-multi" lang="en">(6 intermediate revisions by the same user not shown)</td></tr><tr>
  <td colspan="2" class="diff-lineno">Line 2:</td>
  <td colspan="2" class="diff-lineno">Line 2:</td>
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
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>'''libcore.so''' <del class="diffchange diffchange-inline">collects</del> the [[MAC]] addresses of the device <del class="diffchange diffchange-inline">it's</del> <del class="diffchange diffchange-inline">running</del> <del class="diffchange diffchange-inline">on</del>.</div></td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>'''libcore.so''' <ins class="diffchange diffchange-inline">gathers</ins> the [[MAC]] addresses of the device <ins class="diffchange diffchange-inline">and</ins> <ins class="diffchange diffchange-inline">maintains</ins> <ins class="diffchange diffchange-inline">its {{c|device mode}}</ins>.</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
</tr>
<tr>
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>This covers addresses from {{c|/proc/sys/urlader/[[environment]]}} and from {{c|/proc/[[device-tree]]}}.</div></td>
  <td colspan="2" class="diff-empty">&#160;</td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>This '''[[MAC]] addresses''' are gathered by the {{c|core_mac_addr_*}} functions from:</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
</tr>
<tr>
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>The results can be viewed with the [[core-mac]] command.</div></td>
  <td colspan="2" class="diff-empty">&#160;</td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>* The [[Bootloader-Environment]] at {{c|/proc/sys/urlader/[[environment]]}} </div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>* {{c|/proc/[[device-tree]]}} which is a symlink to {{c|/sys/firmware/devicetree/base}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>The [[MAC]] addresses can be viewed with the commandline frontend [[core-mac]].</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>The '''{{c|device mode}}''' is maintained by the {{c|core_devicemode_*}} functions:</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>* The current {{c|device mode}} is read from or stored to {{c|/proc/sys/urlader/environ/'''[[dtbsuffix]]'''}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>* The available {{c|device modes}} are derived from {{c|/proc/sys/urlader/environ/[[HWRevision]]}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>* Currently only {{c|wan}} and {{c|fiber}} are possible {{c|device modes}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>The {{c|device mode}} can be maintained by the commandline frontend [[core-devicemode]].</div></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"></td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>}}</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>}}</div></td>
</tr>
</table><hr class='diff-hr' id='mw-oldid' />
		<h2 class='diff-currentversion-title'>Latest revision as of 07:03, 8 October 2024</h2>
<div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; libcore.so</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q9f9376cd0e58/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q0813c4bafdd1/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__qca17030f3f01/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__qfa4e102ecea7/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q4d5beb4d048c/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__qde3f5bcc4bcc/index.html" target="_blank">pl</a></span></span>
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
<p id="wikiseo3074"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>libcore.so</b>    -   type Lib</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qa75bbe78ff8b/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q21476bc359b9/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q63d26449020e/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q34fa5d1894b4/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q4dfe15063b01/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q15fb4c2329bc/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libraries</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>AVM</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/lib<br>Lab+Rel: /usr/lib
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 9.3k - 17.5k   -   Firmware: 7.61 - <b>8.00</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Gathers the <a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> addresses of the device and maintains its device mode.
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p><b>libcore.so</b> gathers the <a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> addresses of the device and maintains its <code>device mode</code>.
</p><p>This <b><a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> addresses</b> are gathered by the <code>core_mac_addr_*</code> functions from:
</p>
<ul><li>The <a href="../wiki/Bootloader-Environment" title="Bootloader-Environment">Bootloader-Environment</a> at <code>/proc/sys/urlader/<a href="../wiki/environment" class="mw-redirect" title="environment">environment</a></code></li>
<li><code>/proc/<a href="../wiki/device-tree" class="mw-redirect" title="device-tree">device-tree</a></code> which is a symlink to <code>/sys/firmware/devicetree/base</code></li></ul><p>The <a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> addresses can be viewed with the commandline frontend <a href="../wiki/core-mac" class="mw-redirect" title="core-mac">core-mac</a>.
</p><p>The <b><code>device mode</code></b> is maintained by the <code>core_devicemode_*</code> functions:
</p>
<ul><li>The current <code>device mode</code> is read from or stored to <code>/proc/sys/urlader/environ/<b><a href="../wiki/dtbsuffix" class="mw-redirect" title="dtbsuffix">dtbsuffix</a></b></code></li></ul><ul><li>The available <code>device modes</code> are derived from <code>/proc/sys/urlader/environ/<a href="../wiki/HWRevision" title="HWRevision">HWRevision</a></code></li>
<li>Currently only <code>wan</code> and <code>fiber</code> are possible <code>device modes</code></li></ul><p>The <code>device mode</code> can be maintained by the commandline frontend <a href="../wiki/core-devicemode" class="mw-redirect" title="core-devicemode">core-devicemode</a>.  
</p>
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
<td style="text-align:center;">9
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>Dynamic linker / loader
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libc.so" title="Property:libc.so">libc.so</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Standard C library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libar7cfg.so" title="Property:libar7cfg.so">libar7cfg.so</a></b>
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/ar7.cfg" title="ar7.cfg">ar7.cfg</a> and many more.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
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
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmluautils.so" title="Property:libavmluautils.so">libavmluautils.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Utility <a href="../w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexus_tab.so" title="Property:libavmnexus tab.so">libavmnexus_tab.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/avmnexus.cfg" class="mw-redirect" title="avmnexus.cfg">avmnexus.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmnexusmail.so" title="Property:libavmnexusmail.so">libavmnexusmail.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Push-Mail&amp;action=edit&amp;redlink=1" class="new" title="Push-Mail (page does not exist)">Push-Mail</a> across a <a href="../wiki/Mesh" title="Mesh">Mesh</a> network
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libavmrrdtoolapi.so" title="Property:libavmrrdtoolapi.so">libavmrrdtoolapi.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> wrapping <a href="../wiki/rrdtool" title="rrdtool">rrdtool</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxenv.so" title="Property:libboxenv.so">libboxenv.so</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/rc.conf" class="mw-redirect" title="rc.conf">rc.conf</a> enhanced <a href="../wiki/Config-Environment" title="Config-Environment">Config-Environment</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libboxlib.so" title="Property:libboxlib.so">libboxlib.so</a></b>
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Box status, logging and statistics functions
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcfgimpexp.so" title="Property:libcfgimpexp.so">libcfgimpexp.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> for configuration import and export.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcli_menus.so" title="Property:libcli menus.so">libcli_menus.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcm.so" title="Property:libcm.so">libcm.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> / <a href="../wiki/cm_logic" class="mw-redirect" title="cm logic">cm_logic</a> messaging <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcmapi.so" title="Property:libcmapi.so">libcmapi.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> library for <a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> and its plugins.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libcmquery.so" title="Property:libcmquery.so">libcmquery.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Asynchronous <a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> query
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libdocsisavmconf.so" title="Property:libdocsisavmconf.so">libdocsisavmconf.so</a></b>
</td>
<td style="text-align:center;">6
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Puma
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libemailservice.so" title="Property:libemailservice.so">libemailservice.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>7.63</b>
</td>
<td><a href="../wiki/Email" title="Email">Email</a> sender using <a href="../wiki/mailer" title="mailer">mailer</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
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
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libextswitch.so" title="Property:libextswitch.so">libextswitch.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libextswitch_lantiq.so" title="Property:libextswitch lantiq.so">libextswitch_lantiq.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfbconf.so" title="Property:libfbconf.so">libfbconf.so</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to hardcoded <a href="../wiki/fbconf.cfg" class="mw-redirect" title="fbconf.cfg">fbconf.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfbqos.so" title="Property:libfbqos.so">libfbqos.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfon.so" title="Property:libfon.so">libfon.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=Telephony&amp;action=edit&amp;redlink=1" class="new" title="Telephony (page does not exist)">Telephony</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwsign.so" title="Property:libfwsign.so">libfwsign.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>7.63</b>
</td>
<td>Firmware signature validation
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwupdate.so" title="Property:libfwupdate.so">libfwupdate.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libfwupdatetrace.so" title="Property:libfwupdatetrace.so">libfwupdatetrace.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/TFFS-Configuration" title="TFFS-Configuration">TFFS-Configuration</a> <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to <a href="../wiki/fwupdatetrace.cfg" class="mw-redirect" title="fwupdatetrace.cfg">fwupdatetrace.cfg</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libikev1.so" title="Property:libikev1.so">libikev1.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=IPSec&amp;action=edit&amp;redlink=1" class="new" title="IPSec (page does not exist)">IPSec</a> <a href="../w/index.php?title=IKE&amp;action=edit&amp;redlink=1" class="new" title="IKE (page does not exist)">IKE</a> v1 protocol (RFC-2409)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libikev2.so" title="Property:libikev2.so">libikev2.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=IPSec&amp;action=edit&amp;redlink=1" class="new" title="IPSec (page does not exist)">IPSec</a> <a href="../w/index.php?title=IKE&amp;action=edit&amp;redlink=1" class="new" title="IKE (page does not exist)">IKE</a> v2 protocol (RFC-4306)
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libjuisclient.so" title="Property:libjuisclient.so">libjuisclient.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Update-Search&amp;action=edit&amp;redlink=1" class="new" title="Update-Search (page does not exist)">Update-Search</a> - second generation - <a href="../w/index.php?title=JUIS&amp;action=edit&amp;redlink=1" class="new" title="JUIS (page does not exist)">JUIS</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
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
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libluaevent.so" title="Property:libluaevent.so">libluaevent.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a> for event handling
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmailbuilder.so" title="Property:libmailbuilder.so">libmailbuilder.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library and <a href="../w/index.php?title=Lua-Library&amp;action=edit&amp;redlink=1" class="new" title="Lua-Library (page does not exist)">Lua-Library</a> for creating <a href="../w/index.php?title=Push-Mail&amp;action=edit&amp;redlink=1" class="new" title="Push-Mail (page does not exist)">Push-Mail</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmonitorapi.so" title="Property:libmonitorapi.so">libmonitorapi.so</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmove_nw_d.so" title="Property:libmove nw d.so">libmove_nw_d.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/moved" title="moved">moved</a> plugin library for destination <a href="../w/index.php?title=Network&amp;action=edit&amp;redlink=1" class="new" title="Network (page does not exist)">Network</a> import
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmove_nw_s.so" title="Property:libmove nw s.so">libmove_nw_s.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/moved" title="moved">moved</a> plugin library for source <a href="../w/index.php?title=Network&amp;action=edit&amp;redlink=1" class="new" title="Network (page does not exist)">Network</a> export
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmoved.so" title="Property:libmoved.so">libmoved.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/moved" title="moved">moved</a> service.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libmovetrace.so" title="Property:libmovetrace.so">libmovetrace.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libphy11g.so" title="Property:libphy11g.so">libphy11g.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a> to the <a href="../wiki/PHY11G" class="mw-redirect" title="PHY11G">PHY11G</a> Single Port Gigabit Ethernet PHY.
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libphy211.so" title="Property:libphy211.so">libphy211.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libspeedtest.so" title="Property:libspeedtest.so">libspeedtest.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Kernel speedtest <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libticc.so" title="Property:libticc.so">libticc.so</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/Puma5" class="mw-redirect" title="Puma5">Puma5</a> / <a href="../wiki/Puma6" class="mw-redirect" title="Puma6">Puma6</a> / <a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a> core communication <a href="../w/index.php?title=API&amp;action=edit&amp;redlink=1" class="new" title="API (page does not exist)">API</a>
</td>
<td style="text-align:center;">Puma
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libtr064.so" title="Property:libtr064.so">libtr064.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=TR-064&amp;action=edit&amp;redlink=1" class="new" title="TR-064 (page does not exist)">TR-064</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libtr069.so" title="Property:libtr069.so">libtr069.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=TR-069&amp;action=edit&amp;redlink=1" class="new" title="TR-069 (page does not exist)">TR-069</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libuser.so" title="Property:libuser.so">libuser.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=Box-User&amp;action=edit&amp;redlink=1" class="new" title="Box-User (page does not exist)">Box-User</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libusp.so" title="Property:libusp.so">libusp.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a> plugin library for <a href="../w/index.php?title=TR-369&amp;action=edit&amp;redlink=1" class="new" title="TR-369 (page does not exist)">TR-369</a> / <a href="../w/index.php?title=USP&amp;action=edit&amp;redlink=1" class="new" title="USP (page does not exist)">USP</a> configuration
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libvoipkpi.so" title="Property:libvoipkpi.so">libvoipkpi.so</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/VoIP" class="mw-redirect" title="VoIP">VoIP</a> quality <a href="../wiki/KPI" class="mw-redirect" title="KPI">KPI</a> collector for <a href="../wiki/voipkpid" title="voipkpid">voipkpid</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:allcfgconv" title="Property:allcfgconv">allcfgconv</a></b>
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Converts or changes <a href="../wiki/AVM" class="mw-redirect" title="AVM">AVM</a> config files.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ar7cfg_addbadguys" title="Property:ar7cfg addbadguys">ar7cfg_addbadguys</a></b>
</td>
<td style="text-align:center;">12
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Adds a hardcoded list of 'badguy' <a href="../wiki/IP" class="mw-redirect" title="IP">IP</a> blocks to <a href="../wiki/ar7.cfg" title="ar7.cfg">ar7.cfg</a> to ban them.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ar7cfgctl_(avmcmd)" title="Property:ar7cfgctl (avmcmd)">ar7cfgctl</a></b> (avmcmd)
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Read or write values in <a href="../wiki/AVM" class="mw-redirect" title="AVM">AVM</a> config files (<a href="../wiki/ar7.cfg" title="ar7.cfg">ar7.cfg</a>).
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ar7cfgget" title="Property:ar7cfgget">ar7cfgget</a></b>
</td>
<td style="text-align:center;">19
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Get abstract value from ar7 configuration.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ar7login" title="Property:ar7login">ar7login</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Start a new shell session (ie. for <a href="../wiki/telnetd" title="telnetd">telnetd</a>) for local login.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:assetsd_(avmcmd)" title="Property:assetsd (avmcmd)">assetsd</a></b> (avmcmd)
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Asset-Bundle&amp;action=edit&amp;redlink=1" class="new" title="Asset-Bundle (page does not exist)">Asset-Bundles</a> package-management daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:avmcounterd_(avmcmd)" title="Property:avmcounterd (avmcmd)">avmcounterd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=RRDtool&amp;action=edit&amp;redlink=1" class="new" title="RRDtool (page does not exist)">RRDtool</a> based data logging daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:avmike_(avmcmd)" title="Property:avmike (avmcmd)">avmike</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=ISAKMP&amp;action=edit&amp;redlink=1" class="new" title="ISAKMP (page does not exist)">ISAKMP</a> / <a href="../w/index.php?title=IPSec&amp;action=edit&amp;redlink=1" class="new" title="IPSec (page does not exist)">IPSec</a> negotiation server / proxy.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:avmnexusd_(avmcmd)" title="Property:avmnexusd (avmcmd)">avmnexusd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/Mesh" title="Mesh">Mesh</a> configuration peering daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:avmntpd_(avmcmd)" title="Property:avmntpd (avmcmd)">avmntpd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/SNTP" class="mw-redirect" title="SNTP">SNTP</a> client daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:captive_pic" title="Property:captive pic">captive_pic</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Hotspot&amp;action=edit&amp;redlink=1" class="new" title="Hotspot (page does not exist)">Hotspot</a> captive portal picture upload <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:capture_notimeout_(avmcmd)" title="Property:capture notimeout (avmcmd)">capture_notimeout</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Packet capture <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:cloudmsgd_(avmcmd)" title="Property:cloudmsgd (avmcmd)">cloudmsgd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Remote message peering daemon for <a href="../wiki/AVM" class="mw-redirect" title="AVM">AVM</a> <a href="../wiki/Smartphone-Apps" title="Smartphone-Apps">Smartphone-Apps</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:contfiltd_(avmcmd)" title="Property:contfiltd (avmcmd)">contfiltd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Content and <a href="../wiki/URL" title="URL">URL</a> filtering transparent proxy
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:core-devicemode" title="Property:core-devicemode">core-devicemode</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Gets or sets the active device mode or lists the modes the device has.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:core-mac" title="Property:core-mac">core-mac</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Get <a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> address information in a platform agnostic way.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ctlmgr_(avmcmd)" title="Property:ctlmgr (avmcmd)">ctlmgr</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>System meta daemon also serving the <a href="../wiki/Webinterface" title="Webinterface">Webinterface</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ctlmgr_ctl_(avmcmd)" title="Property:ctlmgr ctl (avmcmd)">ctlmgr_ctl</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Reads or writes configuration values using <a href="../wiki/ctlmgr" title="ctlmgr">ctlmgr</a>'s <a href="../wiki/UI-Modules" title="UI-Modules">UI-Modules</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:ddnsd_(avmcmd)" title="Property:ddnsd (avmcmd)">ddnsd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/DynDNS" class="mw-redirect" title="DynDNS">DynDNS</a> daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:device_updatecheck_(avmcmd)" title="Property:device updatecheck (avmcmd)">device_updatecheck</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Search for (own and peripheral) updates.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:deviceinfod_(avmcmd)" title="Property:deviceinfod (avmcmd)">deviceinfod</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/MAC" class="mw-redirect" title="MAC">MAC</a> address collection and synchronization daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:docsisavmconfquery" title="Property:docsisavmconfquery">docsisavmconfquery</a></b>
</td>
<td style="text-align:center;">6
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Puma
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:dsld_(avmcmd)" title="Property:dsld (avmcmd)">dsld</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Internet&amp;action=edit&amp;redlink=1" class="new" title="Internet (page does not exist)">Internet</a> routing daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:eventadd" title="Property:eventadd">eventadd</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Sends an event to the <a href="../w/index.php?title=Event-Log&amp;action=edit&amp;redlink=1" class="new" title="Event-Log (page does not exist)">Event-Log</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:eventsdump" title="Property:eventsdump">eventsdump</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Lists the <a href="../w/index.php?title=Event-Log&amp;action=edit&amp;redlink=1" class="new" title="Event-Log (page does not exist)">Event-Log</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:extswitch_init_(chipcmd)" title="Property:extswitch init (chipcmd)">extswitch_init</a></b> (chipcmd)
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">Puma
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:extswitch_watch_(avmcmd)" title="Property:extswitch watch (avmcmd)">extswitch_watch</a></b> (avmcmd)
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>TODO
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:firmwarecfg" title="Property:firmwarecfg">firmwarecfg</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>File transfer <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a> for the <a href="../wiki/Webinterface" title="Webinterface">Webinterface</a> also callable from <a href="../w/index.php?title=Shell&amp;action=edit&amp;redlink=1" class="new" title="Shell (page does not exist)">Shell</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:fwstream" title="Property:fwstream">fwstream</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>Firmware <a href="../wiki/tar" class="mw-redirect" title="tar">tar</a> image stream length clipper.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:fwupdate" title="Property:fwupdate">fwupdate</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>Commandline Firmware updater and more.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:fwupdate_checkpoint" title="Property:fwupdate checkpoint">fwupdate_checkpoint</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Set a custom checkpoint in <a href="../wiki/fwupdatetrace.cfg" class="mw-redirect" title="fwupdatetrace.cfg">fwupdatetrace.cfg</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:getprivkeypass" title="Property:getprivkeypass">getprivkeypass</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Prints the default password for loading an encrypted PEM certificate for <a href="../wiki/FTPS" class="mw-redirect" title="FTPS">FTPS</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:httpsdl" title="Property:httpsdl">httpsdl</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>7.63</b>
</td>
<td><a href="../wiki/HTTPS" title="HTTPS">HTTPS</a> downloader similar to <a href="../wiki/wget" class="mw-redirect" title="wget">wget</a> for <a href="../w/index.php?title=TR-069&amp;action=edit&amp;redlink=1" class="new" title="TR-069 (page does not exist)">TR-069</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:l2tpv3d_(avmcmd)" title="Property:l2tpv3d (avmcmd)">l2tpv3d</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Layer 2 tunneling protocol v3 daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:latencyd_(avmcmd)" title="Property:latencyd (avmcmd)">latencyd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=WAN&amp;action=edit&amp;redlink=1" class="new" title="WAN (page does not exist)">WAN</a> / <a href="../w/index.php?title=LAN&amp;action=edit&amp;redlink=1" class="new" title="LAN (page does not exist)">LAN</a> / neighbour Flow Latency Monitoring daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:letsencrypt_(avmcmd)" title="Property:letsencrypt (avmcmd)">letsencrypt</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Let's Encrypt certificate updater.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:luacgi_(avmcmd)" title="Property:luacgi (avmcmd)">luacgi</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Lua&amp;action=edit&amp;redlink=1" class="new" title="Lua (page does not exist)">Lua</a> interpreter <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:luavar" title="Property:luavar">luavar</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=Lua&amp;action=edit&amp;redlink=1" class="new" title="Lua (page does not exist)">Lua</a> commandline interpreter.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:mailer_(avmcmd)" title="Property:mailer (avmcmd)">mailer</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/SMTP" class="mw-redirect" title="SMTP">SMTP</a> / <a href="../wiki/SMTPS" class="mw-redirect" title="SMTPS">SMTPS</a> system <a href="../w/index.php?title=MTA&amp;action=edit&amp;redlink=1" class="new" title="MTA (page does not exist)">MTA</a> to send <a href="../wiki/Email" title="Email">Email</a>
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:moved_(avmcmd)" title="Property:moved (avmcmd)">moved</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/Box-Move" class="mw-redirect" title="Box-Move">Box-Move</a> daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:multid_(avmcmd)" title="Property:multid (avmcmd)">multid</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=LAN&amp;action=edit&amp;redlink=1" class="new" title="LAN (page does not exist)">LAN</a> management daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:nasupload_notimeout" title="Property:nasupload notimeout">nasupload_notimeout</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>File transfer <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a> for the <a href="../wiki/NAS" class="mw-redirect" title="NAS">NAS</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:pumaglued_(avmcmd)" title="Property:pumaglued (avmcmd)">pumaglued</a></b> (avmcmd)
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/Inter-CPU" title="Inter-CPU">Inter-CPU</a> connector for the <a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a> side of <a href="../wiki/Puma6" class="mw-redirect" title="Puma6">Puma6</a> / <a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a> models.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:pumaupdatetrace_(avmcmd)" title="Property:pumaupdatetrace (avmcmd)">pumaupdatetrace</a></b> (avmcmd)
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Daemon receiving update status infor on <a href="../wiki/Puma6" class="mw-redirect" title="Puma6">Puma6</a> / <a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a> models (<a href="../wiki/ATOM" title="ATOM">ATOM</a>).<br></td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:scgi_server_(avmcmd)" title="Property:scgi server (avmcmd)">scgi_server</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Daemon to speed up <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a> for the <a href="../w/index.php?title=REST-API&amp;action=edit&amp;redlink=1" class="new" title="REST-API (page does not exist)">REST-API</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showdsldstat" title="Property:showdsldstat">showdsldstat</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing internet connections, <a href="../w/index.php?title=PVC&amp;action=edit&amp;redlink=1" class="new" title="PVC (page does not exist)">PVCs</a> or <a href="../w/index.php?title=VLAN&amp;action=edit&amp;redlink=1" class="new" title="VLAN (page does not exist)">VLANs</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showfbconf" title="Property:showfbconf">showfbconf</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing <a href="../wiki/fbconf.cfg" class="mw-redirect" title="fbconf.cfg">fbconf.cfg</a> in interpreted human readable form.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showinetstat" title="Property:showinetstat">showinetstat</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing upstream and downstram bandwidth history.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showneighbours" title="Property:showneighbours">showneighbours</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">7.61 - <b>7.62</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing alllowed subnets, neighbours and their pathes.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showonlinestat" title="Property:showonlinestat">showonlinestat</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing the internet volume counter stats.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:showvoipdstat" title="Property:showvoipdstat">showvoipdstat</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing all registered <a href="../wiki/VoIP" class="mw-redirect" title="VoIP">VoIP</a> numbers.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:speedtest_(avmcmd)" title="Property:speedtest (avmcmd)">speedtest</a></b> (avmcmd)
</td>
<td style="text-align:center;">12
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td><a href="../w/index.php?title=Speedtest&amp;action=edit&amp;redlink=1" class="new" title="Speedtest (page does not exist)">Speedtest</a> - Measure throughput
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:tcppeerlocation" title="Property:tcppeerlocation">tcppeerlocation</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Check for source (homenet or internet) of peer of a TCP connection
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:timetracedump" title="Property:timetracedump">timetracedump</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>7.63</b>
</td>
<td>Possible future <a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a> helper showing <a href="../w/index.php?title=TimeTrace&amp;action=edit&amp;redlink=1" class="new" title="TimeTrace (page does not exist)">TimeTrace</a> dumps.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:tr064cgi" title="Property:tr064cgi">tr064cgi</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=TR-064&amp;action=edit&amp;redlink=1" class="new" title="TR-064 (page does not exist)">TR-064</a> <a href="../w/index.php?title=CGI&amp;action=edit&amp;redlink=1" class="new" title="CGI (page does not exist)">CGI</a> program.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:tr069fwupdate" title="Property:tr069fwupdate">tr069fwupdate</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">7.61 - <b>7.63</b>
</td>
<td><a href="../w/index.php?title=TR-069&amp;action=edit&amp;redlink=1" class="new" title="TR-069 (page does not exist)">TR-069</a> <a href="../w/index.php?title=Firmware&amp;action=edit&amp;redlink=1" class="new" title="Firmware (page does not exist)">Firmware</a> updater and more.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:untrustedd_(avmcmd)" title="Property:untrustedd (avmcmd)">untrustedd</a></b> (avmcmd)
</td>
<td style="text-align:center;">13
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/ASEC" class="mw-redirect" title="ASEC">ASEC</a> database server daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:upnpd_(avmcmd)" title="Property:upnpd (avmcmd)">upnpd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=UPnP&amp;action=edit&amp;redlink=1" class="new" title="UPnP (page does not exist)">UPnP</a> server daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:usermand2" title="Property:usermand2">usermand2</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>User magager daemon, parental control, new version.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:voipd_(avmcmd)" title="Property:voipd (avmcmd)">voipd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/VoIP" class="mw-redirect" title="VoIP">VoIP</a> daemon, also performs <a href="../w/index.php?title=T.38&amp;action=edit&amp;redlink=1" class="new" title="T.38 (page does not exist)">T.38</a> <a href="../wiki/Fax" class="mw-redirect" title="Fax">Fax</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:voipkpid_(avmcmd)" title="Property:voipkpid (avmcmd)">voipkpid</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../wiki/VoIP" class="mw-redirect" title="VoIP">VoIP</a> quality <a href="../wiki/KPI" class="mw-redirect" title="KPI">KPI</a> collector daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:vpnd_(avmcmd)" title="Property:vpnd (avmcmd)">vpnd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=VPN&amp;action=edit&amp;redlink=1" class="new" title="VPN (page does not exist)">VPN</a> daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:webget" title="Property:webget">webget</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>Universal downloader similar to <a href="../wiki/wget" class="mw-redirect" title="wget">wget</a>.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:wland_(avmcmd)" title="Property:wland (avmcmd)">wland</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><a href="../w/index.php?title=WLAN&amp;action=edit&amp;redlink=1" class="new" title="WLAN (page does not exist)">WLAN</a> configuration daemon.
</td>
<td style="text-align:center;">AVM
</td></tr><tr><td>Required by
</td>
<td style="text-align:center;">cmd
</td>
<td><b><a href="../wiki/Property:wsdd_(avmcmd)" title="Property:wsdd (avmcmd)">wsdd</a></b> (avmcmd)
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td>Web Services Discovery (<a href="../w/index.php?title=WS-Discovery&amp;action=edit&amp;redlink=1" class="new" title="WS-Discovery (page does not exist)">WS-Discovery</a>) daemon
</td>
<td style="text-align:center;">AVM
</td></tr><tr><th scope="row" colspan="7">111 dependencies for this library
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
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4050" title="FRITZ!Box 4050">FRITZ!Box 4050</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">13.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (arm)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (prx)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k - 9.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5690_Pro" title="FRITZ!Box 5690 Pro">FRITZ!Box 5690 Pro</a></b> (arm)
</td>
<td style="text-align:center;"><b>7.62</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.3k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5690_Pro" title="FRITZ!Box 5690 Pro">FRITZ!Box 5690 Pro</a></b> (rtl)
</td>
<td style="text-align:center;"><b>7.62</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;"><b>8.00</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.90 - <b>8.00</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">13.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (arm)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">13.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.5k - 13.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">13.4k - 17.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (arm)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;"><b>8.00</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b> (main)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.4k - 9.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b> (main)
</td>
<td style="text-align:center;"><b>8.00</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7690" title="FRITZ!Box 7690">FRITZ!Box 7690</a></b>
</td>
<td style="text-align:center;">7.61 - <b>7.62</b>
</td>
<td>/usr/lib
</td>
<td style="text-align:center;">9.3k
</td></tr><tr><th scope="row" colspan="4">21 models use this library
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this library. Last update: 2024-10-08 06:53 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_init</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_is_supported</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_iter_create</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_iter_destroy</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_iter_is_end_of_data</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_iter_is_error</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_iter_next</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_set</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>core_devicemode_strerror</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_get</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_name_iter_create</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_name_iter_destroy</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_name_iter_is_end_of_data</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_name_iter_is_error</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_name_iter_next</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_strerror</b>
</td></tr><tr><td style="text-align:center;">7.61 - <b>8.00</b>
</td>
<td><b>core_mac_addr_to_str</b>
</td></tr><tr><th scope="row" colspan="2">18 symbols for this library
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="libcore.so#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:libcore.so" title="Property:libcore.so">Property:libcore.so</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>l</h3>
<ul><li><a href="../wiki/libcore.so" class="mw-redirect" title="libcore.so">libcore.so</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q4a06fcd0f97f.php">https://boxmatrix.info/w/index.php?title=Property:libcore.so&amp;oldid=176841</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:Shared-Libraries&amp;action=edit&amp;redlink=1" class="new" title="Category:Shared-Libraries (page does not exist)">Shared-Libraries</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:libcore.so">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:libcore.so&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:libcore.so&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:libcore.so&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Alibcore.so&amp;returntoquery=diff%3D176841%26oldid%3D169090%26curid%3D83645" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:libcore.so" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:libcore.so" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="../w/index.php?title=Property:libcore.so&amp;diff=176841&amp;oldid=169090&amp;curid=83645&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:libcore.so&amp;oldid=176841" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:libcore.so&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:libcore.so" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 8 October 2024, at 07:03.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.271","walltime":"0.330","ppvisitednodes":{"value":5160,"limit":1000000},"ppgeneratednodes":{"value":9467,"limit":1000000},"postexpandincludesize":{"value":163029,"limit":4194304},"templateargumentsize":{"value":17898,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1473,"limit":5000000},"timingprofile":["100.00%  201.896      1 -total","100.00%  201.896      1 Template:SharedLibrary"," 99.17%  200.228      1 Template:Command"," 44.90%   90.649    111 Template:dependency","  8.06%   16.272     21 Template:command_model","  3.19%    6.447     18 Template:command_symbol","  3.04%    6.145      1 Template:Navi","  2.62%    5.285      3 Template:updated","  2.20%    4.435      1 Template:seo","  1.23%    2.474      1 Template:Navi-Sections"]},"cachereport":{"timestamp":"20241009032611","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1253});});</script></body></html>