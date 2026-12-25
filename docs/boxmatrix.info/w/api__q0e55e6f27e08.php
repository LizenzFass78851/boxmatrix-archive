<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>MediaWiki API help - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Special","wgCanonicalSpecialPageName":"ApiHelp","wgNamespaceNumber":-1,"wgPageName":"Special:ApiHelp","wgTitle":"ApiHelp","wgCurRevisionId":0,"wgRevisionId":0,"wgArticleId":0,"wgIsArticle":false,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":[],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Special:ApiHelp","wgRelevantArticleId":0,"wgRequestId":"Yqz3z95Z1tMdovHdcg1u2QAAAEI","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":null,"wgPageFormsEDSettings":null,"wgAmericanDates":false});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.hlist":"ready","mediawiki.apihelp":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready"});mw.loader.implement("user.tokens@1f5fan8",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","mediawiki.searchSuggest","ext.smw.style"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=apioutput"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.apihelp%2Chlist%2CsectionAnchor%7Cmediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.skinning.interface&amp;only=styles&amp;skin=apioutput"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=apioutput"></script>
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=apioutput"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Special%3AMyLanguage/Copyright/index.html"/>
<link rel="alternate" type="application/atom+xml" title="BoxMatrix Atom feed" href="../w/index.php?title=Special:RecentChanges&amp;feed=atom"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns--1 ns-special mw-special-ApiHelp page-Special_ApiHelp rootpage-Special_ApiHelp skin-apioutput action-view">
		<div class="mw-body" role="main">
			<h1 class="firstHeading">MediaWiki API help</h1>
			<div class="mw-body-content">
				<div id="mw-content-text"><p>This is an auto-generated MediaWiki API documentation page.
</p><p>Documentation and examples: <a class="external free" href="../wiki/API/index.html">https://www.mediawiki.org/wiki/API</a>
</p><h2 class="apihelp-header apihelp-module-name" dir="ltr" lang="en" id="askargs">action=askargs</h2><div class="apihelp-linktrail">(<a href="../wiki/Special:ApiHelp/main" class="apihelp-linktrail" dir="ltr" lang="en">main</a> | <b dir="ltr" lang="en">askargs</b>)</div>
<div class="apihelp-block apihelp-flags"><ul><li><span class="apihelp-flag-readrights">This module requires read rights.</span></li><li><span class="apihelp-source">Source: <span dir="ltr" lang="en">Semantic MediaWiki</span></span></li><li><span class="apihelp-license">License: <a href="../wiki/Special:Version/License/Semantic_MediaWiki" title="Special:Version/License/Semantic MediaWiki"><span dir="ltr" lang="en">GPL-2.0-or-later</span></a></span></li></ul></div>
<p>API module to query Semantic MediaWiki using the ask language as list of conditions, printouts and parameters.
</p>

<div class="apihelp-block apihelp-parameters"><div class="apihelp-block-head">Parameters:</div><dl><dt><span dir="ltr" lang="en">conditions</span></dt><dd class="description"><p>The query conditions, i.e. the requirements for a subject to be included
</p></dd><dd class="info">This parameter is required.</dd><dd class="info">Separate values with <kbd>|</kbd> or <a href="../w/api.php?action=help&amp;modules=main#main.2Fdatatypes">alternative</a>. Maximum number of values is 50 (500 for bots).</dd><dt><span dir="ltr" lang="en">printouts</span></dt><dd class="description"><p>The query printouts, i.e. the properties to show per subject
</p></dd><dd class="info">Separate values with <kbd>|</kbd> or <a href="../w/api.php?action=help&amp;modules=main#main.2Fdatatypes">alternative</a>. Maximum number of values is 50 (500 for bots).</dd><dd class="info">Default: <span class="apihelp-empty">(empty)</span></dd><dt><span dir="ltr" lang="en">parameters</span></dt><dd class="description"><p>The query parameters, i.e. all non-condition and non-printout arguments
</p></dd><dd class="info">Separate values with <kbd>|</kbd> or <a href="../w/api.php?action=help&amp;modules=main#main.2Fdatatypes">alternative</a>. Maximum number of values is 50 (500 for bots).</dd><dd class="info">Default: <span class="apihelp-empty">(empty)</span></dd></dl></div>
<div class="apihelp-block apihelp-examples"><div class="apihelp-block-head">Example:</div><dl><dt></dt><dd><a href="../w/api.php?action=askargs&amp;conditions=Modification%20date::%2B&amp;printouts=Modification%20date&amp;parameters=%7Csort%3DModification%20date%7Corder%3Ddesc" dir="ltr">api.php?action=askargs&amp;conditions=Modification%20date::%2B&amp;printouts=Modification%20date&amp;parameters=|sort%3DModification%20date|order%3Ddesc</a> <a href="../wiki/Special:ApiSandbox#action=askargs&amp;conditions=Modification%20date::%2B&amp;printouts=Modification%20date&amp;parameters=%7Csort%3DModification%20date%7Corder%3Ddesc"><small>[open in sandbox]</small></a></dd></dl></div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../wiki/Special%3AApiHelp/index.html">https://boxmatrix.info/wiki/Special:ApiHelp</a>"</div>
			</div>
		</div>

		<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":579});});</script>		</body></html>
