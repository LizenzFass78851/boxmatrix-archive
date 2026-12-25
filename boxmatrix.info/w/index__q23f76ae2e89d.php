<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>Linux-Filesystems - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":0,"wgPageName":"Linux-Filesystems","wgTitle":"Linux-Filesystems","wgCurRevisionId":78815,"wgRevisionId":78815,"wgArticleId":26785,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["Index","Missing-Supportdata","External-Data"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Linux-Filesystems","wgRelevantArticleId":26785,"wgRequestId":"Yq0FwQZKFaVpkDK1ehtoUAAAAAY","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":null,"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@1f5fan8",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cskins.monobook.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;printable=1&amp;skin=monobook"></script>
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;printable=1&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,follow"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Linux-Filesystems" href="../w/index.php?title=Special:ExportRDF/Linux-Filesystems&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-0 ns-subject page-Linux-Filesystems rootpage-Linux-Filesystems skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since september. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Linux-Filesystems</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><div class="mw-parser-output"><p class="mw-empty-elt">




























































































































































































































































































































































































































































































































































































































































































































</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/System" title="System">System</a> &gt;&gt; Linux-Filesystems</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__qea6e5142db84/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q500174de401b/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q01b66ca60819/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q70e0f4cc95b8/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__q35af30bf10ac/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__qe9727515382b/index.html" target="_blank">pl</a></span></span>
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
<td align="left"><a href="../wiki/Shell-Commands" title="Shell-Commands">Commands</a>
</td>
<td align="left"><b><a href="../wiki/System" title="System">System</a></b>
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
</td></tr></tbody></table><hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F1FFF7;"><tbody><tr><td><a href="../wiki/Linux-Devices" title="Linux-Devices">Devices</a>
</td>
<td align="left"><a class="mw-selflink selflink">Filesystems</a>
</td>
<td align="left"><a href="../wiki/Linux-Partitions" title="Linux-Partitions">Partitions</a>
</td>
<td align="left"><a href="../wiki/Linux-Sockets" title="Linux-Sockets">Sockets</a>
</td>
<td align="left"><a href="../wiki/Named-Pipes" title="Named-Pipes">Pipes</a>
</td>
<td align="left"><a href="../wiki/Network-Interfaces" title="Network-Interfaces">Interfaces</a>
</td>
<td align="left"><a href="../wiki/Network-Bridges" title="Network-Bridges">Bridges</a>
</td>
<td align="left"><a href="../wiki/Network-Ports" title="Network-Ports">Ports</a>
</td>
<td align="left"><a href="../wiki/AVM-Events" title="AVM-Events">Events</a>
</td>
<td align="left"><a href="../wiki/Event-Sources" title="Event-Sources">Sources</a>
</td>
<td align="left"><a href="../wiki/Event-Sinks" title="Event-Sinks">Sinks</a>
</td>
<td align="left"><a href="../wiki/AVMIPC-Datastore" title="AVMIPC-Datastore">AVMIPC</a>
</td>
<td align="left"><a href="../wiki/Linux-Processes" title="Linux-Processes">Processes</a>
</td>
<td align="left"><a href="../wiki/AVM-Watchdogs" title="AVM-Watchdogs">Watchdogs</a>
</td>
<td align="left"><a href="../wiki/Memory-Info" title="Memory-Info">Memory</a>
</td>
<td align="left"><a href="../wiki/Slab-Info" title="Slab-Info">Slab</a>
</td>
<td align="left"><a href="../wiki/Vmalloc-Info" title="Vmalloc-Info">Vmalloc</a>
</td>
<td align="left"><a href="../w/index.php?title=Proc-Filesystem&amp;action=edit&amp;redlink=1" class="new" title="Proc-Filesystem (page does not exist)">ProcFS</a>
</td>
<td align="left"><a href="../w/index.php?title=Sys-Filesystem&amp;action=edit&amp;redlink=1" class="new" title="Sys-Filesystem (page does not exist)">SysFS</a>
</td>
<td align="right"><a href="../wiki/System-Research" title="System-Research">Research</a>
</td></tr></tbody></table><hr><table border="0" cellpadding="0" cellspacing="0"><tbody><tr><td><div class="floatleft"><a href="../wiki/File:Info2.png" class="image" title="Info"><img alt="Info" src="../w/images/thumb/a/a4/Info2.png/48px-Info2.png" width="48" height="48" srcset="/w/images/thumb/a/a4/Info2.png/72px-Info2.png 1.5x, /w/images/thumb/a/a4/Info2.png/96px-Info2.png 2x"></a></div></td>
<td>Filesystems represent the way how data is organized on storage devices. Some filesystems store the data internally in <a href="../w/index.php?title=RAM&amp;action=edit&amp;redlink=1" class="new" title="RAM (page does not exist)">RAM</a> (ie <code><a href="../wiki/ramfs" class="mw-redirect" title="ramfs">ramfs</a></code> or <code><a href="../wiki/tmpfs" class="mw-redirect" title="tmpfs">tmpfs</a></code>), many use <a href="../wiki/Linux-Devices#Block-Devices" title="Linux-Devices">Block-Devices</a> to store the data (ie <code><a href="../wiki/jffs2" title="jffs2">jffs2</a></code> or <code><a href="../wiki/squashfs" class="mw-redirect" title="squashfs">squashfs</a></code>), some are virtual interfaces to processes and the kernel (ie <code><a href="../wiki/proc" title="proc">proc</a></code> or <code><a href="../wiki/sysfs" title="sysfs">sysfs</a></code>) and some access data on remote machines (ie <code><a href="../wiki/nfs4" class="mw-redirect" title="nfs4">nfs4</a></code>).
</td></tr></tbody></table><hr><h2><span class="mw-headline" id="Linux-Filesystems">Linux-Filesystems</span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><a href="../w/index.php?title=Linux-Filesystems&amp;action=edit&amp;section=1" title="Edit section: Linux-Filesystems">edit</a><span class="mw-editsection-bracket">]</span></span></h2>
<p>Daily updated index of all Linux filesystems found scanning <b><a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a></b>. Last update: 2022-06-17 05:26 GMT.<br>
The label <code>(filesys)</code> in the <code>Filesys</code> column shows there are other objects in this wiki using this name.<br>
The <code>Mod</code> column shows the amount of models using the respective filesystem. Click the column header to sort by this number.<br></p>
<table class="wikitable sortable plainlinks"><tbody><tr><th>Filesys
</th>
<th>Mod
</th>
<th>Firmware
</th>
<th>Description
</th>
<th>Filesys -&gt; Mountpoint
</th>
<th>Type
</th>
<th>Origin
</th></tr><tr><td><b><a href="../wiki/Property:antfs" title="Property:antfs">antfs</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.08</b>
</td>
<td>TODO
</td>
<td>/dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;, /dev/sdb&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:debugfs" title="Property:debugfs">debugfs</a></b>
</td>
<td style="text-align:center;">22
</td>
<td style="text-align:center;">6.50 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>debug-&gt;/debug, none-&gt;/sys/kernel/debug
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:devpts" title="Property:devpts">devpts</a></b>
</td>
<td style="text-align:center;">45
</td>
<td style="text-align:center;">5.04 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>devpts-&gt;/dev/pts
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:devtmpfs" title="Property:devtmpfs">devtmpfs</a></b>
</td>
<td style="text-align:center;">21
</td>
<td style="text-align:center;">6.50 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>devtmpfs-&gt;/dev, devtmpfs-&gt;/wrapper/dev
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:efivarfs" title="Property:efivarfs">efivarfs</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">7.01 - <b>7.13</b>
</td>
<td>TODO
</td>
<td>efivarfs-&gt;/sys/firmware/efi/efivars
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:ext2" title="Property:ext2">ext2</a></b>
</td>
<td style="text-align:center;">16
</td>
<td style="text-align:center;">5.05 - <b>7.24</b>
</td>
<td>TODO
</td>
<td>/dev/loop&lt;num&gt;-&gt;/var/media/ftp, /dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:ext3" title="Property:ext3">ext3</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">6.05 - <b>7.24</b>
</td>
<td>TODO
</td>
<td>/dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:ext4" title="Property:ext4">ext4</a></b>
</td>
<td style="text-align:center;">8
</td>
<td style="text-align:center;">6.08 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>/dev/mmcblk0p&lt;num&gt;-&gt;/nvram, /dev/mmcblk0p&lt;num&gt;-&gt;/var/media/ftp, /dev/mmcblk0p&lt;num&gt;-&gt;/var/nfsv4/var/media/ftp, /dev/mmcblk0p&lt;num&gt;-&gt;/var/remote, /dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:fuse_(filesys)" title="Property:fuse (filesys)">fuse</a></b> (filesys)
</td>
<td style="text-align:center;">4
</td>
<td style="text-align:center;">6.30 - <b>7.24</b>
</td>
<td>TODO
</td>
<td><a rel="nofollow" class="external free" href="../index.html">https://sd2dav.1und1.de-</a>&gt;/var/media/ftp/Onlinespeicher, <a rel="nofollow" class="external free" href="../-/index.html">https://sd2dav.1und1.de/-</a>&gt;/var/media/ftp/Onlinespeicher, <a rel="nofollow" class="external free" href="../index.html">https://webdav.mediencenter.t-online.de-</a>&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:fuseblk" title="Property:fuseblk">fuseblk</a></b>
</td>
<td style="text-align:center;">3
</td>
<td style="text-align:center;">5.50 - 6.51
</td>
<td>TODO
</td>
<td>/dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;, /dev/sda&lt;num&gt;-&gt;/var/nfsv4/var/media/ftp/&lt;diskname&gt;, /dev/sdb&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:jffs2_(filesys)" title="Property:jffs2 (filesys)">jffs2</a></b> (filesys)
</td>
<td style="text-align:center;">17
</td>
<td style="text-align:center;">4.76 - 6.86
</td>
<td>TODO
</td>
<td>/dev/mtdblock&lt;num&gt;-&gt;/data, /dev/mtdblock&lt;num&gt;-&gt;/nvram
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:nfs4" title="Property:nfs4">nfs4</a></b>
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">6.08 - 6.66
</td>
<td>TODO
</td>
<td>169.254.1.2:/-&gt;/var/remote, 169.254.1.2:/var/media/ftp/-&gt;/var/media/ftp, 169.254.1.2:/var/media/ftp/-&gt;/var/remote/var/media/ftp, 169.254.1.2:/var/tmp/-&gt;/var/remote/var/tmp, 169.254.1.2:/var/tmp/tv-&gt;/usr/www/avm/dvb/m3u
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:nfsd_(filesys)" title="Property:nfsd (filesys)">nfsd</a></b> (filesys)
</td>
<td style="text-align:center;">1
</td>
<td style="text-align:center;">6.08 - 6.66
</td>
<td>TODO
</td>
<td>nfsd-&gt;/proc/fs/nfsd
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:proc_(filesys)" title="Property:proc (filesys)">proc</a></b> (filesys)
</td>
<td style="text-align:center;">53
</td>
<td style="text-align:center;">4.76 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>proc-&gt;/proc
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:ramfs" title="Property:ramfs">ramfs</a></b>
</td>
<td style="text-align:center;">11
</td>
<td style="text-align:center;">4.76 - 4.92
</td>
<td>TODO
</td>
<td>ramfs-&gt;/var
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:rootfs_(filesys)" title="Property:rootfs (filesys)">rootfs</a></b> (filesys)
</td>
<td style="text-align:center;">53
</td>
<td style="text-align:center;">4.76 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>rootfs-&gt;/
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:rpc_pipefs" title="Property:rpc pipefs">rpc_pipefs</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;">6.08 - 6.66
</td>
<td>TODO
</td>
<td>rpc_pipefs-&gt;/var/lib/nfs/rpc_pipefs
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:securityfs" title="Property:securityfs">securityfs</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">7.19 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>securityfs-&gt;/sys/kernel/security
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:squashfs" title="Property:squashfs">squashfs</a></b>
</td>
<td style="text-align:center;">53
</td>
<td style="text-align:center;">4.76 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>/dev/loop&lt;num&gt;-&gt;/, /dev/loop&lt;num&gt;-&gt;/var/plugin-mediasrv, /dev/loop&lt;num&gt;-&gt;/var/plugin-mini, /dev/loop&lt;num&gt;-&gt;/var/plugin-ntfs, /dev/loop&lt;num&gt;-&gt;/var/plugin-onlinepb, /dev/loop&lt;num&gt;-&gt;/var/plugin-samba, /dev/loop&lt;num&gt;-&gt;/var/plugin-tam, /dev/loop&lt;num&gt;-&gt;/var/plugin-webcm_interpreter, /dev/loop&lt;num&gt;-&gt;/var/plugin-webdav, /dev/loop&lt;num&gt;-&gt;/var/plugin-wlan, /dev/root-&gt;/, /dev/root-&gt;/var/nfsv4/usr/www
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:sysfs_(filesys)" title="Property:sysfs (filesys)">sysfs</a></b> (filesys)
</td>
<td style="text-align:center;">49
</td>
<td style="text-align:center;">4.87 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>sysfs-&gt;/sys
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:tmpfs" title="Property:tmpfs">tmpfs</a></b>
</td>
<td style="text-align:center;">45
</td>
<td style="text-align:center;">5.04 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>/data-&gt;/data, no-scratch-&gt;/var/remote, none-&gt;/var/volatile, tmpfs-&gt;/dev, tmpfs-&gt;/usr/www/avm/dvb/m3u, tmpfs-&gt;/var, tmpfs-&gt;/var/nfsv4/var/tmp
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:ubifs" title="Property:ubifs">ubifs</a></b>
</td>
<td style="text-align:center;">7
</td>
<td style="text-align:center;">6.80 - <b>7.15</b>
</td>
<td>Filesystem running on top of the <a href="../w/index.php?title=UBI&amp;action=edit&amp;redlink=1" class="new" title="UBI (page does not exist)">UBI</a> volume manager.
</td>
<td>/dev/ubi0_&lt;num&gt;-&gt;/var/media/ftp
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:usbfs" title="Property:usbfs">usbfs</a></b>
</td>
<td style="text-align:center;">40
</td>
<td style="text-align:center;">4.76 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>usbfs-&gt;/proc/bus/usb
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:vfat" title="Property:vfat">vfat</a></b>
</td>
<td style="text-align:center;">5
</td>
<td style="text-align:center;">5.08 - <b>7.19</b>
</td>
<td>TODO
</td>
<td>/dev/sda-&gt;/var/media/ftp/&lt;diskname&gt;, /dev/sda&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;, /dev/sdb&lt;num&gt;-&gt;/var/media/ftp/&lt;diskname&gt;
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:yaffs" title="Property:yaffs">yaffs</a></b>
</td>
<td style="text-align:center;">13
</td>
<td style="text-align:center;">5.50 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>/dev/root-&gt;/wrapper
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><td><b><a href="../wiki/Property:yaffs2" title="Property:yaffs2">yaffs2</a></b>
</td>
<td style="text-align:center;">14
</td>
<td style="text-align:center;">5.50 - <b>7.29</b>
</td>
<td>TODO
</td>
<td>/dev/mtdblock&lt;num&gt;-&gt;/var/flash, /dev/mtdblock&lt;num&gt;-&gt;/var/media/ftp, /var/dev/nand-&gt;/var/media/ftp
</td>
<td style="text-align:center;">Fsys
</td>
<td style="text-align:center;"><a href="../w/index.php?title=Linux&amp;action=edit&amp;redlink=1" class="new" title="Linux (page does not exist)">Linux</a>
</td></tr><tr><th scope="row" colspan="7">26 filesystems
</th></tr></tbody></table><span class="mw-headline"> <h2><span class="mw-headline" id="Missing_Supportdata">Missing Supportdata</span></h2> </span>  
<p>The data in this article is incomplete due to missing <b><a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata-Probes</a></b> for the models listed below.<br> 
If you own any of these models and would like to help then please <a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>.
</p>
<table class="wikitable sortable plainlinks"><tbody><tr><th>Model
</th>
<th>Method
</th>
<th>Info
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_WLAN_3270_IT" title="FRITZ!Box WLAN 3270 IT">FRITZ!Box WLAN 3270 IT</a></b>
</td>
<td style="text-align:center;">lua
</td>
<td><a rel="nofollow" class="external free" href="../support.lua">http://fritz.box/support.lua</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_ata" title="FRITZ!Box Fon ata">FRITZ!Box Fon ata</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_ata_1020" title="FRITZ!Box Fon ata 1020">FRITZ!Box Fon ata 1020</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5010" title="FRITZ!Box Fon 5010">FRITZ!Box Fon 5010</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5012" title="FRITZ!Box Fon 5012">FRITZ!Box Fon 5012</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_5113" title="FRITZ!Box Fon 5113">FRITZ!Box Fon 5113</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_Fon_WLAN_7113_INT" title="FRITZ!Box Fon WLAN 7113 INT">FRITZ!Box Fon WLAN 7113 INT</a></b>
</td>
<td style="text-align:center;">html
</td>
<td><a rel="nofollow" class="external free" href="../html/support.html">http://fritz.box/html/support.html</a>
</td></tr><tr><td><b><a href="../wiki/Speedport_W_501V" title="Speedport W 501V">Speedport W 501V</a></b>
</td>
<td style="text-align:center;">telnet
</td>
<td>
</td></tr><tr><td><b><a href="../wiki/Speedport_W_722V" title="Speedport W 722V">Speedport W 722V</a></b>
</td>
<td style="text-align:center;">console
</td>
<td>
</td></tr><tr><td><b><a href="../wiki/Eumex_300_IP" title="Eumex 300 IP">Eumex 300 IP</a></b>
</td>
<td style="text-align:center;">telnet
</td>
<td>
</td></tr><tr><th scope="row" colspan="3">10 models without supportdata probes
</th></tr></tbody></table><span class="mw-headline"> <h2><span class="mw-headline" id="Fact-Box">Fact-Box</span></h2> </span>



