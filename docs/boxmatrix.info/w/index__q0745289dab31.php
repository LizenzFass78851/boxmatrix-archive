<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>bcm_pcie_hcd.ko - Kernel-Modules - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:bcm_pcie_hcd.ko","wgTitle":"bcm pcie hcd.ko","wgCurRevisionId":72982,"wgRevisionId":72982,"wgArticleId":37689,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Kernel-Modules","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:bcm_pcie_hcd.ko","wgRelevantArticleId":37689,"wgRequestId":"YrWN3ET5HLjoY3Oqtig-LAAAABs","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"dbnum":["1"],"firmw":["'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","7.20 - '''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","7.20 - '''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","7.20 - '''7.31'''","'''7.39'''","7.20 - '''7.31'''","7.20 - '''7.39'''","'''7.39'''","'''7.39'''","'''7.39'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","7.20 - '''7.31'''","'''7.39'''"],"symbol":["bcm963xx_hc_core_config","bcm963xx_hc_core_reset","bcm963xx_hc_core_set_reset","bcm963xx_hc_errlog_disable","bcm963xx_hc_errlog_enable","bcm963xx_hc_errlog_isr","bcm963xx_hc_gen2_phy_config","bcm963xx_hc_gen2_phy_enable_ssc","bcm963xx_hc_gen3_phy_config","bcm963xx_hc_gen3_phy_config_ssc","bcm963xx_hc_gen3_phy_enable_ssc","bcm963xx_hc_map_bus","bcm963xx_hc_map_irq","bcm963xx_hc_mdio_read","bcm963xx_hc_mdio_write","bcm963xx_hc_msi_disable","bcm963xx_hc_msi_enable","bcm963xx_hc_msi_isr","bcm963xx_hc_phy_config","bcm963xx_hc_probe","bcm963xx_hc_remove","bcm963xx_hc_setup_rev","bcm963xx_pcie_common_init","bcm963xx_pcie_core_reset","bcm963xx_pcie_core_set_reset","bcm963xx_pcie_errlog_isr","bcm963xx_pcie_exit","bcm963xx_pcie_gen2_phy_config_ssc","bcm963xx_pcie_gen2_phy_enable_ssc","bcm963xx_pcie_gen3_phy_enable_ssc","bcm963xx_pcie_get_boot_order_core","bcm963xx_pcie_init","bcm963xx_pcie_init_hc_cfg","bcm963xx_pcie_map_bus","bcm963xx_pcie_map_irq","bcm963xx_pcie_mdio_read","bcm963xx_pcie_mdio_write","bcm963xx_pcie_nvram_get_u32","bcm963xx_pcie_parse_dt","bcm963xx_pcie_phy_config_rescal","bcm963xx_pcie_probe","bcm963xx_pcie_remove","bcmvpcie_hc_config_read","bcmvpcie_hc_config_write","bcmvpcie_hc_core_config","bcmvpcie_hc_map_irq","bcmvpcie_hc_probe","bcmvpcie_hc_read","bcmvpcie_hc_remove","bcmvpcie_hc_set_power","bcmvpcie_hc_write","cleanup_module","debug_hcd_readl","debug_hcd_writel","hcd_is_pcie_link_up","init_module","pcie_hcd_config_read","pcie_hcd_config_write","pcie_hcd_exit","pcie_hcd_init","pcie_hcd_map_bus","pcie_hcd_map_irq","pcie_hcd_msi_alloc_region","pcie_hcd_msi_free","pcie_hcd_msi_isr","pcie_hcd_msi_map","pcie_hcd_msi_setup_irq","pcie_hcd_msi_setup_irq_range","pcie_hcd_msi_setup_irqs","pcie_hcd_msi_teardown","pcie_hcd_nvram_get_u32","pcie_hcd_parse_dt","pcie_hcd_plt_init","pcie_hcd_probe","pcie_hcd_procfs_coreinfo_read","pcie_hcd_procfs_coreinfo_show","pcie_hcd_procfs_deinit","pcie_hcd_procfs_init","pcie_hcd_remove","pcie_hcd_set_power","pcie_phc_plt_init","pcie_vcore_config_read","pcie_vcore_config_write","pcie_vcore_map_irq","pcie_vcore_probe","pcie_vcore_remove","pcie_vhc_plt_init"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@138xn62",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,nofollow"/>
<meta name="description" content="bcm_pcie_hcd.ko - TODO (GPL) - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:bcm pcie hcd.ko" href="../w/index.php?title=Special:ExportRDF/Property:bcm_pcie_hcd.ko&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_bcm_pcie_hcd_ko rootpage-Property_bcm_pcie_hcd_ko skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 09:56, 24 June 2022" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:bcm pcie hcd.ko</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"><div class="mw-revision"><div id="mw-revision-info">Revision as of 20:34, 12 December 2020 by <a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span> <span class="comment">(Created page with &quot;{{KernelModule}}&quot;)</span></div><div id="mw-revision-nav">(diff) ← Older revision | Latest revision (diff) | Newer revision → (diff)</div></div></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; bcm_pcie_hcd.ko</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__q753037725678/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q0c1ab5ba2158/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q5aa47a31912c/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__qaa22a123af83/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__qa9a55ddcfa57/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q75dc0d38ca76/index.html" target="_blank">pl</a></span></span>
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
Note that Kernel 2.4 '*.o' modules have been renamed to '*.ko' for an easier comparison.</p><p id="wikiseo4a4a"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>bcm_pcie_hcd.ko</b>    -   type Mod</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q05d66475fedd/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q083cbcb19e27/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qd52f1aa0ab6a/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q5f1ef78b3db0/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q1c643e85cbf0/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q077c1b2ecf9a/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Modules</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>Broadcom</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: ./kernel/brcm_sdk/bcmdrivers/opensource/bus/pci/host/bcm963178<br>Lab+Rel: ./kernel/brcm_sdk/bcmdrivers/opensource/bus/pci/host/bcm963178
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 56.3k - 101k   -   Firmware: 7.20 - <b>7.39</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">TODO (GPL)
</td></tr></tbody></table><p><b>Goto:   <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><p><b>   </b>
</p><h2><span class="mw-headline" id="Dependencies">Dependencies</span></h2>
<p>Daily updated index of all dependencies of this module. Last update: 2022-06-24 05:55 GMT.<br>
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
<td style="text-align:center;">mod
</td>
<td><b><a href="../wiki/Property:wlcsm.ko" title="Property:wlcsm.ko">wlcsm.ko</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td>TODO (Proprietary)
</td>
<td style="text-align:center;">Broadcom
</td></tr><tr><th scope="row" colspan="7">1 dependency for this module
</th></tr></tbody></table><h2><span class="mw-headline" id="Model-Matrix">Model-Matrix</span></h2>
<p>Daily updated index of the presence, path and size of this module for each model. Last update: 2022-06-24 04:40 GMT.<br><b>Showing all models using this module.</b> Click any column header (click-wait-click) to sort the list by the respective data.<br>
The <code>(main/scrpn/boot/arm/prx/atom)</code> label in the <code>Model</code> column shows which CPU is meant for models with multiple Linux instances.<br>
Note that this list is merged from <b><a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a></b> of all known AVM firmware for a model, including <a href="../wiki/Recovery.exe" title="Recovery.exe">Recovery.exe</a> and <a href="../wiki/Labor-Files" title="Labor-Files">Labor-Files</a>.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Model
</th>
<th>Firmware
</th>
<th>Path
</th>
<th>Size
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_7530_AX" title="FRITZ!Box 7530 AX">FRITZ!Box 7530 AX</a></b>
</td>
<td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td>./kernel/brcm_sdk/bcmdrivers/opensource/bus/pci/host/bcm963178
</td>
<td style="text-align:center;">56.3k - 101k
</td></tr><tr><th scope="row" colspan="4">1 model uses this module
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this module. Last update: 2022-06-24 05:55 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_core_config</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_core_reset</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_core_set_reset</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_errlog_disable</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_errlog_enable</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_errlog_isr</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_gen2_phy_config</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_gen2_phy_enable_ssc</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_gen3_phy_config</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_gen3_phy_config_ssc</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_gen3_phy_enable_ssc</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_map_bus</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_map_irq</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_mdio_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_mdio_write</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_msi_disable</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_msi_enable</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_msi_isr</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_phy_config</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_probe</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_remove</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcm963xx_hc_setup_rev</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_common_init</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_core_reset</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_core_set_reset</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_errlog_isr</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_exit</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_gen2_phy_config_ssc</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_gen2_phy_enable_ssc</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_gen3_phy_enable_ssc</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_get_boot_order_core</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_init</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_init_hc_cfg</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_map_bus</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_map_irq</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_mdio_read</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_mdio_write</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_nvram_get_u32</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_parse_dt</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_phy_config_rescal</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_probe</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>bcm963xx_pcie_remove</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_config_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_config_write</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_core_config</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_map_irq</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_probe</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_remove</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_set_power</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>bcmvpcie_hc_write</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td><b>cleanup_module</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>debug_hcd_readl</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>debug_hcd_writel</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>hcd_is_pcie_link_up</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td><b>init_module</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_config_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_config_write</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_exit</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_init</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_map_bus</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_map_irq</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_alloc_region</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_isr</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_map</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_setup_irq</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_setup_irq_range</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_setup_irqs</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_msi_teardown</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_nvram_get_u32</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_parse_dt</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_plt_init</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_probe</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_hcd_procfs_coreinfo_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_procfs_coreinfo_show</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_hcd_procfs_deinit</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.39</b>
</td>
<td><b>pcie_hcd_procfs_init</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_remove</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_hcd_set_power</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_phc_plt_init</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_vcore_config_read</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_vcore_config_write</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_vcore_map_irq</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_vcore_probe</b>
</td></tr><tr><td style="text-align:center;">7.20 - <b>7.31</b>
</td>
<td><b>pcie_vcore_remove</b>
</td></tr><tr><td style="text-align:center;"><b>7.39</b>
</td>
<td><b>pcie_vhc_plt_init</b>
</td></tr><tr><th scope="row" colspan="2">87 symbols for this module
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="bcm_pcie_hcd.ko#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:bcm_pcie_hcd.ko" title="Property:bcm pcie hcd.ko">Property:bcm pcie hcd.ko</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>b</h3>
<ul><li><a href="../wiki/bcm_pcie_hcd.ko" class="mw-redirect" title="bcm pcie hcd.ko">bcm pcie hcd.ko</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__qac5f2d557f6b.php">https://boxmatrix.info/w/index.php?title=Property:bcm_pcie_hcd.ko&amp;oldid=72982</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:Kernel-Modules&amp;action=edit&amp;redlink=1" class="new" title="Category:Kernel-Modules (page does not exist)">Kernel-Modules</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:bcm_pcie_hcd.ko">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:bcm_pcie_hcd.ko&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:bcm_pcie_hcd.ko&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:bcm_pcie_hcd.ko&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Abcm+pcie+hcd.ko&amp;returntoquery=oldid%3D72982" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:bcm_pcie_hcd.ko" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:bcm_pcie_hcd.ko" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="../w/index.php?title=Property:bcm_pcie_hcd.ko&amp;oldid=72982&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:bcm_pcie_hcd.ko&amp;oldid=72982" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:bcm_pcie_hcd.ko&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:bcm-5Fpcie-5Fhcd.ko" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="../wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 12 December 2020, at 20:34.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.116","walltime":"0.367","ppvisitednodes":{"value":1550,"limit":1000000},"ppgeneratednodes":{"value":3998,"limit":1000000},"postexpandincludesize":{"value":50226,"limit":4194304},"templateargumentsize":{"value":3776,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1497,"limit":5000000},"timingprofile":["100.00%  210.537      1 -total","100.00%  210.537      1 Template:KernelModule"," 98.55%  207.494      1 Template:Command"," 29.20%   61.470     87 Template:command_symbol","  9.54%   20.092      1 Template:Navi","  6.45%   13.574      1 Template:Navi-Sections","  5.39%   11.340      3 Template:updated","  5.15%   10.836      1 Template:Search-Cells-Web","  2.36%    4.965      1 Template:seo","  2.36%    4.959      1 Template:translate"]},"cachereport":{"timestamp":"20220624101141","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":959});});</script></body></html>