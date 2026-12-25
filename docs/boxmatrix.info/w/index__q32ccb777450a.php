<!DOCTYPE html>
<html class="client-nojs" lang="en" dir="ltr">
<head>
<meta charset="UTF-8"/>
<title>snd-usb-audio.ko - Kernel-Modules - BoxMatrix</title>
<script>document.documentElement.className = document.documentElement.className.replace( /(^|\s)client-nojs(\s|$)/, "$1client-js$2" );</script>
<script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgCanonicalNamespace":"Property","wgCanonicalSpecialPageName":false,"wgNamespaceNumber":102,"wgPageName":"Property:snd-usb-audio.ko","wgTitle":"snd-usb-audio.ko","wgCurRevisionId":176788,"wgRevisionId":176788,"wgArticleId":89401,"wgIsArticle":true,"wgIsRedirect":false,"wgAction":"view","wgUserName":null,"wgUserGroups":["*"],"wgCategories":["GPL-Browsers","Kernel-Modules","Shell-Commands","Command-Index","External-Objects","Index"],"wgBreakFrames":false,"wgPageContentLanguage":"en","wgPageContentModel":"wikitext","wgSeparatorTransformTable":["",""],"wgDigitTransformTable":["",""],"wgDefaultDateFormat":"dmy","wgMonthNames":["","January","February","March","April","May","June","July","August","September","October","November","December"],"wgMonthNamesShort":["","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"wgRelevantPageName":"Property:snd-usb-audio.ko","wgRelevantArticleId":89401,"wgRequestId":"ZwSxTp2fU2PJAMUEYV@3RQAAABo","wgIsProbablyEditable":false,"wgRelevantPageIsProbablyEditable":false,"wgRestrictionEdit":[],"wgRestrictionMove":[],"srfFilteredConfig":null,"wgPageFormsAutocompleteValues":[],"wgPageFormsAutocompleteOnAllChars":false,"wgPageFormsFieldProperties":[],"wgPageFormsCargoFields":[],"wgPageFormsDependentFields":[],"wgPageFormsGridValues":[],"wgPageFormsGridParams":[],"wgPageFormsShowOnSelect":[],"wgPageFormsScriptPath":"/w/extensions/PageForms","edgValues":{"dbnum":["12"],"firmw":["'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''","'''7.90'''"],"symbol":["add_chmap","add_new_ctl","add_single_ctl_with_resume","append_ctl_name","build_audio_procunit","build_feature_ctl","check_input_term","check_mapped_name","cleanup_module","convert_signed_value","copy_to_urb","create_align_transfer_quirk","create_any_midi_quirk","create_auto_midi_quirk","create_auto_pcm_quirk","create_autodetect_quirks","create_composite_quirk","create_fixed_stream_quirk","create_standard_audio_quirk","create_standard_mixer_quirk","create_uaxx_quirk","deactivate_urbs","find_audio_control_unit","find_map","free_substream.part.0","get_abs_value","get_ctl_value","get_min_max_with_quirks","get_relative_value","get_sample_rate_v2","get_term_name","hw_check_valid_format","hw_rule_channels","hw_rule_format","hw_rule_period_time","hw_rule_rate","ignore_interface_quirk","init_module","mixer_ctl_feature_get","mixer_ctl_feature_info","mixer_ctl_feature_put","mixer_ctl_procunit_get","mixer_ctl_procunit_put","mixer_ctl_selector_get","mixer_ctl_selector_info","mixer_ctl_selector_put","parse_audio_format_rates_v1","parse_audio_format_rates_v2","parse_audio_unit","parse_audio_unit.part.5","parse_uac2_sample_rate_range","prepare_outbound_urb","prepare_playback_urb","queue_pending_output_urbs","release_urbs","restore_mixer_value","retire_capture_urb","retire_playback_urb","scarlett_controls_create_generic","scarlett_ctl_enum_dynamic_info","scarlett_ctl_enum_get","scarlett_ctl_enum_info","scarlett_ctl_enum_put","scarlett_ctl_enum_resume","scarlett_ctl_get","scarlett_ctl_info","scarlett_ctl_meter_get","scarlett_ctl_put","scarlett_ctl_resume","scarlett_ctl_switch_get","scarlett_ctl_switch_info","scarlett_ctl_switch_put","set_format","snd_audigy2nx_led_get","snd_audigy2nx_led_put","snd_audigy2nx_led_resume","snd_audigy2nx_led_update","snd_complete_urb","snd_create_std_mono_ctl_offset","snd_emu0204_ch_switch_get","snd_emu0204_ch_switch_info","snd_emu0204_ch_switch_put","snd_emu0204_ch_switch_resume","snd_emu0204_ch_switch_update","snd_emuusb_set_samplerate","snd_ftu_create_effect_switch","snd_ftu_eff_switch_get","snd_ftu_eff_switch_info","snd_ftu_eff_switch_put","snd_ftu_eff_switch_update","snd_mbox1_switch_get","snd_mbox1_switch_info","snd_mbox1_switch_put","snd_mbox1_switch_resume","snd_mbox1_switch_update","snd_microii_spdif_default_get","snd_microii_spdif_default_put","snd_microii_spdif_default_update","snd_microii_spdif_info","snd_microii_spdif_mask_get","snd_microii_spdif_switch_get","snd_microii_spdif_switch_put","snd_microii_spdif_switch_update","snd_nativeinstruments_control_get","snd_nativeinstruments_control_put","snd_nativeinstruments_create_mixer","snd_ni_update_cur_val","snd_scarlett_controls_create","snd_usb_add_audio_stream","snd_usb_add_endpoint","snd_usb_apply_boot_quirk","snd_usb_apply_interface_quirk","snd_usb_audio_create_proc","snd_usb_audio_dev_free","snd_usb_audio_free","snd_usb_audio_pcm_free","snd_usb_autoresume","snd_usb_autosuspend","snd_usb_capture_close","snd_usb_capture_open","snd_usb_clock_find_source","snd_usb_cm106_write_int_reg","snd_usb_combine_bytes","snd_usb_copy_string_desc","snd_usb_create_mixer","snd_usb_create_quirk","snd_usb_create_stream","snd_usb_ctl_msg","snd_usb_ctl_msg_quirk","snd_usb_endpoint_deactivate","snd_usb_endpoint_free","snd_usb_endpoint_implicit_feedback_sink","snd_usb_endpoint_next_packet_size","snd_usb_endpoint_release","snd_usb_endpoint_set_params","snd_usb_endpoint_start","snd_usb_endpoint_start_quirk","snd_usb_endpoint_stop","snd_usb_endpoint_sync_pending_stop","snd_usb_find_clock_source","snd_usb_find_csint_desc","snd_usb_find_desc","snd_usb_get_cur_mix_value","snd_usb_get_sample_rate_quirk","snd_usb_handle_sync_urb","snd_usb_hw_free","snd_usb_hw_params","snd_usb_init_pitch","snd_usb_init_sample_rate","snd_usb_init_substream","snd_usb_interface_dsd_format_quirks","snd_usb_is_big_endian_format","snd_usb_lock_shutdown","snd_usb_mixer_add_list","snd_usb_mixer_apply_create_quirk","snd_usb_mixer_controls","snd_usb_mixer_dev_free","snd_usb_mixer_disconnect","snd_usb_mixer_dump_cval","snd_usb_mixer_elem_free","snd_usb_mixer_elem_init_std","snd_usb_mixer_free","snd_usb_mixer_fu_apply_quirk","snd_usb_mixer_interrupt","snd_usb_mixer_notify_id","snd_usb_mixer_rc_memory_change","snd_usb_mixer_resume","snd_usb_mixer_set_ctl_value","snd_usb_mixer_suspend","snd_usb_mixer_vol_tlv","snd_usb_parse_audio_format","snd_usb_parse_audio_interface","snd_usb_parse_datainterval","snd_usb_pcm_close","snd_usb_pcm_delay","snd_usb_pcm_open","snd_usb_pcm_pointer","snd_usb_pcm_prepare","snd_usb_playback_close","snd_usb_playback_open","snd_usb_proc_pcm_format_add","snd_usb_sbrc_hwdep_poll","snd_usb_sbrc_hwdep_read","snd_usb_select_mode_quirk","snd_usb_set_cur_mix_value","snd_usb_set_format_quirk","snd_usb_set_interface_quirk","snd_usb_set_pcm_ops","snd_usb_soundblaster_remote_complete","snd_usb_substream_capture_trigger","snd_usb_substream_playback_trigger","snd_usb_unlock_shutdown","snd_xonar_u1_switch_get","snd_xonar_u1_switch_put","snd_xonar_u1_switch_resume","snd_xonar_u1_switch_update","start_endpoints","stop_endpoints","uac_clock_selector_get_val","usb_audio_disconnect","usb_audio_driver_exit","usb_audio_driver_init","usb_audio_probe","usb_audio_reset_resume","usb_audio_resume","usb_audio_suspend","usb_chmap_ctl_get","usb_chmap_ctl_info","usb_chmap_ctl_tlv","usb_mixer_selector_elem_free","wait_clear_urbs"]},"wgPageFormsEDSettings":null,"wgAmericanDates":false,"wgDiffOldId":176765,"wgDiffNewId":176788});mw.loader.state({"site.styles":"ready","noscript":"ready","user.styles":"ready","user":"ready","user.options":"ready","user.tokens":"loading","mediawiki.diff.styles":"ready","mediawiki.ui":"ready","mediawiki.ui.button":"ready","mediawiki.ui.input":"ready","ext.smw.browse.styles":"ready","ext.smw.style":"ready","ext.smw.tooltip.styles":"ready","mediawiki.legacy.shared":"ready","mediawiki.legacy.commonPrint":"ready","mediawiki.sectionAnchor":"ready","mediawiki.skinning.interface":"ready","mediawiki.skinning.content.externallinks":"ready","skins.monobook.styles":"ready"});mw.loader.implement("user.tokens@0azudnw",function($,jQuery,require,module){/*@nomin*/mw.user.tokens.set({"editToken":"+\\","patrolToken":"+\\","watchToken":"+\\","csrfToken":"+\\"});
});mw.loader.load(["ext.smw.style","ext.smw.tooltips","ext.smw.browse","ext.smw.tooltip","site","mediawiki.page.startup","mediawiki.user","mediawiki.hidpi","mediawiki.page.ready","jquery.tablesorter","mediawiki.searchSuggest"]);});</script>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=ext.smw.browse.styles%7Cext.smw.style%7Cext.smw.tooltip.styles&amp;only=styles&amp;skin=monobook"/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=mediawiki.diff.styles%7Cmediawiki.legacy.commonPrint%2Cshared%7Cmediawiki.sectionAnchor%2Cui%7Cmediawiki.skinning.content.externallinks%7Cmediawiki.skinning.interface%7Cmediawiki.ui.button%2Cinput%7Cskins.monobook.styles&amp;only=styles&amp;skin=monobook"/>
<script async="" src="../w/load.php?debug=false&amp;lang=en&amp;modules=startup&amp;only=scripts&amp;skin=monobook"></script>
<!--[if IE 6]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE60Fixes.css?303" media="screen"/><![endif]--><!--[if IE 7]><link rel="stylesheet" href="../w/skins/MonoBook/resources/IE70Fixes.css?303" media="screen"/><![endif]-->
<meta name="ResourceLoaderDynamicStyles" content=""/>
<link rel="stylesheet" href="../w/load.php?debug=false&amp;lang=en&amp;modules=site.styles&amp;only=styles&amp;skin=monobook"/>
<meta name="generator" content="MediaWiki 1.31.1"/>
<meta name="robots" content="noindex,nofollow"/>
<meta name="description" content="snd-usb-audio.ko - USB Audio driver (GPL) - BoxMatrix FRITZ!Box Research Wiki"/>
<meta name="url" content="../"/>
<meta name="revisit-after" content="7 days"/>
<meta name="keywords" content="boxmatrix,fritz!box,fritz!os,fritz!wlan,fritz!powerline,fritz!dect,fritz!fon,avm"/>
<meta name="subject" content="Research project about the FRITZ!Box router platform, its Linux based FRITZ!OS and further products of its Berlin based creator AVM."/>
<meta name="author" content="Hippie2000, hippie2000@webnmail.de"/>
<link rel="alternate" type="application/rdf+xml" title="Property:snd-usb-audio.ko" href="../w/index.php?title=Special:ExportRDF/Property:snd-usb-audio.ko&amp;xmlmime=rdf"/>
<link rel="shortcut icon" href="../favicon.ico"/>
<link rel="search" type="application/opensearchdescription+xml" href="../w/opensearch_desc.php" title="BoxMatrix (en)"/>
<link rel="EditURI" type="application/rsd+xml" href="../w/api__q65a985899bc2.php"/>
<link rel="license" href="../wiki/Project:Copyrights"/>
<!--[if lt IE 9]><script src="../w/load.php?debug=false&amp;lang=en&amp;modules=html5shiv&amp;only=scripts&amp;skin=MonoBook&amp;sync=1"></script><![endif]-->
</head>
<body class="mediawiki ltr sitedir-ltr mw-hide-empty-elt ns-102 ns-subject page-Property_snd-usb-audio_ko rootpage-Property_snd-usb-audio_ko skin-monobook action-view"><div id="globalWrapper"><div id="column-content"><div id="content" class="mw-body" role="main"><a id="top"></a><div id="siteNotice" class="mw-body-content"><div id="localNotice" lang="en" dir="ltr"><div class="mw-parser-output"><p><b><big>If you like <a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a> then please contribute <a href="../wiki/Supportdata-Probes" title="Supportdata-Probes">Supportdata</a>, <a href="../wiki/Supportdata2" title="Supportdata2">Supportdata2</a>, <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware</a> and/or <a href="../wiki/Hardware-Probes" title="Hardware-Probes">Hardware</a> (<a href="../wiki/Special:Contact" title="Special:Contact">get in touch</a>).<br>My metamonk@yahoo.com is not reachable by me since years. Please use hippie2000@webnmail.de instead.</big></b>
</p></div></div></div><div class="mw-indicators mw-body-content">
<div id="mw-indicator-smw-prop-count" class="mw-indicator"><div title="Estimated usage count&#10;Last updated: 04:13, 8 October 2024" class="smw-property-page-indicator usage-count">0</div></div>
<div id="mw-indicator-smw-prop-type" class="mw-indicator"><div class="smw-property-page-indicator property-type" title="User defined property">U</div></div>
</div>
<h1 id="firstHeading" class="firstHeading" lang="en">Property:snd-usb-audio.ko</h1><div id="bodyContent" class="mw-body-content"><div id="siteSub">From BoxMatrix</div><div id="contentSub" lang="en" dir="ltr"></div><div id="jump-to-nav" class="mw-jump">Jump to:<a href="#column-one">navigation</a>, <a href="#searchInput">search</a></div><!-- start content --><div id="mw-content-text" lang="en" dir="ltr" class="mw-content-ltr"><table class="diff diff-contentalign-left" data-mw="interface">
				<col class="diff-marker" />
				<col class="diff-content" />
				<col class="diff-marker" />
				<col class="diff-content" />
				<tr class="diff-title" lang="en">
				<td colspan="2" class="diff-otitle"><div id="mw-diff-otitle1"><strong><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;oldid=176765" title="Property:snd-usb-audio.ko">Revision as of 14:44, 6 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;action=edit&amp;oldid=176765" title="Property:snd-usb-audio.ko">view source</a>)</span></strong></div><div id="mw-diff-otitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span></div><div id="mw-diff-otitle3"></div><div id="mw-diff-otitle5"></div><div id="mw-diff-otitle4"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;diff=prev&amp;oldid=176765" title="Property:snd-usb-audio.ko" id="differences-prevlink">← Older edit</a></div></td>
				<td colspan="2" class="diff-ntitle"><div id="mw-diff-ntitle1"><strong><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;oldid=176788" title="Property:snd-usb-audio.ko">Latest revision as of 22:01, 6 October 2024</a> <span class="mw-diff-edit">(<a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;action=edit" title="Property:snd-usb-audio.ko">view source</a>)</span> </strong></div><div id="mw-diff-ntitle2"><a href="../wiki/User:Hippie2000" class="mw-userlink" title="User:Hippie2000"><bdi>Hippie2000</bdi></a> <span class="mw-usertoollinks">(<a href="../w/index.php?title=User_talk:Hippie2000&amp;action=edit&amp;redlink=1" class="new mw-usertoollinks-talk" title="User talk:Hippie2000 (page does not exist)">talk</a> | <a href="../wiki/Special:Contributions/Hippie2000" class="mw-usertoollinks-contribs" title="Special:Contributions/Hippie2000">contribs</a>)</span> </div><div id="mw-diff-ntitle3"></div><div id="mw-diff-ntitle5"></div><div id="mw-diff-ntitle4">&#160;</div></td>
				</tr><tr>
  <td colspan="2" class="diff-lineno">Line 1:</td>
  <td colspan="2" class="diff-lineno">Line 1:</td>
