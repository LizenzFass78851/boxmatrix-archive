<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>rmnet_ctl.ko - Kernel-Modules - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:rmnet_ctl.ko","wgTitle":"rmnet ctl.ko","wgCurRevisionId":176791,"wgRevisionId":176791,"wgArticleId":89399,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["GPL-Browsers","Kernel-Modules","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:rmnet_ctl.ko","wgRelevantArticleId":89399,"wgRequestId":"ZwSCKoHFnA1hEi5616dx3QAAAAY","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":[],"wgPageFormsEDSettings":null,"wgAmericanDates":false,"wgDiffOldId":176745,"wgDiffNewId":176791});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.diff.styles":"ready","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@0azudnw",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.diff.styles%7Cmediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,nofollow"/>
<meta name="description" content="rmnet_ctl.ko - RmNet Control driver (GPL) - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:rmnet ctl.ko" href="../w/index.php?title=Special:ExportRDF/Property:rmnet_ctl.ko&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_rmnet_ctl_ko rootpage-Property_rmnet_ctl_ko skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 00:51, 8 October 2024" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:rmnet ctl.ko</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><table class="diff diff-contentalign-left" data-mw="interface">
				<col class="diff-marker" />
				<col class="diff-content" />
				<col class="diff-marker" />
				<col class="diff-content" />
				<tr class="diff-title" lang="en">
				<td colspan="2" class="diff-otitle"><div id="mw-diff-otitle1"><strong><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;oldid=176745" title="Property:rmnet ctl.ko">Revision as of 11:45, 6 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;action=edit&amp;oldid=176745" title="Property:rmnet ctl.ko">view source</a>)</span></strong></div><div id="mw-diff-otitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span></div><div id="mw-diff-otitle3"> <span class="comment">(Created page with &quot;{{KernelModule}}&quot;)</span></div><div id="mw-diff-otitle5"></div><div id="mw-diff-otitle4">&#160;</div></td>
				<td colspan="2" class="diff-ntitle"><div id="mw-diff-ntitle1"><strong><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;oldid=176791" title="Property:rmnet ctl.ko">Latest revision as of 22:03, 6 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;action=edit" title="Property:rmnet ctl.ko">view source</a>)</span> </strong></div><div id="mw-diff-ntitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span> </div><div id="mw-diff-ntitle3"></div><div id="mw-diff-ntitle5"></div><div id="mw-diff-ntitle4">&#160;</div></td>
				</tr><tr>
  <td colspan="2" class="diff-lineno">Line 1:</td>
  <td colspan="2" class="diff-lineno">Line 1:</td>