</div>
</div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__qe3b07d823aa1.php">https://boxmatrix.info/w/index.php?title=Linux-Filesystems&amp;oldid=78815</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li><li><a href="../w/index.php?title=Category:Missing-Supportdata&amp;action=edit&amp;redlink=1" class="new" title="Category:Missing-Supportdata (page does not exist)">Missing-Supportdata</a></li><li><a href="../w/index.php?title=Category:External-Data&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Data (page does not exist)">External-Data</a></li></ul></div></div><!-- end content --><div id='mw-data-after-content'>
	<div class="mw-parser-output"><div class="smwfact"><div class="smwfactboxhead">Facts about "<span class="swmfactboxheadbrowse"><a href="../wiki/Special:Browse/:Linux-2DFilesystems" title="Special:Browse/:Linux-2DFilesystems">Linux-Filesystems</a></span>"</div><div class="smwrdflink"><span class="rdflink"><a href="../wiki/Special:ExportRDF/Linux-Filesystems" title="Special:ExportRDF/Linux-Filesystems">RDF feed</a></span></div><table class="smwfacttable" cellspacing="0" cellpadding="2"><tr class="row-odd"><td class="smwpropname"><a href="../wiki/Property:Linux-Filesystems" title="Property:Linux-Filesystems">Linux-Filesystems</a></td><td class="smwprops">26  <span class="smwsearch"><a href="../wiki/Special:SearchByProperty/:Linux-2DFilesystems/26" title="Special:SearchByProperty/:Linux-2DFilesystems/26">+</a></span></td></tr></table></div>