</tr>
<tr>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{KernelModule</div></td>
  <td class="diff-marker">&#160;</td>
  <td class="diff-context"><div>{{KernelModule</div></td>
</tr>
<tr>
  <td class="diff-marker">−</td>
  <td class="diff-deletedline"><div>| Goto = {{go|GPL-Browser}}</div></td>
  <td class="diff-marker">+</td>
  <td class="diff-addedline"><div>| Goto = <ins class="diffchange diffchange-inline">{{go|Parameters}}</ins>{{go|GPL-Browser}}</div></td>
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
</table><hr class='diff-hr' id='mw-oldid' />
		<h2 class='diff-currentversion-title'>Latest revision as of 22:01, 6 October 2024</h2>
<div class="mw-parser-output"><p class="mw-empty-elt">
</p>
<hr><table width="100%" border="0" cellpadding="0" cellspacing="3" style="background-color:#F0F5FF;"><tbody><tr><td><b><a href="../wiki/BoxMatrix" title="BoxMatrix">BoxMatrix</a></b> &gt;&gt; <a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; snd-usb-audio.ko</td>
<td align="right">@ <span class="plainlinks"><a rel="nofollow" class="external text" href="../wiki/BoxMatrix/index.html">BoxMatrix</a>   -   <a href="../wiki/IRC-Chat" class="mw-redirect" title="IRC-Chat">IRC-Chat</a>   -   <span class="pops"><b>Translate:</b> <a rel="nofollow" class="external text" href="../translate_c__qdf1cfc4c4eec/index.html" target="_blank">de</a> <a rel="nofollow" class="external text" href="../translate_c__q2b806bedb557/index.html" target="_blank">es</a> <a rel="nofollow" class="external text" href="../translate_c__q4840f418675e/index.html" target="_blank">fr</a> <a rel="nofollow" class="external text" href="../translate_c__q87c1c579b256/index.html" target="_blank">it</a> <a rel="nofollow" class="external text" href="../translate_c__qd2220a1600da/index.html" target="_blank">nl</a> <a rel="nofollow" class="external text" href="../translate_c__q6609c68b7a7e/index.html" target="_blank">pl</a></span></span>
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
Note that Kernel 2.4 and builtin <code>*.o</code> modules have been renamed to <code>*.ko</code> for an easier comparison.</p><p id="wikiseo53dc"></p>
<table width="800" border="1" cellpadding="3" cellspacing="0" style="border-color:#F0F5FF;" class="plainlinks"><tbody><tr><td width="90" style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Command:</b></td>
<td style="border-color:#F0F5FF;"><b>snd-usb-audio.ko</b>    -   type Mod</td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qf3f31444390b/index.html" target="_blank">Wiki</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qbbfa5d16af11/index.html" target="_blank">Freetz</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q61237850c4cd/index.html" target="_blank">IPPF</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q68d6b2efbf75/index.html" target="_blank">whmf</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__q452416f81f9f/index.html" target="_blank">AVM</a></span></td>
<td width="50" align="center" style="border-color:#F0F5FF;"><span class="pops"><a rel="nofollow" class="external text" href="../search__qac676ee12de9/index.html" target="_blank">Web</a></span>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Location:</b></td>
<td colspan="7" style="border-color:#F0F5FF;"><a href="../wiki/Shell-Commands" title="Shell-Commands">Shell-Commands</a> &gt;&gt; <a href="../wiki/Kernel-Modules" title="Kernel-Modules">Kernel-Modules</a>   -   <a href="../w/index.php?title=Property:Command-Origin&amp;action=edit&amp;redlink=1" class="new" title="Property:Command-Origin (page does not exist)">Origin</a>: <b>Linux</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Path:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Release: <br>Lab+Rel: ./kernel/sound/usb
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Properties:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">Size: 189k   -   Firmware: <b>7.90</b>
</td></tr><tr><td style="background-color:#F0F5FF; border-color:#F0F5FF;"><b>Function:</b></td>
<td colspan="7" style="border-color:#F0F5FF;">USB Audio driver (GPL)
</td></tr></tbody></table><p><b>Goto:   <a href="#Parameters">Parameters</a>  -  <a href="#GPL-Browser">GPL-Browser</a>  -  <a href="#Dependencies">Dependencies</a>   -   <a href="#Model-Matrix">Model-Matrix</a>   -   <a href="#Symbols">Symbols</a>   -   <a href="#SMW-Browser">SMW-Browser</a></b></p><b> <span class="mw-headline"> <h2><span class="mw-headline" id="Details">Details</span></h2> </span></b><p><b> </b>
</p><p>todo
</p>
<span class="mw-headline"> <h2><span class="mw-headline" id="Parameters">Parameters</span></h2> </span>
<p>Daily updated index of all parameters for this module found scanning <a href="../wiki/Firmware-Probes" title="Firmware-Probes">Firmware-Probes</a>. Last update: 2024-10-07 06:42 GMT.<br>
These parameters can be passed while loading the module like: <code><a href="../wiki/modprobe" title="modprobe">modprobe</a> &lt;module&gt; &lt;parameter&gt;=&lt;value&gt; ...</code>.<br>
Parameters are listed multiple times if different descriptions were found in probes, which can be helpful to see evolution.
</p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Parameter
</th>
<th>Mod
</th>
<th>Firmware
</th>
<th>Info
</th></tr><tr><td><b>autoclock</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Enable auto-clock selection for UAC2 devices (default: yes). (bool)
</td></tr><tr><td><b>device_setup</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Specific device setup (if needed). (array of int)
</td></tr><tr><td><b>enable</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Enable USB audio adapter. (array of bool)
</td></tr><tr><td><b>id</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>ID string for the USB audio adapter. (array of charp)
</td></tr><tr><td><b>ignore_ctl_error</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Ignore errors from USB controller for mixer interfaces. (bool)
</td></tr><tr><td><b>index</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Index value for the USB audio adapter. (array of int)
</td></tr><tr><td><b>pid</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Product ID for the USB audio device. (array of int)
</td></tr><tr><td><b>vid</b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Vendor ID for the USB audio device. (array of int)
</td></tr><tr><th scope="row" colspan="4">8 parameters for this module
</th></tr></tbody></table><span class="mw-headline"> <h2><span class="mw-headline" id="GPL-Browser">GPL-Browser</span></h2> </span>
<p>Daily updated index of all snd-usb-audio.ko code findings on the <b><a href="../wiki/GPL-Browser" title="GPL-Browser">GPL-Browser</a></b>. Last update: 2024-10-07 13:30 GMT.<br>
The <code>Files</code> header attempts to list the files which belong to this module. Useful if a directory contains multiple modules.<br>
The <code>Browse</code> column points to the <code>Path</code>  of the <code>Makefile</code> referring this code on the <b><span class="plainlinks"><a rel="nofollow" class="external text" href="../index.html">gpl.boxmatrix.info</a></span></b> service.<br>
The <code>SoC</code> column lists the <a href="../wiki/Chip-Codenames" title="Chip-Codenames">Chip-Codenames</a>, the <code>Model</code> column lists the nicks of the <a href="../wiki/Box-Models" title="Box-Models">Box-Models</a>.<br>
The <code>Diff</code> column links the comparison of the AVM Kernel to the pristine original from Kernel.org.<br>
The <code>Download</code> column links the full tarball the respective directory content is extracted from.<br>
The presence of the source does not mean it fits the respective model and architecture. See the <a href="#Model-Matrix">Model-Matrix</a> where it's used.<br>
Note that this list matches module names with hyphen (<code>-</code>) and underscore (<code>_</code>) exchangeable, same as <a href="../wiki/modprobe" title="modprobe">modprobe</a> does.
</p>
<table class="wikitable sortable plainlinks"><tbody><tr><th scope="row" colspan="9" style="text-align:left; font-weight: normal;"><b>Files:</b> card.c, clock.c, endpoint.c, format.c, helper.c, implicit.c, media.c, mixer.c, mixer_quirks.c, mixer_s1810c.c, mixer_scarlett.c, mixer_scarlett_gen2.c, mixer_us16x08.c, pcm.c, power.c, proc.c, quirks.c, snd-usb-audio.c, stream.c, urb.c, usbaudio.c, usbmixer.c, validate.c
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
</th></tr><tr><td><b><a rel="nofollow" class="external text" href="../alder-5690pro-762/linux-5.4.213/sound/usb/index.html">alder-5690pro-762</a></b>
</td>
<td>linux-5.4.213/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../alder-5690pro-762/linux-5.4.213/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../ar10-7272-687/linux-2.6.32.61/sound/usb/index.html">ar10-7272-687</a></b>
</td>
<td>linux-2.6.32.61/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ar10-7272-687/linux-2.6.32.61/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/AR10" class="mw-redirect" title="AR10">AR10</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7272" class="mw-redirect" title="7272">7272</a>
</td>
<td style="text-align:center;">6.87
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ar10-7272-687/listings/ar10-7272-687-linux-2.6.32.61-diff.html">2.6.32.61</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7272/source-files-FRITZ.Box_7272-06.87.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../ar9-7330-650/linux-2.6.32.61/sound/usb/index.html">ar9-7330-650</a></b>
</td>
<td>linux-2.6.32.61/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ar9-7330-650/linux-2.6.32.61/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/AR9" class="mw-redirect" title="AR9">AR9</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7330" class="mw-redirect" title="7330">7330</a>
</td>
<td style="text-align:center;">6.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ar9-7330-650/listings/ar9-7330-650-linux-2.6.32.61-diff.html">2.6.32.61</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7330/source-files-FRITZ.Box_7330 - 06.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-731/linux-4.1.52/sound/usb/index.html">bcm63-7530ax-731</a></b>
</td>
<td>linux-4.1.52/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-731/linux-4.1.52/sound/usb/Makefile/index.html">Makefile</a>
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
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7530-ax/source-files-FRITZ.Box_7530_AX-brcma9-07.31.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-756/linux-4.19.183/sound/usb/index.html">bcm63-7530ax-756</a></b>
</td>
<td>linux-4.19.183/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-756/linux-4.19.183/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7530ax-800/linux-4.19.183/sound/usb/index.html">bcm63-7530ax-800</a></b>
</td>
<td>linux-4.19.183/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7530ax-800/linux-4.19.183/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../bcm63-7582-715/linux-4.1.38/sound/usb/index.html">bcm63-7582-715</a></b>
</td>
<td>linux-4.1.38/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../bcm63-7582-715/linux-4.1.38/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../dakota-7530ac-750/linux-4.4.271/sound/usb/index.html">dakota-7530ac-750</a></b>
</td>
<td>linux-4.4.271/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dakota-7530ac-750/linux-4.4.271/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../davinci-8020-5504/linux-2.6.19.2/sound/usb/index.html">davinci-8020-5504</a></b>
</td>
<td>linux-2.6.19.2/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../davinci-8020-5504/linux-2.6.19.2/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/DaVinci" class="mw-redirect" title="DaVinci">DaVinci</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/8020" class="mw-redirect" title="8020">8020</a>
</td>
<td style="text-align:center;">55.04
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../davinci-8020-5504/listings/davinci-8020-5504-linux-2.6.19.2-diff.html">2.6.19.2</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzmedia/fritz_media-source-files-55.04.tar.bz2">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../davinci-8020-5505/linux-2.6.19.2/sound/usb/index.html">davinci-8020-5505</a></b>
</td>
<td>linux-2.6.19.2/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../davinci-8020-5505/linux-2.6.19.2/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/DaVinci" class="mw-redirect" title="DaVinci">DaVinci</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/8020" class="mw-redirect" title="8020">8020</a>
</td>
<td style="text-align:center;">55.05
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../davinci-8020-5505/listings/davinci-8020-5505-linux-2.6.19.2-diff.html">2.6.19.2</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzmedia/fritz_media-source-files-55.05.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../dragonfly-4020-701/linux-4.4.60/sound/usb/index.html">dragonfly-4020-701</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../dragonfly-4020-701/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5530-730/linux-4.9.231/sound/usb/index.html">falcon-5530-730</a></b>
</td>
<td>linux-4.9.231/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5530-730/linux-4.9.231/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5530-750/linux-4.9.276/sound/usb/index.html">falcon-5530-750</a></b>
</td>
<td>linux-4.9.276/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5530-750/linux-4.9.276/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5590-729/linux-4.9.231/sound/usb/index.html">falcon-5590-729</a></b>
</td>
<td>linux-4.9.231/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5590-729/linux-4.9.231/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../falcon-5590-750/linux-4.9.276/sound/usb/index.html">falcon-5590-750</a></b>
</td>
<td>linux-4.9.276/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../falcon-5590-750/linux-4.9.276/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../fusiv-7390-686/linux-2.6.28.10/sound/usb/index.html">fusiv-7390-686</a></b>
</td>
<td>linux-2.6.28.10/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fusiv-7390-686/linux-2.6.28.10/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Fusiv" class="mw-redirect" title="Fusiv">Fusiv</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7390" class="mw-redirect" title="7390">7390</a>
</td>
<td style="text-align:center;">6.86
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fusiv-7390-686/listings/fusiv-7390-686-linux-2.6.28.10-diff.html">2.6.28.10</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7390/FRITZ.Box_Fon_WLAN_7390_source-files-06.86.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-729/linux-4.4.60/sound/usb/index.html">hawkeye-5590-729</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-729/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../hawkeye-5590-750/linux-4.4.271/sound/usb/index.html">hawkeye-5590-750</a></b>
</td>
<td>linux-4.4.271/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../hawkeye-5590-750/linux-4.4.271/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../honeybee-1240e-714/linux-4.4.60/sound/usb/index.html">honeybee-1240e-714</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../honeybee-1240e-714/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../jet-2400-727/linux-4.4.60/sound/usb/index.html">jet-2400-727</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../jet-2400-727/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Jet" class="mw-redirect" title="Jet">Jet</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=2400&amp;action=edit&amp;redlink=1" class="new" title="2400 (page does not exist)">2400</a>
</td>
<td style="text-align:center;">7.27
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../jet-2400-727/listings/jet-2400-727-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;">-
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../maple-7510-730/linux-4.4.60/sound/usb/index.html">maple-7510-730</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../maple-7510-730/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7510/source-files-FRITZ.Box_7510-maple-07.30.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../maple-fsgw-759/linux-4.4.271/sound/usb/index.html">maple-fsgw-759</a></b>
</td>
<td>linux-4.4.271/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../maple-fsgw-759/linux-4.4.271/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../miami-7690-761/linux-5.4.213/sound/usb/index.html">miami-7690-761</a></b>
</td>
<td>linux-5.4.213/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../miami-7690-761/linux-5.4.213/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../ohio-7170-487/linux-2.6.13.1/sound/usb/index.html">ohio-7170-487</a></b>
</td>
<td>linux-2.6.13.1/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ohio-7170-487/linux-2.6.13.1/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Ohio" class="mw-redirect" title="Ohio">Ohio</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7170" class="mw-redirect" title="7170">7170</a>
</td>
<td style="text-align:center;">4.87
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ohio-7170-487/listings/ohio-7170-487-linux-2.6.13.1-diff.html">2.6.13.1</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7170/fritzbox7170-source-files-04.87.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma5-6360-529/linux-2.6.28.10/sound/usb/index.html">puma5-6360-529</a></b>
</td>
<td>linux-2.6.28.10/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma5-6360-529/linux-2.6.28.10/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Puma5" class="mw-redirect" title="Puma5">Puma5</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6360" class="mw-redirect" title="6360">6360</a>
</td>
<td style="text-align:center;">5.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma5-6360-529/listings/puma5-6360-529-linux-2.6.28.10-diff.html">2.6.28.10</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6360/fritzbox6360-source-files-05.29.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma6-arm-6490-729/linux-2.6.39.4/sound/usb/index.html">puma6-arm-6490-729</a></b>
</td>
<td>linux-2.6.39.4/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma6-arm-6490-729/linux-2.6.39.4/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Puma6" class="mw-redirect" title="Puma6">Puma6</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6490" class="mw-redirect" title="6490">6490</a>
</td>
<td style="text-align:center;">7.29
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma6-arm-6490-729/listings/puma6-arm-6490-729-linux-2.6.39.4-diff.html">2.6.39.4</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6490-cable/source-files-FRITZ.Box_6490_Cable-armp6-07.29.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma6-atom-6490-729/linux-2.6.39.4/sound/usb/index.html">puma6-atom-6490-729</a></b>
</td>
<td>linux-2.6.39.4/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma6-atom-6490-729/linux-2.6.39.4/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-arm-6591-750/linux-4.9.279/sound/usb/index.html">puma7-arm-6591-750</a></b>
</td>
<td>linux-4.9.279/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6591-750/linux-4.9.279/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-arm-6591-800/linux-5.15.153/sound/usb/index.html">puma7-arm-6591-800</a></b>
</td>
<td>linux-5.15.153/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6591-800/linux-5.15.153/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=ARM&amp;action=edit&amp;redlink=1" class="new" title="ARM (page does not exist)">ARM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6591" class="mw-redirect" title="6591">6591</a>
</td>
<td style="text-align:center;">8.00
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6591-800/listings/puma7-arm-6591-800-linux-5.15.153-diff.html">5.15.153</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6591-cable/source-files-FRITZ.Box_6591_Cable-armp7-08.00.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-arm-6670-761/linux-5.15.111/sound/usb/index.html">puma7-arm-6670-761</a></b>
</td>
<td>linux-5.15.111/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-arm-6670-761/linux-5.15.111/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-atom-6591-750/linux-4.9.279/sound/usb/index.html">puma7-atom-6591-750</a></b>
</td>
<td>linux-4.9.279/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6591-750/linux-4.9.279/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-atom-6591-800/linux-5.15.153/sound/usb/index.html">puma7-atom-6591-800</a></b>
</td>
<td>linux-5.15.153/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6591-800/linux-5.15.153/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Puma7" class="mw-redirect" title="Puma7">Puma7</a>
</td>
<td style="text-align:center;"><a href="../wiki/ATOM" title="ATOM">ATOM</a>
</td>
<td style="text-align:center;"><a href="../wiki/6591" class="mw-redirect" title="6591">6591</a>
</td>
<td style="text-align:center;">8.00
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6591-800/listings/puma7-atom-6591-800-linux-5.15.153-diff.html">5.15.153</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-6591-cable/source-files-FRITZ.Box_6591_Cable-atomp7-08.00.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../puma7-atom-6670-761/linux-5.15.111/sound/usb/index.html">puma7-atom-6670-761</a></b>
</td>
<td>linux-5.15.111/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../puma7-atom-6670-761/linux-5.15.111/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../rtl96-5690pro-762/linux-3.18.24/sound/usb/index.html">rtl96-5690pro-762</a></b>
</td>
<td>linux-3.18.24/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../rtl96-5690pro-762/linux-3.18.24/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/RTL96" class="mw-redirect" title="RTL96">RTL96</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/5690pro" class="mw-redirect" title="5690pro">5690pro</a>
</td>
<td style="text-align:center;">7.62
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../rtl96-5690pro-762/listings/rtl96-5690pro-762-linux-3.18.24-diff.html">3.18.24</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-5690-pro/source-files-FRITZ.Box_5690_Pro-rtl9601-07.62.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../scorpion-1750e-727/linux-4.4.60/sound/usb/index.html">scorpion-1750e-727</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../scorpion-1750e-727/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../scorpion-7490-727/linux-4.4.60/sound/usb/index.html">scorpion-7490-727</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../scorpion-7490-727/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../seale-7590ac-750/linux-4.9.218/sound/usb/index.html">seale-7590ac-750</a></b>
</td>
<td>linux-4.9.218/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ac-750/linux-4.9.218/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../seale-7590ax-750/linux-4.9.218/sound/usb/index.html">seale-7590ax-750</a></b>
</td>
<td>linux-4.9.218/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ax-750/linux-4.9.218/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Seale" class="mw-redirect" title="Seale">Seale</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7590ax" class="mw-redirect" title="7590ax">7590ax</a>
</td>
<td style="text-align:center;">7.50
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ax-750/listings/seale-7590ax-750-linux-4.9.218-diff.html">4.9.218</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7590-ax/source-files-FRITZ.Box_7590_AX-grx5-07.50.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../seale-7590ax-800/linux-4.9.325/sound/usb/index.html">seale-7590ax-800</a></b>
</td>
<td>linux-4.9.325/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ax-800/linux-4.9.325/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Seale" class="mw-redirect" title="Seale">Seale</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7590ax" class="mw-redirect" title="7590ax">7590ax</a>
</td>
<td style="text-align:center;">8.00
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../seale-7590ax-800/listings/seale-7590ax-800-linux-4.9.325-diff.html">4.9.325</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7590-ax/source-files-FRITZ.Box_7590_AX-grx5-08.00.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../ur8-7270-606/linux-2.6.32.60/sound/usb/index.html">ur8-7270-606</a></b>
</td>
<td>linux-2.6.32.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ur8-7270-606/linux-2.6.32.60/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/UR8" class="mw-redirect" title="UR8">UR8</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/7270" class="mw-redirect" title="7270">7270</a>
</td>
<td style="text-align:center;">6.06
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../ur8-7270-606/listings/ur8-7270-606-linux-2.6.32.60-diff.html">2.6.32.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzbox/fritzbox-7270-v3/fritzbox7270-source-files--06.06.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../virian-300e-630/linux-2.6.32.61/sound/usb/index.html">virian-300e-630</a></b>
</td>
<td>linux-2.6.32.61/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../virian-300e-630/linux-2.6.32.61/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Virian" class="mw-redirect" title="Virian">Virian</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/300e" class="mw-redirect" title="300e">300e</a>
</td>
<td style="text-align:center;">6.30
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../virian-300e-630/listings/virian-300e-630-linux-2.6.32.61-diff.html">2.6.32.61</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzwlan/fritzwlan-repeater-300e/FRITZ_WLAN_Repeater_300E_source_files.06.30.tar.gz">Download</a>
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../vr9-7490-729/linux-3.10.107/sound/usb/index.html">vr9-7490-729</a></b>
</td>
<td>linux-3.10.107/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../vr9-7490-729/linux-3.10.107/sound/usb/Makefile/index.html">Makefile</a>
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
</td></tr><tr><td><b><a rel="nofollow" class="external text" href="../wasp-540e-714/linux-4.4.60/sound/usb/index.html">wasp-540e-714</a></b>
</td>
<td>linux-4.4.60/sound/usb
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../wasp-540e-714/linux-4.4.60/sound/usb/Makefile/index.html">Makefile</a>
</td>
<td style="text-align:center;"><a href="../wiki/Wasp" class="mw-redirect" title="Wasp">Wasp</a>
</td>
<td style="text-align:center;"><a href="../w/index.php?title=MIPS&amp;action=edit&amp;redlink=1" class="new" title="MIPS (page does not exist)">MIPS</a>
</td>
<td style="text-align:center;"><a href="../wiki/540e" class="mw-redirect" title="540e">540e</a>
</td>
<td style="text-align:center;">7.14
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../wasp-540e-714/listings/wasp-540e-714-linux-4.4.60-diff.html">4.4.60</a>
</td>
<td style="text-align:center;"><a rel="nofollow" class="external text" href="../fritzpowerline/fritzpowerline-540e/source-files-FRITZ.Powerline_540E-wasp-07.14.tar.gz">Download</a>
</td></tr><tr><th scope="row" colspan="9">43 directories containing snd-usb-audio.ko source code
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
<td><b><a href="../w/index.php?title=Property:CONFIG_SND_USB_AUDIO&amp;action=edit&amp;redlink=1" class="new" title="Property:CONFIG SND USB AUDIO (page does not exist)">CONFIG_SND_USB_AUDIO</a></b>
</td>
<td style="text-align:center;">
</td>
<td style="text-align:center;">
</td>
<td>
</td>
<td style="text-align:center;">
</td></tr><tr><td>Enabled by
</td>
<td style="text-align:center;">kcfg
</td>
<td><b><a href="../w/index.php?title=Property:CONFIG_SND_USB_AUDIO_USE_MEDIA_CONTROLLER&amp;action=edit&amp;redlink=1" class="new" title="Property:CONFIG SND USB AUDIO USE MEDIA CONTROLLER (page does not exist)">CONFIG_SND_USB_AUDIO_USE_MEDIA_CONTROLLER</a></b>
</td>
<td style="text-align:center;">
</td>
<td style="text-align:center;">
</td>
<td>
</td>
<td style="text-align:center;">
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">mod
</td>
<td><b><a href="../wiki/Property:snd-hwdep.ko" title="Property:snd-hwdep.ko">snd-hwdep.ko</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>Hardware dependent layer (GPL)
</td>
<td style="text-align:center;">Linux
</td></tr><tr><td>Depends on
</td>
<td style="text-align:center;">mod
</td>
<td><b><a href="../wiki/Property:snd-usbmidi-lib.ko" title="Property:snd-usbmidi-lib.ko">snd-usbmidi-lib.ko</a></b>
</td>
<td style="text-align:center;">2
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>USB Audio/MIDI helper module (GPL)
</td>
<td style="text-align:center;">Linux
</td></tr><tr><th scope="row" colspan="7">4 dependencies for this module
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
</th></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_LTE" title="FRITZ!Box 6850 LTE">FRITZ!Box 6850 LTE</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>./kernel/sound/usb
</td>
<td style="text-align:center;">189k
</td></tr><tr><td><b><a href="../wiki/FRITZ!Box_6850_5G" title="FRITZ!Box 6850 5G">FRITZ!Box 6850 5G</a></b>
</td>
<td style="text-align:center;"><b>7.90</b>
</td>
<td>./kernel/sound/usb
</td>
<td style="text-align:center;">189k
</td></tr><tr><th scope="row" colspan="4">2 models use this module
</th></tr></tbody></table><h2><span class="mw-headline" id="Symbols">Symbols</span></h2>
<p>Daily updated index of all symbols of this module. Last update: 2024-10-07 06:43 GMT.<br></p>
<table class="wikitable smwtable sortable"><tbody><tr><th>Firmware
</th>
<th>Symbol
</th></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>add_chmap</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>add_new_ctl</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>add_single_ctl_with_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>append_ctl_name</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>build_audio_procunit</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>build_feature_ctl</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>check_input_term</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>check_mapped_name</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>cleanup_module</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>convert_signed_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>copy_to_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_align_transfer_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_any_midi_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_auto_midi_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_auto_pcm_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_autodetect_quirks</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_composite_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_fixed_stream_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_standard_audio_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_standard_mixer_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>create_uaxx_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>deactivate_urbs</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>find_audio_control_unit</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>find_map</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>free_substream.part.0</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_abs_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_ctl_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_min_max_with_quirks</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_relative_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_sample_rate_v2</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>get_term_name</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>hw_check_valid_format</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>hw_rule_channels</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>hw_rule_format</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>hw_rule_period_time</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>hw_rule_rate</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>ignore_interface_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>init_module</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_feature_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_feature_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_feature_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_procunit_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_procunit_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_selector_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_selector_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>mixer_ctl_selector_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>parse_audio_format_rates_v1</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>parse_audio_format_rates_v2</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>parse_audio_unit</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>parse_audio_unit.part.5</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>parse_uac2_sample_rate_range</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>prepare_outbound_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>prepare_playback_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>queue_pending_output_urbs</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>release_urbs</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>restore_mixer_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>retire_capture_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>retire_playback_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_controls_create_generic</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_enum_dynamic_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_enum_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_enum_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_enum_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_enum_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_meter_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_switch_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>scarlett_ctl_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>set_format</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_audigy2nx_led_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_audigy2nx_led_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_audigy2nx_led_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_audigy2nx_led_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_complete_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_create_std_mono_ctl_offset</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emu0204_ch_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emu0204_ch_switch_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emu0204_ch_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emu0204_ch_switch_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emu0204_ch_switch_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_emuusb_set_samplerate</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ftu_create_effect_switch</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ftu_eff_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ftu_eff_switch_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ftu_eff_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ftu_eff_switch_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_mbox1_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_mbox1_switch_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_mbox1_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_mbox1_switch_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_mbox1_switch_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_default_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_default_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_default_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_mask_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_microii_spdif_switch_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_nativeinstruments_control_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_nativeinstruments_control_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_nativeinstruments_create_mixer</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_ni_update_cur_val</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_scarlett_controls_create</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_add_audio_stream</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_add_endpoint</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_apply_boot_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_apply_interface_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_audio_create_proc</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_audio_dev_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_audio_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_audio_pcm_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_autoresume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_autosuspend</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_capture_close</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_capture_open</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_clock_find_source</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_cm106_write_int_reg</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_combine_bytes</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_copy_string_desc</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_create_mixer</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_create_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_create_stream</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_ctl_msg</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_ctl_msg_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_deactivate</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_implicit_feedback_sink</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_next_packet_size</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_release</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_set_params</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_start</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_start_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_stop</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_endpoint_sync_pending_stop</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_find_clock_source</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_find_csint_desc</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_find_desc</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_get_cur_mix_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_get_sample_rate_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_handle_sync_urb</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_hw_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_hw_params</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_init_pitch</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_init_sample_rate</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_init_substream</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_interface_dsd_format_quirks</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_is_big_endian_format</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_lock_shutdown</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_add_list</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_apply_create_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_controls</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_dev_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_disconnect</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_dump_cval</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_elem_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_elem_init_std</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_fu_apply_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_interrupt</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_notify_id</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_rc_memory_change</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_set_ctl_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_suspend</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_mixer_vol_tlv</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_parse_audio_format</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_parse_audio_interface</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_parse_datainterval</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_pcm_close</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_pcm_delay</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_pcm_open</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_pcm_pointer</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_pcm_prepare</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_playback_close</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_playback_open</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_proc_pcm_format_add</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_sbrc_hwdep_poll</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_sbrc_hwdep_read</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_select_mode_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_set_cur_mix_value</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_set_format_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_set_interface_quirk</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_set_pcm_ops</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_soundblaster_remote_complete</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_substream_capture_trigger</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_substream_playback_trigger</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_usb_unlock_shutdown</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_xonar_u1_switch_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_xonar_u1_switch_put</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_xonar_u1_switch_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>snd_xonar_u1_switch_update</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>start_endpoints</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>stop_endpoints</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>uac_clock_selector_get_val</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_disconnect</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_driver_exit</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_driver_init</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_probe</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_reset_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_resume</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_audio_suspend</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_chmap_ctl_get</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_chmap_ctl_info</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_chmap_ctl_tlv</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>usb_mixer_selector_elem_free</b>
</td></tr><tr><td style="text-align:center;"><b>7.90</b>
</td>
<td><b>wait_clear_urbs</b>
</td></tr><tr><th scope="row" colspan="2">211 symbols for this module
</th></tr></tbody></table><p class="mw-empty-elt">
</p>
<h2><span class="mw-headline" id="SMW-Browser">SMW-Browser</span></h2>
<div class="smwb-container" data-subject="snd-usb-audio.ko#102#" data-options='{"dir":null,"offset":null,"printable":null,"showInverse":false,"showAll":true,"including":true}'><div class="smwb-status"><noscript><div class="smw-callout smw-callout-error">It is suspected that JavaScript is disabled or not available and we recommend to use a browser where this is supported. Other options are discussed on the <a rel="nofollow" class="external text" href="../wiki/Help%3A$smwgBrowseByApi/index.html">$smwgBrowseByApi</a> settings page.</div></noscript></div><div class="smwb-emptysheet is-disabled"><span class="smw-overlay-spinner large inline"></span><div class="smwb-content"><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-title"><a href="../wiki/Property:snd-usb-audio.ko" title="Property:snd-usb-audio.ko">Property:snd-usb-audio.ko</a></div></div><div class="smw-table smwb-factbox smwb-bottom"><div class="smw-table-row smwb-propvalue"><div class="smw-table-cell smwb-cell smwb-prophead"></div><div class="smw-table-cell smwb-cell smwb-propval">Information is currently being retrieved from the backend.</div></div></div><div class="smw-table smwb-factbox"><div class="smw-table-row smwb-center"> </div></div></div></div></div>



</div><div id="smwfootbr"></div><div id="smw-propertylist-redirect"><h2>Synonyms</h2>
<p>Showing 1 related property.</p><h3>s</h3>
<ul><li><a href="../wiki/snd-usb-audio.ko" class="mw-redirect" title="snd-usb-audio.ko">snd-usb-audio.ko</a></li></ul>
</div></div><div class="printfooter">
Retrieved from "<a dir="ltr" href="../w/index__q46313f028b2d.php">https://boxmatrix.info/w/index.php?title=Property:snd-usb-audio.ko&amp;oldid=176788</a>"</div>
<div id="catlinks" class="catlinks" data-mw="interface"><div id="mw-normal-catlinks" class="mw-normal-catlinks"><a href="../wiki/Special:Categories" title="Special:Categories">Categories</a>: <ul><li><a href="../w/index.php?title=Category:GPL-Browsers&amp;action=edit&amp;redlink=1" class="new" title="Category:GPL-Browsers (page does not exist)">GPL-Browsers</a></li><li><a href="../w/index.php?title=Category:Kernel-Modules&amp;action=edit&amp;redlink=1" class="new" title="Category:Kernel-Modules (page does not exist)">Kernel-Modules</a></li><li><a href="../wiki/Category:Shell-Commands" title="Category:Shell-Commands">Shell-Commands</a></li><li><a href="../w/index.php?title=Category:Command-Index&amp;action=edit&amp;redlink=1" class="new" title="Category:Command-Index (page does not exist)">Command-Index</a></li><li><a href="../w/index.php?title=Category:External-Objects&amp;action=edit&amp;redlink=1" class="new" title="Category:External-Objects (page does not exist)">External-Objects</a></li><li><a href="../wiki/Category:Index" title="Category:Index">Index</a></li></ul></div></div><!-- end content --><div class="visualClear"></div></div></div></div><div id="column-one" lang="en" dir="ltr"><h2>Navigation menu</h2><div role="navigation" class="portlet" id="p-cactions" aria-labelledby="p-cactions-label"><h3 id="p-cactions-label" lang="en" dir="ltr">Views</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="ca-nstab-property" class="selected"><a href="../wiki/Property:snd-usb-audio.ko">Property</a></li><li id="ca-talk" class="new"><a href="../w/index.php?title=Property_talk:snd-usb-audio.ko&amp;action=edit&amp;redlink=1" rel="discussion" title="Discussion about the content page (page does not exist) [t]" accesskey="t">Discussion</a></li><li id="ca-viewsource"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;action=edit" title="This page is protected.&#10;You can view its source [e]" accesskey="e">View source</a></li><li id="ca-history"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;action=history" title="Past revisions of this page [h]" accesskey="h">History</a></li></ul></div></div><div role="navigation" class="portlet" id="p-personal" aria-labelledby="p-personal-label"><h3 id="p-personal-label" lang="en" dir="ltr">Personal tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="pt-login"><a href="../w/index.php?title=Special:UserLogin&amp;returnto=Property%3Asnd-usb-audio.ko&amp;returntoquery=oldid%3D176765%26curid%3D89401%26diff%3D176788" title="You are encouraged to log in; however, it is not mandatory [o]" accesskey="o">Log in</a></li></ul></div></div><div class="portlet" id="p-logo" role="banner"><a href="../wiki/BoxMatrix" class="mw-wiki-logo" title="Visit the main page"></a></div><div role="navigation" class="portlet generated-sidebar" id="p-navigation" aria-labelledby="p-navigation-label"><h3 id="p-navigation-label" lang="en" dir="ltr">Navigation</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-BoxMatrix-home"><a href="../wiki/BoxMatrix">BoxMatrix home</a></li><li id="n-Wiki-changes-blog"><a href="../wiki/Wiki-Blog">Wiki changes blog</a></li><li id="n-recentchanges"><a href="../wiki/Special:RecentChanges" title="A list of recent changes in the wiki [r]" accesskey="r">Recent changes</a></li><li id="n-randompage"><a href="../wiki/Special:Random" title="Load a random page [x]" accesskey="x">Random page</a></li><li id="n-RSS-feeds"><a href="../wiki/RSS-Feeds">RSS-feeds</a></li></ul></div></div><div role="search" class="portlet" id="p-search"><h3 id="p-search-label" lang="en" dir="ltr"><label for="searchInput">Search</label></h3><div class="pBody" id="searchBody"><form action="../w/index.php" id="searchform"><input type="hidden" value="Special:Search" name="title"/><input type="search" name="search" placeholder="Search BoxMatrix" title="Search BoxMatrix [f]" accesskey="f" id="searchInput"/><input type="submit" name="go" value="Go" title="Go to a page with this exact name if it exists" id="searchGoButton" class="searchButton"/>&#160; <input type="submit" name="fulltext" value="Search" title="Search the pages for this text" id="mw-searchButton" class="searchButton"/></form></div></div><div role="navigation" class="portlet" id="p-tb" aria-labelledby="p-tb-label"><h3 id="p-tb-label" lang="en" dir="ltr">Tools</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="t-whatlinkshere"><a href="../wiki/Special:WhatLinksHere/Property:snd-usb-audio.ko" title="A list of all wiki pages that link here [j]" accesskey="j">What links here</a></li><li id="t-recentchangeslinked"><a href="../wiki/Special:RecentChangesLinked/Property:snd-usb-audio.ko" rel="nofollow" title="Recent changes in pages linked from this page [k]" accesskey="k">Related changes</a></li><li id="t-specialpages"><a href="../wiki/Special:SpecialPages" title="A list of all special pages [q]" accesskey="q">Special pages</a></li><li id="t-print"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;oldid=176765&amp;curid=89401&amp;diff=176788&amp;printable=yes" rel="alternate" title="Printable version of this page [p]" accesskey="p">Printable version</a></li><li id="t-permalink"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;oldid=176788" title="Permanent link to this revision of the page">Permanent link</a></li><li id="t-info"><a href="../w/index.php?title=Property:snd-usb-audio.ko&amp;action=info" title="More information about this page">Page information</a></li><li id="t-smwbrowselink"><a href="../wiki/Special:Browse/:Property:snd-2Dusb-2Daudio.ko" rel="search">Browse properties</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-chat" aria-labelledby="p-chat-label"><h3 id="p-chat-label" lang="en" dir="ltr">chat</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-IRC-Channels"><a href="../wiki/IRC-Channels">IRC-Channels</a></li><li id="n-IRC-Bots"><a href="../wiki/IRC-Bots">IRC-Bots</a></li><li id="n-BoxMatrix-Bot"><a href="../wiki/BoxMatrix-Bot">BoxMatrix-Bot</a></li><li id="n-FritzBot-Emu"><a href="../wiki/FritzBot-Emu">FritzBot-Emu</a></li><li id="n-FritzBot-Aliases"><a href="../wiki/FritzBot-Aliases">FritzBot-Aliases</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-project" aria-labelledby="p-project-label"><h3 id="p-project-label" lang="en" dir="ltr">project</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-About-BoxMatrix"><a href="../wiki/Project:About">About BoxMatrix</a></li><li id="n-Export-content"><a href="../wiki/Project:Export">Export content</a></li><li id="n-Privacy-policy"><a href="../wiki/Project:Privacy">Privacy policy</a></li><li id="n-Disclaimers"><a href="../wiki/Project:Disclaimers">Disclaimers</a></li><li id="n-Copyrights"><a href="../wiki/Project:Copyrights">Copyrights</a></li><li id="n-Credits"><a href="../wiki/Project:Credits">Credits</a></li><li id="n-Please-contribute.21"><a href="../wiki/Project:Contribute">Please contribute!</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-developers" aria-labelledby="p-developers-label"><h3 id="p-developers-label" lang="en" dir="ltr">developers</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Development"><a href="../wiki/Development">Development</a></li><li id="n-GPL-Browser"><a href="../wiki/GPL-Browser">GPL-Browser</a></li><li id="n-SVN-Server"><a href="../wiki/SVN-Server">SVN-Server</a></li><li id="n-Trac-Server"><a href="../wiki/Trac-Server">Trac-Server</a></li></ul></div></div><div role="navigation" class="portlet generated-sidebar" id="p-admin" aria-labelledby="p-admin-label"><h3 id="p-admin-label" lang="en" dir="ltr">admin</h3><div class="pBody"><ul lang="en" dir="ltr"><li id="n-Contact-admin"><a href="../wiki/Special:Contact">Contact admin</a></li><li id="n-Admin-log-in"><a href="../wiki/Special:UserLogin">Admin log in</a></li><li id="n-AVM-wishlist"><a href="../wiki/AVM-Wishlist">AVM wishlist</a></li><li id="n-Freetz-findings"><a href="../wiki/Freetz-Findings">Freetz findings</a></li><li id="n-Todo-scratchpad"><a href="../wiki/Project:TODO">Todo scratchpad</a></li></ul></div></div></div><!-- end of the left (by default at least) column --><div class="visualClear"></div><div id="footer" role="contentinfo" lang="en" dir="ltr"><div id="f-copyrightico" class="footer-icons"><a href="../licenses/by-sa/3.0/index.html"><img src="../w/resources/assets/licenses/cc-by-sa.png" alt="Creative Commons Attribution-ShareAlike" width="88" height="31"/></a></div><div id="f-poweredbyico" class="footer-icons"><a href="../index.html"><img src="../w/resources/assets/poweredby_mediawiki_88x31.png" alt="Powered by MediaWiki" srcset="/w/resources/assets/poweredby_mediawiki_132x47.png 1.5x, /w/resources/assets/poweredby_mediawiki_176x62.png 2x" width="88" height="31"/></a><a href="../wiki/Semantic_MediaWiki/index.html"><img src="../w/extensions/SemanticMediaWiki/includes/../res/images/smw_button.png" alt="Powered by Semantic MediaWiki" width="88" height="31"/></a></div><ul id="f-list"><li id="lastmod"> This page was last edited on 6 October 2024, at 22:01.</li><li id="copyright">Content is available under <a href="../wiki/Project:Copyrights" title="Project:Copyrights">Creative Commons Attribution-ShareAlike</a> unless otherwise noted.</li><li id="privacy"><a href="../wiki/Project:Privacy_policy" class="mw-redirect" title="Project:Privacy policy">Privacy policy</a></li><li id="about"><a href="../wiki/Project:About" title="Project:About">About BoxMatrix</a></li><li id="disclaimer"><a href="../wiki/Project:General_disclaimer" class="mw-redirect" title="Project:General disclaimer">Disclaimers</a></li></ul></div></div><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgPageParseReport":{"smw":{"limitreport-intext-parsertime":0.001},"limitreport":{"cputime":"0.325","walltime":"0.553","ppvisitednodes":{"value":5656,"limit":1000000},"ppgeneratednodes":{"value":10554,"limit":1000000},"postexpandincludesize":{"value":282364,"limit":4194304},"templateargumentsize":{"value":118831,"limit":4194304},"expansiondepth":{"value":10,"limit":40},"expensivefunctioncount":{"value":0,"limit":100},"unstrip-depth":{"value":0,"limit":20},"unstrip-size":{"value":1505,"limit":5000000},"timingprofile":["100.00%  359.179      1 -total","100.00%  359.179      1 Template:KernelModule"," 99.11%  355.977      1 Template:Command"," 35.30%  126.782      1 Template:gplbrowser"," 19.37%   69.579    211 Template:command_symbol"," 15.81%   56.784     43 Template:gpl_module","  9.04%   32.474      5 Template:updated","  5.88%   21.125      1 Template:parameters","  2.88%   10.352      2 Template:h2","  1.93%    6.915      1 Template:Navi"]},"cachereport":{"timestamp":"20241008041304","ttl":0,"transientcontent":true}}});});</script><script>(window.RLQ=window.RLQ||[]).push(function(){mw.config.set({"wgBackendResponseTime":1706});});</script></body></html>