</tr>
<tr>
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>{{KernelModule<del class="diffchange diffchange-inline">}}</del></div></td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>{{KernelModule</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>| Goto = {{go|GPL-Browser}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>| Details =</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>todo</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>{{gplbrowser}}</div></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"></td>
</tr>
<tr>
  <td colspan="2" class="diff-empty">&#160;</td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>}}</div></td>
</tr>
</table><hr class='diff-hr' id='mw-oldid' />
		<h2 class='diff-currentversion-title'>Latest revision as of 22:03, 6 October 2024</h2>
<div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; rmnet_ctl.ko</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q1223f5522553/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__qa62928523adb/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q3421f59e8a68/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__qfd397208bceb/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__qc705cf14ccbc/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q9d5b6424aa5f/index.html" target="_blank">pl</a></span></span>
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
<td align="left"><a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libs</a>
</td>
<td align="left"><b><a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Mods</a></b>
</td>
<td align="right"><a href="../wiki/Commands-Research" title="Commands-Research">Research</a>
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="Kernel-Module">Kernel-Module</span></h2><p>
Note that Kernel 2.4 and builtin <code>*.o</code> modules have been renamed to <code>*.ko</code> for an easier comparison.</p><p id="wikiseod493"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>rmnet_ctl.ko</b>    -   type Mod</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q36d6612d5439/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qed4baa547cb6/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q9b01e59251c3/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q682e8e591fbc/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q938931b8a00d/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1cc48af49f61/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Modules</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>Qualcomm</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: <br>Lab+Rel: ./kernel/drivers/soc/qcom/rmnet_ctl
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: &lt;builtin&gt;   -   Firmware: <b>7.90</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">RmNet Control driver (GPL)
</td></tr></tbody></table><p><b>Goto:   <a href="#GPL-Browser">GPL-Browser</a>  -  <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p>todo
</p>
<span class="mw-headline"> <h2><span class="mw-headline" id="GPL-Browser">GPL-Browser</span></h2> </span>
<p>Daily updated index of all rmnet_ctl.ko code findings on the <b><a href="../wiki/GPL-Browser" title="GPL-Browser">GPL-Browser</a></b>. Last update: 2024-10-07 13:30 GMT.<br>
The <code>Files</code> header attempts to list the files which belong to this module. Useful if a directory contains multiple modules.<br>
The <code>Browse</code> column points to the <code>Path</code>  of the <code>Makefile</code> referring this code on the <b><span class="plainlinks"><a rel="nofollow" class="external text" href="../index.html">gpl.boxmatrix.info</a></span></b> service.<br>
The <code>SoC</code> column lists the <a href="../wiki/Chip-Codenames" title="Chip-Codenames">Chip-Codenames</a>, the <code>Model</code> column lists the nicks of the <a href="../wiki/Box-Models" title="Box-Models">Box-Models</a>.<br>
The <code>Diff</code> column links the comparison of the AVM Kernel to the pristine original from Kernel.org.<br>
The <code>Download</code> column links the full tarball the respective directory content is extracted from.<br>
The presence of the source does not mean it fits the respective model and architecture. See the <a href="#Model-Matrix">Model-Matrix</a> where it's used.<br>
Note that this list matches module names with hyphen (<code>-</code>) and underscore (<code>_</code>) exchangeable, same as <a href="../wiki/modprobe" title="modprobe">modprobe</a> does.
</p>
<table class="wikitable sortable plainlinks"><tbody><tr><th scope="row" colspan="9" style="text-align:left; font-weight: normal;"><b>Files:</b> rmnet_ctl.c, rmnet_ctl_client.c, rmnet_ctl_mhi.c
</th></tr><tr><th>Browse
</th>
<th>Path
</th>
<th>Makefile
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
</th></tr><tr><td><b><a rel="nofollow" class="external text" href="../dakota-7530ac-750/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/index.html">dakota-7530ac-750</a></b>
</td>
<td>linux-4.4.271/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dakota-7530ac-750/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Dakota" class="mw-redirect" title="Dakota">Dakota</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7530ac" class="mw-redirect" title="7530ac">7530ac</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dakota-7530ac-750/listings/dakota-7530ac-750-linux-4.4.271-diff.html">4.4.271</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7530/source-files-FRITZ.Box_7530-cortexa9-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-729/linux-4.4.60/drivers/soc/qcom/rmnet_ctl/index.html">hawkeye-5590-729</a></b>
</td>
<td>linux-4.4.60/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-729/linux-4.4.60/drivers/soc/qcom/rmnet_ctl/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Hawkeye" class="mw-redirect" title="Hawkeye">Hawkeye</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/5590" class="mw-redirect" title="5590">5590</a>
</td>
<td style="text-align:center;">7.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-729/listings/hawkeye-5590-729-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-750/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/index.html">hawkeye-5590-750</a></b>
</td>
<td>linux-4.4.271/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-750/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Hawkeye" class="mw-redirect" title="Hawkeye">Hawkeye</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/5590" class="mw-redirect" title="5590">5590</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-750/listings/hawkeye-5590-750-linux-4.4.271-diff.html">4.4.271</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5590-fiber/source-files-FRITZ.Box_5590_Fiber-qcaarmv8-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../maple-fsgw-759/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/index.html">maple-fsgw-759</a></b>
</td>
<td>linux-4.4.271/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../maple-fsgw-759/linux-4.4.271/drivers/soc/qcom/rmnet_ctl/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Maple" class="mw-redirect" title="Maple">Maple</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/fsgw" class="mw-redirect" title="fsgw">fsgw</a>
</td>
<td style="text-align:center;">7.59
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../maple-fsgw-759/listings/maple-fsgw-759-linux-4.4.271-diff.html">4.4.271</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzdect/fritzsmart-gateway/source-files-FRITZ.Smart_Gateway-07.59.tar.gz">Download</a>
</td></tr><tr><th scope="row" colspan="9">4 directories containing rmnet_ctl.ko source code
</th></tr></tbody></table><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this module. Last update: 2024-10-07 06:43 GMT.<br>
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
</th></tr><tr><td>Enabled by
</td>
<td style="text-align:center;">kcfg
</td>
<td><b><a href="../w/index.php?title=Property:CONFIG_RMNET_CTL&amp;action=edit&amp;redlink=1" class="new" title="Property:CONFIG RMNET CTL (page does not exist)">CONFIG_RMNET_CTL</a></b>
</td>
<td style="text-align:center;">
</td>
<td style="text-align:center;">
</td>
<td>
</td>
<td style="text-align:center;">
</td></tr><tr><th scope="row" colspan="7">1 dependency for this module
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this module for each model. Last update: 2024-10-07 04:52 GMT.<br><b>Showing all models using this module.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom/rtl)</code> label in the <code>Model</code> column shows which <a href="../w/index.php?title=CPU&amp;action=edit&amp;redlink=1" class="new" title="CPU (page does not exist)">CPU</a> is meant for <a href="../wiki/Multi-Linux" class="mw-redirect" title="Multi-Linux">Multi-Linux</a> models.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_4050" title="FRITZ!Box 4050">FRITZ!Box 4050</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>./kernel/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;">&lt;builtin&gt;
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>./kernel/drivers/soc/qcom/rmnet_ctl
</td>
<td style="text-align:center;">&lt;builtin&gt;
</td></tr><tr><th scope="row" colspan="4">2 models use this module
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this module. Last update: 2024-10-07 06:43 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><th scope="row" colspan="2">0 symbols for this module
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="rmnet_ctl.ko#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:rmnet_ctl.ko" title="Property:rmnet ctl.ko">Property:rmnet ctl.ko</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>r</h3>
<ul><li><a href="../wiki/rmnet_ctl.ko" class="mw-redirect" title="rmnet ctl.ko">rmnet ctl.ko</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__qbe9a20bb1714.php">https://boxmatrix.info/w/index.php?title=Property:rmnet_ctl.ko&amp;oldid=176791</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:GPL-Browsers&amp;action=edit&amp;redlink=1" class="new" title="Category:GPL-Browsers (page does not exist)">GPL-Browsers</a></li><li><a href="../w/index.php?title=Category:Kernel-Modules&amp;action=edit&amp;redlink=1" class="new" title="Category:Kernel-Modules (page does not exist)">Kernel-Modules</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:rmnet_ctl.ko">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:rmnet_ctl.ko&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Armnet+ctl.ko&amp;returntoquery=curid%3D89399%26diff%3D176791%26oldid%3D176745" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:rmnet_ctl.ko" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:rmnet_ctl.ko" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;curid=89399&amp;diff=176791&amp;oldid=176745&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;oldid=176791" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:rmnet_ctl.ko&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:rmnet-5Fctl.ko" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 6 October 2024, at 22:03.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.082","walltime":"0.154","ppvisitednodes":{"value":880,"limit":1000000},"ppgeneratednodes":{"value":3623,"limit":1000000},"postexpandincludesize":{"value":47841,"limit":4194304},"templateargumentsize":{"value":15572,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1481,"limit":5000000},"timingprofile":["100.00%  127.726      1 -total","100.00%  127.726      1 Template:KernelModule"," 99.02%  126.479      1 Template:Command"," 51.10%   65.267      1 Template:gplbrowser","  5.49%    7.006      4 Template:updated","  5.34%    6.821      1 Template:Navi","  4.04%    5.161      4 Template:gpl_module","  3.55%    4.536      1 Template:seo","  2.25%    2.868      1 Template:translate","  2.15%    2.741     16 Template:c"]},"cachereport":{"timestamp":"20241008005155","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":692});});</script></body></html>