<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>nanddump - Linux-Commands - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:nanddump_(lincmd)","wgTitle":"nanddump (lincmd)","wgCurRevisionId":146700,"wgRevisionId":146700,"wgArticleId":9105,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Collision-Objects","GPL-Browsers","Linux-Commands","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:nanddump_(lincmd)","wgRelevantArticleId":9105,"wgRequestId":"aHGPe8D@shoGo3nly@aPSgAAABY","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"dbnum":["4"],"firmw":["6.36 - '''7.18'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","7.19 - '''8.00'''","7.19 - '''8.00'''","6.36 - 6.93","6.36 - '''8.00'''","7.19 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","7.19 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - 6.93","6.36 - 6.93","6.36 - 6.93","6.36 - 6.93","6.36 - '''8.00'''","6.36 - '''8.00'''","6.36 - 6.93","6.36 - 6.93","6.36 - 6.93","6.36 - '''8.00'''","6.36 - 6.93","6.36 - '''8.00'''"],"symbol":["do_oob_op","legacy_dev_present","legacy_get_dev_info","legacy_get_dev_info1","legacy_get_mtd_oobavail","legacy_get_mtd_oobavail1","legacy_libmtd_open","legacy_mtd_get_info","legacy_procfs_is_supported","libmtd_close","libmtd_open","main","mtd_dev_present","mtd_erase","mtd_erase_multi","mtd_get_dev_info","mtd_get_dev_info1","mtd_get_info","mtd_is_bad","mtd_is_locked","mtd_lock","mtd_mark_bad","mtd_probe_node","mtd_read","mtd_read_oob","mtd_regioninfo","mtd_torture","mtd_unlock","mtd_write","mtd_write_img","mtd_write_oob"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@0e3374o",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;printable=1&amp;skin=monobook"></script>
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,follow"/>
<meta name="description" content="nanddump - Dumps the contents of a NAND MTD partition. (mtd-utils pckg). - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:nanddump (lincmd)" href="../w/index.php?title=Special:ExportRDF/Property:nanddump_(lincmd)&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_nanddump_lincmd rootpage-Property_nanddump_lincmd skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 22:23, 11 July 2025" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:nanddump (lincmd)</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; nanddump (lincmd)</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q7bdb33ccd81a/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q5b5da9a257b3/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__qc565aeefa4bb/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q3fce6226e9a7/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q6c873e275fea/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q6fa0ea6cc575/index.html" target="_blank">pl</a></span></span>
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
<td align="left"><b><a href="../wiki/Linux-Commands" title="Linux-Commands">Linux-Cmds</a></b>
</td>
<td align="left"><a href="../wiki/Shared-Libraries" title="Shared-Libraries">Shared-Libs</a>
</td>
<td align="left"><a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Mods</a>
</td>
<td align="right"><a href="../wiki/Commands-Research" title="Commands-Research">Research</a>
</td></tr></tbody></table><hr><table border="0" cellpadding="0" cellspacing="0"><tbody><tr><td><div class="floatleft"><a href="../wiki/File:Disambig.png" class="image" title="Info"><img alt="Info" src="../w/images/thumb/6/69/Disambig.png/48px-Disambig.png" width="48" height="38" srcset="/w/images/thumb/6/69/Disambig.png/72px-Disambig.png 1.5x, /w/images/thumb/6/69/Disambig.png/96px-Disambig.png 2x"></a></div>  </td>
<td><b><a href="../wiki/nanddump" title="nanddump">Name-Collision</a> - multiple objects in this wiki use the name <a href="../wiki/nanddump" title="nanddump">nanddump</a>!</b>
<table class="sortable wikitable smwtable"><tbody><tr><td><b><a href="../wiki/Property:nanddump_(bbcmd)" title="Property:nanddump (bbcmd)">nanddump</a></b> (bbcmd)
</td>
<td>Dumps the contents of a <a href="../w/index.php?title=NAND&amp;action=edit&amp;redlink=1" class="new" title="NAND (page does not exist)">NAND</a> chip.
</td></tr><tr><td><b><a class="mw-selflink selflink">nanddump</a></b> (lincmd)
</td>
<td>Dumps the contents of a <a href="../w/index.php?title=NAND&amp;action=edit&amp;redlink=1" class="new" title="NAND (page does not exist)">NAND</a> <a href="../w/index.php?title=MTD&amp;action=edit&amp;redlink=1" class="new" title="MTD (page does not exist)">MTD</a> partition. (mtd-utils pckg).
</td></tr></tbody></table></td></tr></tbody></table><hr><h2><span class="mw-headline" id="Linux-Command">Linux-Command</span></h2>
<p id="wikiseo680c"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>nanddump</b> (lincmd)   -   type Exec</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1333242387f3/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qa4bc1bce6ba5/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q6158b83e888e/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q8927bfcd860e/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q13a7a88e306f/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q88b1f6d38356/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Linux-Commands" title="Linux-Commands">Linux-Commands</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>Linux</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: /usr/sbin<br>Lab+Rel: /usr/sbin
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 23.7k - 47.6k   -   Firmware: 6.36 - <b>8.00</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Dumps the contents of a <a href="../w/index.php?title=NAND&amp;action=edit&amp;redlink=1" class="new" title="NAND (page does not exist)">NAND</a> <a href="../w/index.php?title=MTD&amp;action=edit&amp;redlink=1" class="new" title="MTD (page does not exist)">MTD</a> partition. (mtd-utils pckg).
</td></tr></tbody></table><p><b>Goto:   <a href="#Examples">Examples</a>  -  <a href="#GPL-Browser">GPL-Browser</a>  -  <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p><b>nanddump</b> dumps the contents of a <a href="../w/index.php?title=NAND&amp;action=edit&amp;redlink=1" class="new" title="NAND (page does not exist)">NAND</a> <a href="../w/index.php?title=MTD&amp;action=edit&amp;redlink=1" class="new" title="MTD (page does not exist)">MTD</a> partition. It is part of the <a href="../w/index.php?title=mtd-utils&amp;action=edit&amp;redlink=1" class="new" title="mtd-utils (page does not exist)">mtd-utils</a> package.
</p><p>It is used in <a href="../wiki/supportdata.tffs" class="mw-redirect" title="supportdata.tffs">supportdata.tffs</a> for models with <a href="../wiki/TFFS" class="mw-redirect" title="TFFS">TFFS</a> on <a href="../w/index.php?title=NAND&amp;action=edit&amp;redlink=1" class="new" title="NAND (page does not exist)">NAND</a> to dump the <a href="../wiki/TFFS" class="mw-redirect" title="TFFS">TFFS</a> for extended <a href="../wiki/supportdata" class="mw-redirect" title="supportdata">supportdata</a>.
</p><p>Fw 7.39 help:
</p>
<pre>root@fritz0:/var/mod/root# nanddump --help

Usage: nanddump [OPTIONS] MTD-device

Dumps the contents of a nand mtd partition.

-h         --help               Display this help and exit
           --version            Output version information and exit
           --bb=METHOD          Choose bad block handling method (see below).
-a         --forcebinary        Force printing of binary data to tty
-c         --canonicalprint     Print canonical Hex+ASCII dump
-f file    --file=file          Dump to file
-l length  --length=length      Length
-n         --noecc              Read without error correction
           --omitoob            Omit OOB data (default)
-o         --oob                Dump OOB data
-p         --prettyprint        Print nice (hexdump)
-q         --quiet              Don't display progress and status messages
-s addr    --startaddress=addr  Start address
           --skip-bad-blocks-to-start
                                Skip bad blocks when seeking to the start address

--bb=METHOD, where METHOD can be `padbad', `dumpbad', or `skipbad':
    padbad:  dump flash data, substituting 0xFF for any bad blocks
    dumpbad: dump flash data, including any bad blocks
    skipbad: dump good data, completely skipping any bad blocks (default)
</pre>
<span class="mw-headline"> <h2><span class="mw-headline" id="Examples">Examples</span></h2> </span>
<p>Simplified from <a href="../wiki/supportdata.tffs" class="mw-redirect" title="supportdata.tffs">supportdata.tffs</a> fw 7.39 - tffs mtd device acquired from /proc/mtd:
</p>
<pre>nanddump --bb=dumpbad --forcebinary --oob &lt;mtd_dev&gt; | <a href="../wiki/gzip" class="mw-redirect" title="gzip">gzip</a> -1 -c &gt; &lt;mtd_name&gt;.dump.gz
</pre>
<span class="mw-headline"> <h2><span class="mw-headline" id="GPL-Browser">GPL-Browser</span></h2> </span>
<p>Daily updated index of all nanddump code findings on the <b><a href="../wiki/GPL-Browser" title="GPL-Browser">GPL-Browser</a></b>. Last update: 2025-05-26 04:00 GMT.<br>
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
</th></tr><tr><td><b><a rel="nofollow" class="external text" href="../alder-5690pro-762/packages/mtd-utils-2.1.3/nand-utils/index.html">alder-5690pro-762</a></b>
</td>
<td>packages/mtd-utils-2.1.3/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Alder" class="mw-redirect" title="Alder">Alder</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/5690pro" class="mw-redirect" title="5690pro">5690pro</a>
</td>
<td style="text-align:center;">7.62
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../alder-5690pro-762/listings/alder-5690pro-762-linux-5.4.213-diff.html">5.4.213</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5690-pro/source-files-FRITZ.Box_5690_Pro-alder-07.62.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-731/packages/mtd-utils-2.0.2/nand-utils/index.html">bcm63-7530ax-731</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/BCM63" class="mw-redirect" title="BCM63">BCM63</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7530ax" class="mw-redirect" title="7530ax">7530ax</a>
</td>
<td style="text-align:center;">7.31
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-731/listings/bcm63-7530ax-731-linux-4.1.52-diff.html">4.1.52</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-756/packages/mtd-utils-2.0.2/nand-utils/index.html">bcm63-7530ax-756</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/BCM63" class="mw-redirect" title="BCM63">BCM63</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7530ax" class="mw-redirect" title="7530ax">7530ax</a>
</td>
<td style="text-align:center;">7.56
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-756/listings/bcm63-7530ax-756-linux-4.19.183-diff.html">4.19.183</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7530-ax/source-files-FRITZ.Box_7530_AX-brcma9-07.56.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-800/packages/mtd-utils-2.1.5/nand-utils/index.html">bcm63-7530ax-800</a></b>
</td>
<td>packages/mtd-utils-2.1.5/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/BCM63" class="mw-redirect" title="BCM63">BCM63</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7530ax" class="mw-redirect" title="7530ax">7530ax</a>
</td>
<td style="text-align:center;">8.00
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-800/listings/bcm63-7530ax-800-linux-4.19.183-diff.html">4.19.183</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7530-ax/source-files-FRITZ.Box_7530_AX-brcma9-08.00.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7582-715/packages/mtd-utils-1.5.1">bcm63-7582-715</a></b>
</td>
<td>packages/mtd-utils-1.5.1
</td>
<td style="text-align:center;"><a href="../wiki/BCM63" class="mw-redirect" title="BCM63">BCM63</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7582" class="mw-redirect" title="7582">7582</a>
</td>
<td style="text-align:center;">7.15
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7582-715/listings/bcm63-7582-715-linux-4.1.38-diff.html">4.1.38</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7582/source-files-FRITZ.Box_7582-brcma9-07.15.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7582-715/packages/mtd-utils-1.5.2">bcm63-7582-715</a></b>
</td>
<td>packages/mtd-utils-1.5.2
</td>
<td style="text-align:center;"><a href="../wiki/BCM63" class="mw-redirect" title="BCM63">BCM63</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7582" class="mw-redirect" title="7582">7582</a>
</td>
<td style="text-align:center;">7.15
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7582-715/listings/bcm63-7582-715-linux-4.1.38-diff.html">4.1.38</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7582/source-files-FRITZ.Box_7582-brcma9-07.15.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../dakota-7530ac-750/packages/mtd-utils-2.0.2/nand-utils/index.html">dakota-7530ac-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../dragonfly-4020-701/packages/mtd-utils-1.5.1">dragonfly-4020-701</a></b>
</td>
<td>packages/mtd-utils-1.5.1
</td>
<td style="text-align:center;"><a href="../wiki/Dragonfly" class="mw-redirect" title="Dragonfly">Dragonfly</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/4020" class="mw-redirect" title="4020">4020</a>
</td>
<td style="text-align:center;">7.01
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dragonfly-4020-701/listings/dragonfly-4020-701-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-4020/source-files-FRITZ.Box_4020-07.01.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../dragonfly-4020-701/packages/mtd-utils-1.5.2">dragonfly-4020-701</a></b>
</td>
<td>packages/mtd-utils-1.5.2
</td>
<td style="text-align:center;"><a href="../wiki/Dragonfly" class="mw-redirect" title="Dragonfly">Dragonfly</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/4020" class="mw-redirect" title="4020">4020</a>
</td>
<td style="text-align:center;">7.01
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dragonfly-4020-701/listings/dragonfly-4020-701-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-4020/source-files-FRITZ.Box_4020-07.01.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5530-730/packages/mtd-utils-2.0.2/nand-utils/index.html">falcon-5530-730</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Falcon" class="mw-redirect" title="Falcon">Falcon</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/5530" class="mw-redirect" title="5530">5530</a>
</td>
<td style="text-align:center;">7.30
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5530-730/listings/falcon-5530-730-linux-4.9.231-diff.html">4.9.231</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5530-fiber/source-files-FRITZ.Box_5530-prxI-07.30.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5530-750/packages/mtd-utils-2.0.2/nand-utils/index.html">falcon-5530-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Falcon" class="mw-redirect" title="Falcon">Falcon</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/5530" class="mw-redirect" title="5530">5530</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5530-750/listings/falcon-5530-750-linux-4.9.276-diff.html">4.9.276</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5530-fiber/source-files-FRITZ.Box_5530_Fiber-prxI-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5590-729/packages/mtd-utils-2.0.2/nand-utils/index.html">falcon-5590-729</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Falcon" class="mw-redirect" title="Falcon">Falcon</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/5590" class="mw-redirect" title="5590">5590</a>
</td>
<td style="text-align:center;">7.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5590-729/listings/falcon-5590-729-linux-4.9.231-diff.html">4.9.231</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5590-750/packages/mtd-utils-2.0.2/nand-utils/index.html">falcon-5590-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Falcon" class="mw-redirect" title="Falcon">Falcon</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/5590" class="mw-redirect" title="5590">5590</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5590-750/listings/falcon-5590-750-linux-4.9.276-diff.html">4.9.276</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5590-fiber/source-files-FRITZ.Box_5590_Fiber-prxI-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-729/packages/mtd-utils-2.0.2/nand-utils/index.html">hawkeye-5590-729</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-750/packages/mtd-utils-2.0.2/nand-utils/index.html">hawkeye-5590-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../honeybee-1240e-714/packages/mtd-utils-1.5.1">honeybee-1240e-714</a></b>
</td>
<td>packages/mtd-utils-1.5.1
</td>
<td style="text-align:center;"><a href="../wiki/Honeybee" class="mw-redirect" title="Honeybee">Honeybee</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/1240e" class="mw-redirect" title="1240e">1240e</a>
</td>
<td style="text-align:center;">7.14
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../honeybee-1240e-714/listings/honeybee-1240e-714-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzpowerline/fritzpowerline-1240e/source-files-FRITZ.Powerline_1240E-hbee-07.14.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../honeybee-1240e-714/packages/mtd-utils-1.5.2">honeybee-1240e-714</a></b>
</td>
<td>packages/mtd-utils-1.5.2
</td>
<td style="text-align:center;"><a href="../wiki/Honeybee" class="mw-redirect" title="Honeybee">Honeybee</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/1240e" class="mw-redirect" title="1240e">1240e</a>
</td>
<td style="text-align:center;">7.14
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../honeybee-1240e-714/listings/honeybee-1240e-714-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzpowerline/fritzpowerline-1240e/source-files-FRITZ.Powerline_1240E-hbee-07.14.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../jet-2400ac-727/packages/mtd-utils-2.0.2/nand-utils/index.html">jet-2400ac-727</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Jet" class="mw-redirect" title="Jet">Jet</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/2400ac" class="mw-redirect" title="2400ac">2400ac</a>
</td>
<td style="text-align:center;">7.27
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../jet-2400ac-727/listings/jet-2400ac-727-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../maple-7510-730/packages/mtd-utils-2.0.2/nand-utils/index.html">maple-7510-730</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Maple" class="mw-redirect" title="Maple">Maple</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7510" class="mw-redirect" title="7510">7510</a>
</td>
<td style="text-align:center;">7.30
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../maple-7510-730/listings/maple-7510-730-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../maple-fsgw-759/packages/mtd-utils-2.0.2/nand-utils/index.html">maple-fsgw-759</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../miami-7690-761/packages/mtd-utils-2.1.3/nand-utils/index.html">miami-7690-761</a></b>
</td>
<td>packages/mtd-utils-2.1.3/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Miami" class="mw-redirect" title="Miami">Miami</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/7690" class="mw-redirect" title="7690">7690</a>
</td>
<td style="text-align:center;">7.61
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../miami-7690-761/listings/miami-7690-761-linux-5.4.213-diff.html">5.4.213</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7690/source-files-FRITZ.Box_7690-miami-07.61.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma6-atom-6490-729/packages/mtd-utils-2.0.2/nand-utils/index.html">puma6-atom-6490-729</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Puma6" class="mw-redirect" title="Puma6">Puma6</a>
</td>
<td style="text-align:center;"><a href="../wiki/ATOM" title="ATOM">ATOM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6490" class="mw-redirect" title="6490">6490</a>
</td>
<td style="text-align:center;">7.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma6-atom-6490-729/listings/puma6-atom-6490-729-linux-2.6.39.4-diff.html">2.6.39.4</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6490-cable/source-files-FRITZ.Box_6490_Cable-x86-07.29.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-arm-6591-750/packages/mtd-utils-2.0.2/nand-utils/index.html">puma7-arm-6591-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6591" class="mw-redirect" title="6591">6591</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6591-750/listings/puma7-arm-6591-750-linux-4.9.279-diff.html">4.9.279</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6591-cable/source-files-FRITZ.Box_6591_Cable-armp7-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-arm-6670-761/packages/mtd-utils-2.1.3/nand-utils/index.html">puma7-arm-6670-761</a></b>
</td>
<td>packages/mtd-utils-2.1.3/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6670" class="mw-redirect" title="6670">6670</a>
</td>
<td style="text-align:center;">7.61
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6670-761/listings/puma7-arm-6670-761-linux-5.15.111-diff.html">5.15.111</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6670-cable/source-files-FRITZ.Box_6670_Cable-armp7-07.61.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-atom-6591-750/packages/mtd-utils-2.0.2/nand-utils/index.html">puma7-atom-6591-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../wiki/ATOM" title="ATOM">ATOM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6591" class="mw-redirect" title="6591">6591</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6591-750/listings/puma7-atom-6591-750-linux-4.9.279-diff.html">4.9.279</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6591-cable/source-files-FRITZ.Box_6591_Cable-atomp7-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-atom-6670-761/packages/mtd-utils-2.1.3/nand-utils/index.html">puma7-atom-6670-761</a></b>
</td>
<td>packages/mtd-utils-2.1.3/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../wiki/ATOM" title="ATOM">ATOM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6670" class="mw-redirect" title="6670">6670</a>
</td>
<td style="text-align:center;">7.61
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6670-761/listings/puma7-atom-6670-761-linux-5.15.111-diff.html">5.15.111</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6670-cable/source-files-FRITZ.Box_6670_Cable-atomp7-07.61.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../scorpion-1750e-727/packages/mtd-utils-2.0.2/nand-utils/index.html">scorpion-1750e-727</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Scorpion" class="mw-redirect" title="Scorpion">Scorpion</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/1750e" class="mw-redirect" title="1750e">1750e</a>
</td>
<td style="text-align:center;">7.27
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../scorpion-1750e-727/listings/scorpion-1750e-727-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzwlan/fritzwlan-repeater-1750e/source-files-FRITZ.Repeater_1750E-07.27.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../scorpion-7490-727/packages/mtd-utils-2.0.2/nand-utils/index.html">scorpion-7490-727</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Scorpion" class="mw-redirect" title="Scorpion">Scorpion</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7490" class="mw-redirect" title="7490">7490</a>
</td>
<td style="text-align:center;">7.27
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../scorpion-7490-727/listings/scorpion-7490-727-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7490/source-files-FRITZ.Box_7490-scrpn-07.27.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../seale-7590ac-750/packages/mtd-utils-2.0.2/nand-utils/index.html">seale-7590ac-750</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/Seale" class="mw-redirect" title="Seale">Seale</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7590ac" class="mw-redirect" title="7590ac">7590ac</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ac-750/listings/seale-7590ac-750-linux-4.9.218-diff.html">4.9.218</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7590/source-files-FRITZ.Box_7590-grx5-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../vr9-7490-729/packages/mtd-utils-2.0.2/nand-utils/index.html">vr9-7490-729</a></b>
</td>
<td>packages/mtd-utils-2.0.2/nand-utils
</td>
<td style="text-align:center;"><a href="../wiki/VR9" class="mw-redirect" title="VR9">VR9</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7490" class="mw-redirect" title="7490">7490</a>
</td>
<td style="text-align:center;">7.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../vr9-7490-729/listings/vr9-7490-729-linux-3.10.107-diff.html">3.10.107</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7490/source-files-FRITZ.Box_7490-vr9-07.29.tar.gz">Download</a>
</td></tr><tr><th scope="row" colspan="8">30 directories containing nanddump source code
</th></tr></tbody></table><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this command. Last update: 2025-05-26 06:16 GMT.<br>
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
<td style="text-align:center;">29
</td>
<td style="text-align:center;">7.08 - <b>8.00</b>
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
<td style="text-align:center;">55
</td>
<td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td>Standard C library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">lib
</td>
<td><b><a href="../wiki/Property:libgcc_s.so" title="Property:libgcc s.so">libgcc_s.so</a></b>
</td>
<td style="text-align:center;">13
</td>
<td style="text-align:center;">6.36 - 6.110
</td>
<td><a href="../w/index.php?title=GCC&amp;action=edit&amp;redlink=1" class="new" title="GCC (page does not exist)">GCC</a> low-level runtime library
</td>
<td style="text-align:center;">Linux
</td></tr><tr><th scope="row" colspan="7">3 dependencies for this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this command for each model. Last update: 2025-05-26 04:32 GMT.<br><b>Showing all models using this command.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom/rtl)</code> label in the <code>Model</code> column shows which <a href="../w/index.php?title=CPU&amp;action=edit&amp;redlink=1" class="new" title="CPU (page does not exist)">CPU</a> is meant for <a href="../wiki/Multi-Linux" class="mw-redirect" title="Multi-Linux">Multi-Linux</a> models.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_3272" title="FRITZ!Box 3272">FRITZ!Box 3272</a></b> (main)
</td>
<td style="text-align:center;">6.50 - 6.89
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">30.0k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3390" title="FRITZ!Box 3390">FRITZ!Box 3390</a></b> (main)
</td>
<td style="text-align:center;">6.36 - 6.56
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_3490" title="FRITZ!Box 3490">FRITZ!Box 3490</a></b> (main)
</td>
<td style="text-align:center;">6.36 - <b>7.30</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k - 47.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4050" title="FRITZ!Box 4050">FRITZ!Box 4050</a></b>
</td>
<td style="text-align:center;">7.58 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_4060" title="FRITZ!Box 4060">FRITZ!Box 4060</a></b>
</td>
<td style="text-align:center;">7.29 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.2k - 37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5490" title="FRITZ!Box 5490">FRITZ!Box 5490</a></b> (main)
</td>
<td style="text-align:center;">6.51 - <b>7.29</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k - 47.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5491" title="FRITZ!Box 5491">FRITZ!Box 5491</a></b> (main)
</td>
<td style="text-align:center;">7.01 - <b>7.29</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">32.9k - 47.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5530_Fiber" title="FRITZ!Box 5530 Fiber">FRITZ!Box 5530 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.21 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">43.5k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5590_Fiber" title="FRITZ!Box 5590 Fiber">FRITZ!Box 5590 Fiber</a></b> (main)
</td>
<td style="text-align:center;">7.29 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.2k - 37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_5690_Pro" title="FRITZ!Box 5690 Pro">FRITZ!Box 5690 Pro</a></b> (main)
</td>
<td style="text-align:center;"><b>7.62</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.84 - 6.87
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">27.8k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6430_Cable" title="FRITZ!Box 6430 Cable">FRITZ!Box 6430 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.87 - <b>7.29</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">25.9k - 33.1k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.50 - 6.87
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">27.8k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6490_Cable" title="FRITZ!Box 6490 Cable">FRITZ!Box 6490 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.50 - <b>7.51</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">25.9k - 33.3k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (arm)
</td>
<td style="text-align:center;">6.83 - 6.110
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">27.8k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6590_Cable" title="FRITZ!Box 6590 Cable">FRITZ!Box 6590 Cable</a></b> (atom)
</td>
<td style="text-align:center;">6.83 - <b>7.39</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">25.9k - 33.3k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.04 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">23.7k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6591_Cable" title="FRITZ!Box 6591 Cable">FRITZ!Box 6591 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.04 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">25.1k - 41.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.14 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">29.5k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6660_Cable" title="FRITZ!Box 6660 Cable">FRITZ!Box 6660 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.14 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">33.2k - 41.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">29.7k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6670_Cable" title="FRITZ!Box 6670 Cable">FRITZ!Box 6670 Cable</a></b> (atom)
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">41.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (arm)
</td>
<td style="text-align:center;">7.28 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">29.5k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6690_Cable" title="FRITZ!Box 6690 Cable">FRITZ!Box 6690 Cable</a></b> (atom)
</td>
<td style="text-align:center;">7.28 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">33.2k - 41.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v1" title="FRITZ!Box 6820 LTE v1">FRITZ!Box 6820 LTE v1</a></b> (main)
</td>
<td style="text-align:center;">6.40 - <b>7.59</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">30.0k - 47.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v2" title="FRITZ!Box 6820 LTE v2">FRITZ!Box 6820 LTE v2</a></b> (main)
</td>
<td style="text-align:center;">6.40 - <b>7.59</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">30.0k - 47.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v3" title="FRITZ!Box 6820 LTE v3">FRITZ!Box 6820 LTE v3</a></b> (main)
</td>
<td style="text-align:center;">7.19 - <b>7.57</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">47.4k - 47.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6820_LTE_v4" title="FRITZ!Box 6820 LTE v4">FRITZ!Box 6820 LTE v4</a></b>
</td>
<td style="text-align:center;"><b>7.59</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">47.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6840_LTE" title="FRITZ!Box 6840 LTE">FRITZ!Box 6840 LTE</a></b> (main)
</td>
<td style="text-align:center;">6.36 - 6.88
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;">7.24 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.2k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;">7.21 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.2k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE" class="mw-redirect" title="FRITZ!Box 6890 LTE">FRITZ!Box 6890 LTE</a></b> (main)
</td>
<td style="text-align:center;">6.84 - <b>7.57</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">34.4k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v1" title="FRITZ!Box 6890 LTE v1">FRITZ!Box 6890 LTE v1</a></b> (main)
</td>
<td style="text-align:center;">6.84 - <b>7.57</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">34.4k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6890_LTE_v2" title="FRITZ!Box 6890 LTE v2">FRITZ!Box 6890 LTE v2</a></b> (main)
</td>
<td style="text-align:center;">6.84 - <b>7.57</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">34.4k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7272" title="FRITZ!Box 7272">FRITZ!Box 7272</a></b> (main)
</td>
<td style="text-align:center;">6.36 - 6.88
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">30.0k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7362_SL" title="FRITZ!Box 7362 SL">FRITZ!Box 7362 SL</a></b> (main)
</td>
<td style="text-align:center;">6.36 - <b>7.18</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k - 39.3k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7412" title="FRITZ!Box 7412">FRITZ!Box 7412</a></b> (main)
</td>
<td style="text-align:center;">6.50 - 6.88
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7430" title="FRITZ!Box 7430">FRITZ!Box 7430</a></b> (main)
</td>
<td style="text-align:center;">6.36 - <b>7.31</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k - 47.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7490" title="FRITZ!Box 7490">FRITZ!Box 7490</a></b> (main)
</td>
<td style="text-align:center;">6.36 - <b>7.51</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k - 47.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7510" title="FRITZ!Box 7510">FRITZ!Box 7510</a></b>
</td>
<td style="text-align:center;">7.30 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520" title="FRITZ!Box 7520">FRITZ!Box 7520</a></b>
</td>
<td style="text-align:center;">6.98 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">27.7k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7520_v2" title="FRITZ!Box 7520 v2">FRITZ!Box 7520 v2</a></b> (main)
</td>
<td style="text-align:center;">7.30 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.2k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530" title="FRITZ!Box 7530">FRITZ!Box 7530</a></b>
</td>
<td style="text-align:center;">6.98 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">27.7k - 37.5k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.20 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.4k - 37.6k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7560" title="FRITZ!Box 7560">FRITZ!Box 7560</a></b> (main)
</td>
<td style="text-align:center;">6.51 - <b>7.30</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">34.4k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7580" title="FRITZ!Box 7580">FRITZ!Box 7580</a></b> (main)
</td>
<td style="text-align:center;">6.53 - <b>7.30</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">34.4k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7581" title="FRITZ!Box 7581">FRITZ!Box 7581</a></b>
</td>
<td style="text-align:center;"><b>7.18</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">26.1k - 37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7582" title="FRITZ!Box 7582">FRITZ!Box 7582</a></b>
</td>
<td style="text-align:center;">7.15 - <b>7.18</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">26.1k - 37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583" title="FRITZ!Box 7583">FRITZ!Box 7583</a></b> (main)
</td>
<td style="text-align:center;">7.01 - <b>7.59</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">39.9k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7583_VDSL" title="FRITZ!Box 7583 VDSL">FRITZ!Box 7583 VDSL</a></b> (main)
</td>
<td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">43.5k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590" title="FRITZ!Box 7590">FRITZ!Box 7590</a></b> (main)
</td>
<td style="text-align:center;">6.83 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">32.6k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7590_AX" title="FRITZ!Box 7590 AX">FRITZ!Box 7590 AX</a></b> (main)
</td>
<td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">43.5k - 47.2k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_7690" title="FRITZ!Box 7690">FRITZ!Box 7690</a></b>
</td>
<td style="text-align:center;">7.61 - <b>7.90</b>
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">37.4k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7390" title="FRITZ!Box Fon WLAN 7390">FRITZ!Box Fon WLAN 7390</a></b>
</td>
<td style="text-align:center;">
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">30.0k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3370" title="FRITZ!Box WLAN 3370">FRITZ!Box WLAN 3370</a></b> (main)
</td>
<td style="text-align:center;">6.36 - 6.56
</td>
<td>/usr/sbin
</td>
<td style="text-align:center;">31.6k
</td></tr><tr><th scope="row" colspan="4">55 models use this command
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this command. Last update: 2025-05-26 06:16 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><td style="text-align:center;">6.36 - <b>7.18</b>
</td>
<td><b>do_oob_op</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>legacy_dev_present</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>legacy_get_dev_info</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>legacy_get_dev_info1</b>
</td></tr><tr><td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td><b>legacy_get_mtd_oobavail</b>
</td></tr><tr><td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td><b>legacy_get_mtd_oobavail1</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>legacy_libmtd_open</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>legacy_mtd_get_info</b>
</td></tr><tr><td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td><b>legacy_procfs_is_supported</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>libmtd_close</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>libmtd_open</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>main</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_dev_present</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_erase</b>
</td></tr><tr><td style="text-align:center;">7.19 - <b>8.00</b>
</td>
<td><b>mtd_erase_multi</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_get_dev_info</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_get_dev_info1</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_get_info</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_is_bad</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_is_locked</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_lock</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_mark_bad</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_probe_node</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_read</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_read_oob</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_regioninfo</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_torture</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_unlock</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_write</b>
</td></tr><tr><td style="text-align:center;">6.36 - 6.93
</td>
<td><b>mtd_write_img</b>
</td></tr><tr><td style="text-align:center;">6.36 - <b>8.00</b>
</td>
<td><b>mtd_write_oob</b>
</td></tr><tr><th scope="row" colspan="2">31 symbols for this command
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="nanddump_(lincmd)#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:nanddump_(lincmd)" title="Property:nanddump (lincmd)">Property:nanddump (lincmd)</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q2f55f85d6150.php">https://boxmatrix.info/w/index.php?title=Property:nanddump_(lincmd)&amp;oldid=146700</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:Collision-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:Collision-Objects (page does not exist)">Collision-Objects</a></li><li><a href="../w/index.php?title=Category:GPL-Browsers&amp;action=edit&amp;redlink=1" class="new" title="Category:GPL-Browsers (page does not exist)">GPL-Browsers</a></li><li><a href="../w/index.php?title=Category:Linux-Commands&amp;action=edit&amp;redlink=1" class="new" title="Category:Linux-Commands (page does not exist)">Linux-Commands</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:nanddump_(lincmd)">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:nanddump_(lincmd)&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:nanddump_(lincmd)&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:nanddump_(lincmd)&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Ananddump+%28lincmd%29&amp;returntoquery=printable%3Dyes" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:nanddump_(lincmd)" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:nanddump_(lincmd)" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:nanddump_(lincmd)&amp;oldid=146700" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:nanddump_(lincmd)&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:nanddump-5F(lincmd)" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 13 March 2023, at 21:59.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.002},"limitreport":{"cputime":"0.236","walltime":"0.275","ppvisitednodes":{"value":4146,"limit":1000000},"ppgeneratednodes":{"value":7477,"limit":1000000},"postexpandincludesize":{"value":181429,"limit":4194304},"templateargumentsize":{"value":73415,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1498,"limit":5000000},"timingprofile":["100.00%  181.672      1 -total","100.00%  181.672      1 Template:LinuxCommand"," 99.26%  180.330      1 Template:Command"," 25.41%   46.156     55 Template:command_model"," 22.72%   41.271      1 Template:gplbrowser2"," 12.66%   23.000     30 Template:gpl_command","  5.16%    9.373     31 Template:command_symbol","  4.97%    9.031      1 Template:show_collision","  4.33%    7.868      1 Template:doshow_collision","  4.00%    7.276      4 Template:updated"]},"cachereport":{"timestamp":"20250711222604","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":932});});</script></body></html>