</div>
</div>
<div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-main" class="selected"><a href="../wiki/Linux-Filesystems" title="View the content page [c]" accesskey="c">Page</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Talk:Linux-Filesystems&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Linux-Filesystems&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Linux-Filesystems&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Linux-Filesystems&amp;returntoquery=printable%3Dyes" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Linux-Filesystems" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Linux-Filesystems" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-permalink"><a href="../w/index.php?title=Linux-Filesystems&amp;oldid=78815" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Linux-Filesystems&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Linux-2DFilesystems" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot"><a href="../wiki/FritzBot">FritzBot</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 18 June 2022, at 00:52.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.004},"limitreport":{"cputime":"0.312","walltime":"0.344","ppvisitednodes":{"value":7733,"limit":1000000},"ppgeneratednodes":{"value":10343,"limit":1000000},"postexpandincludesize":{"value":102211,"limit":4194304},"templateargumentsize":{"value":10078,"limit":4194304},"expansiondepth":{"value":6,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":0,"limit":5000000},"timingprofile":["100.00%  281.763      1 -total"," 72.88%  205.338      1 Template:get_collisions"," 41.00%  115.520    701 Template:collision","  8.66%   24.409      1 Template:missing_supportdata","  7.33%   20.652     26 Template:linux_filesys","  4.22%   11.890      1 Template:Navi-System-Section","  3.07%    8.643     10 Template:missing_suppdata","  2.51%    7.067      1 Template:Navi","  2.19%    6.157      1 Template:scanned_supportdata","  1.41%    3.964      1 Template:Info"]},"cachereport":{"timestamp":"20220617180431","ttl":86400,"transientcontent":false}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":532});});</script></body></html>