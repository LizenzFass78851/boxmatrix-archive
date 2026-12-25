<?xml version="1.0"?>
<feed xmlns="../2005/Atom" xml:lang="en">
	<id>https://boxmatrix.info/w/api.php?action=feedcontributions&amp;user=Hippie2000&amp;feedformat=atom</id>
	<title>BoxMatrix - User contributions [en]</title>
	<link rel="self" type="application/atom+xml" href="../w/api__qf9662e11bea6.php"/>
	<link rel="alternate" type="text/html" href="../wiki/Special%3AContributions/Hippie2000/index.html"/>
	<updated>2022-06-17T23:34:24Z</updated>
	<subtitle>User contributions</subtitle>
	<generator>MediaWiki 1.31.1</generator>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125954</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__q80d3ead0b3dc.php"/>
		<updated>2022-06-17T21:29:18Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
If runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the [[SSDP]] port for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, which links to these [[XML-Files]]:&lt;br /&gt;
&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusdesc.xml]]&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusSCPD.xml]]&lt;br /&gt;
&lt;br /&gt;
This device only provides the {{c|GetNexusPort}} action, which returns the port number as {{c|NewNexusPort}}.&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed worker endpoint:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125953</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__qf3305b81a33b.php"/>
		<updated>2022-06-17T20:10:26Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
If runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the [[SSDP]] port for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, which links to these [[XML-Files]]:&lt;br /&gt;
&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusdesc.xml]]&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusSCPD.xml]]&lt;br /&gt;
&lt;br /&gt;
This device only provides the {{c|GetNexusPort}} action, which returns the port number as {{c|NewNexusPort}}.&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125952</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__q941270c92b05.php"/>
		<updated>2022-06-17T20:07:14Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the port for [[SSDP]] for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, which links to these [[XML-Files]]:&lt;br /&gt;
&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusdesc.xml]]&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusSCPD.xml]]&lt;br /&gt;
&lt;br /&gt;
This device only provides the {{c|GetNexusPort}} action, which returns the port number as {{c|NewNexusPort}}.&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125951</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__q77dfccaa1521.php"/>
		<updated>2022-06-17T20:00:16Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the port for [[SSDP]] for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, which links to these [[XML-Files]]:&lt;br /&gt;
&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusdesc.xml]]&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusSCPD.xml]]&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125950</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__qd9f4ff43c037.php"/>
		<updated>2022-06-17T19:57:21Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the port for [[SSDP]] for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, which links to [[avmnexusdesc.xml]]:&lt;br /&gt;
&lt;br /&gt;
 &amp;lt;nowiki&amp;gt;http://192.168.178.1:49000/&amp;lt;/nowiki&amp;gt;[[avmnexusdesc.xml]]&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125949</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__qc06b00301562.php"/>
		<updated>2022-06-17T19:51:49Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], the port for [[SSDP]] for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, represented by [[avmnexusdesc.xml]].&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125948</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__qa1a9dde20ead.php"/>
		<updated>2022-06-17T19:50:17Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], [[SSDP]] for discovery of [[UPnP]] devices. The master provides the {{c|avmnexus}} [[UPnP]] device, represented by [[avmnexusdesc.xml]].&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125947</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__qca6089109c05.php"/>
		<updated>2022-06-17T19:40:29Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
It runnung as a [[Mesh]] master avmnexusd serves a network port for the clients. It has no fixed port number but uses a random&amp;lt;br&amp;gt;&lt;br /&gt;
port above 50.000, one single port for all [[Mesh]] repeaters.&lt;br /&gt;
&lt;br /&gt;
A [[Mesh]] repeater finds the port of the master by [[UPnP]] discovery, that's why avmnexusd serves [[Port-1900-udp]], [[SSDP]] for discovery of [[UPnP]] devices.  &lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125946</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__q25a2b8b6e13b.php"/>
		<updated>2022-06-17T14:52:57Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&amp;lt;br&amp;gt;&lt;br /&gt;
All [[Mesh]] repeaters contact the same port of the [[Mesh]] master.&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:avmnexusd_(avmcmd)&amp;diff=125945</id>
		<title>Property:avmnexusd (avmcmd)</title>
		<link rel="alternate" type="text/html" href="../w/index__q7202eb741205.php"/>
		<updated>2022-06-17T14:44:41Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AVMCommand&lt;br /&gt;
| Goto = {{go|Examples}}{{go|Endpoints}}{{go|Workers}}{{go|Events}}{{go|Source}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''avmnexusd''' is the [[Mesh]] configuration peering daemon.&amp;lt;br&amp;gt; &lt;br /&gt;
While [[meshd]] manages the topology avmnexusd manages the configuration peering of meshed services across the network.&lt;br /&gt;
&lt;br /&gt;
fw 7.29 help:&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# avmnexusd -?&lt;br /&gt;
 &lt;br /&gt;
 usage: avmnexusd avmnexusd [options]&lt;br /&gt;
 &lt;br /&gt;
 options:&lt;br /&gt;
   -?                 - print this help&lt;br /&gt;
   -f                 - run in foreground. (NOTSET)&lt;br /&gt;
   -s                 - stop daemon. (NOTSET)&lt;br /&gt;
   -v                 - verbose. (NOTSET)&lt;br /&gt;
   -p INTEGER         - Master: Listen-Port. (0)&lt;br /&gt;
   -D STRING          - switch debug logs on. (FUNC)&lt;br /&gt;
 &lt;br /&gt;
 start daemon:   avmnexusd&lt;br /&gt;
 stop daemon :   avmnexusd -s&lt;br /&gt;
&lt;br /&gt;
{{h2|Examples}}&lt;br /&gt;
&lt;br /&gt;
The easiest way to see what avmnexusd shares is to list it:&amp;lt;br&amp;gt;&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] master can share:'''&amp;lt;br&amp;gt;&lt;br /&gt;
Meshed devices are handled by [[MAC]] address. The {{r|Workers}} below show who performs the sharing.&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: dc:39:6f:XX:XX:XX&lt;br /&gt;
 Mode: Master, Port=58940&lt;br /&gt;
 Next: RequestId=11697 LocalVcid=6304&lt;br /&gt;
 &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    Auth&lt;br /&gt;
    boxnotify&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    Fon&lt;br /&gt;
    MacList&lt;br /&gt;
    Mailer&lt;br /&gt;
    MeshConfig&lt;br /&gt;
    meshd&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    Phonebook&lt;br /&gt;
    PhonebookEvent&lt;br /&gt;
    RemoteEventlog&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigMaster&lt;br /&gt;
    WLANStationExchangeMaster&lt;br /&gt;
&lt;br /&gt;
'''Listing of what a fw 7.29 [[Mesh]] repeater is configured to use of the above:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus globals&lt;br /&gt;
 &lt;br /&gt;
 MyId: c8:0e:14:XX:XX:XX&lt;br /&gt;
 Mode: Slave to 192.168.178.1%13:58940&lt;br /&gt;
 Next: RequestId=519 LocalVcid=1419&lt;br /&gt;
 &lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
 &lt;br /&gt;
 root@fritz2:/var/mod/root# [[aicmd]] avmnexusd avmnexus connections&lt;br /&gt;
 &lt;br /&gt;
 c8:0e:14:XX:XX:XX: usable, I am trusted   Peer trusted  &lt;br /&gt;
    aha::ep::oldapi&lt;br /&gt;
    CtlmgrTimerConfig&lt;br /&gt;
    MacList&lt;br /&gt;
    NetworkDevices&lt;br /&gt;
    UpdateCheck&lt;br /&gt;
    WLANConfigSlave&lt;br /&gt;
    WLANStationExchangeSlave&lt;br /&gt;
&lt;br /&gt;
'''Listing of how many bytes have been peered to / from each client and subscribed service:'''&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd avmnexus apiclients&lt;br /&gt;
 &lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='meshd'&lt;br /&gt;
    vcid=17, peer_vcid=29163, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 179293 (5428434 bytes), rx: 830673 (139276919 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='boxnotify'&lt;br /&gt;
    vcid=18, peer_vcid=29164, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (113 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='RemoteEventlog'&lt;br /&gt;
    vcid=19, peer_vcid=29165, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 2 (6 bytes), rx: 16 (6768 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeSlave'&lt;br /&gt;
    vcid=28, peer_vcid=29168, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 14753 (2467417 bytes), rx: 0 (0 bytes)&lt;br /&gt;
 peer=cc:ce:1e:XX:XX:XX endpoint='WLANStationExchangeMaster'&lt;br /&gt;
    vcid=32, peer_vcid=29169, window=32768, lastwindow_sent=32768&lt;br /&gt;
    tx: 0 (0 bytes), rx: 29504 (25107904 bytes)&lt;br /&gt;
 &amp;lt;snip&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{endpoint}}&lt;br /&gt;
&lt;br /&gt;
 root@fritz1:/var/mod/root# [[aicmd]] avmnexusd&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-own|7.01}}&lt;br /&gt;
 &lt;br /&gt;
 avmnexus globals                         - show globals&lt;br /&gt;
 avmnexus connections                     - show connections&lt;br /&gt;
 avmnexus apiclients                      - show apiclients&lt;br /&gt;
 avmnexus allpeers                        - show all peers&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-ewnwlinux}}&lt;br /&gt;
 &lt;br /&gt;
{{aicmd-avmcsock}}&lt;br /&gt;
&lt;br /&gt;
{{h2|Workers}}&lt;br /&gt;
&lt;br /&gt;
avmnexusd does the peering of the meshable config but the export / import is performed by a range of external daemons,&amp;lt;br&amp;gt;&lt;br /&gt;
here called {{c|Workers}}. Each worker provides an endpoint with the name {{c|avmnexus_&amp;lt;service&amp;gt;.ctl}} with &amp;lt;service&amp;gt; being&amp;lt;br&amp;gt;&lt;br /&gt;
one of the avmnexus globals listed in the {{r|Examples}} above. This endpoint is then registered using [[libavmnexus.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
For example: [[pbd]] registers [[avmnexus_Phonebook.ctl]] and [[avmnexus_PhonebookEvent.ctl]] with avmnexusd.&amp;lt;br&amp;gt;&lt;br /&gt;
A few daemons use an older [[API]] to avmnexusd without socket / endpoint, they register with [[libavmnexus_nocsock.so]].&lt;br /&gt;
&lt;br /&gt;
{{worker-sockets}}&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
{{source|/sbin/avmnexusd|7.39}}&lt;br /&gt;
 &lt;br /&gt;
 ar7/avmnexusd/avmnexus.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_lib.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_msg.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_config.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_upnp.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_discovery.c&lt;br /&gt;
 ar7/avmnexusd/avmnexus_cert.c&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125944</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q211977304b76.php"/>
		<updated>2022-06-16T20:05:12Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
The sender of this state is [[multid]] which calls these functions:&lt;br /&gt;
* {{c|fwacl_get_config}}, {{c|fwacl_set_config}}&lt;br /&gt;
* {{c|fwacl_find_client}}, {{c|fwacl_append_client}}&lt;br /&gt;
* {{c|fwaclclient_append_ipaddr}}, {{c|fwaclclient_append_ip6addr}}, {{c|fwaclclient_append_ip6prefix}}&lt;br /&gt;
&lt;br /&gt;
So the [[FWACL]] is a list of clients, with appended IPs or prefixes each. There are 2 related error messages in [[multid]]:&lt;br /&gt;
&lt;br /&gt;
 fwacl: can't find client for uniqid %u&lt;br /&gt;
 fwacl: can't find landevices for %s&lt;br /&gt;
&lt;br /&gt;
[[dsld.service]] contains a comment explaining why [[multid.service]] needs to be started before [[dsld]]:&lt;br /&gt;
&lt;br /&gt;
 ; [[multid]] sets up necessary network interfaces and sends '''fwacl''' configuration ([[IGD]] part)&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125943</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q6f0350be8ad6.php"/>
		<updated>2022-06-16T20:01:54Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
The sender of this state is [[multid]] which calls these functions:&lt;br /&gt;
* {{c|fwacl_get_config}}, {{c|fwacl_set_config}}&lt;br /&gt;
* {{c|fwacl_find_client}}, {{c|fwacl_append_client}}&lt;br /&gt;
* {{c|fwaclclient_append_ipaddr}}, {{c|fwaclclient_append_ip6addr}}, {{c|fwaclclient_append_ip6prefix}}&lt;br /&gt;
&lt;br /&gt;
So the [[FWACL]] is a list of clients, with appended IPs or prefixes each. There are 2 related error messages in [[multid]]:&lt;br /&gt;
&lt;br /&gt;
 fwacl: can't find client for uniqid %u&lt;br /&gt;
 fwacl: can't find landevices for %s&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125942</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q48d1a58303f0.php"/>
		<updated>2022-06-16T19:58:58Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
The sender of this state is [[multid]] which calls these functions:&lt;br /&gt;
* {{c|fwacl_get_config}}, {{c|fwacl_set_config}}&lt;br /&gt;
* {{c|fwacl_find_client}}, {{c|fwacl_append_client}}&lt;br /&gt;
* {{c|fwaclclient_append_ipaddr}}, {{c|fwaclclient_append_ip6addr}}, {{c|fwaclclient_append_ip6prefix}}&lt;br /&gt;
&lt;br /&gt;
So the [[FWACL]] is a list of clients, with appended IPs or prefixes each.&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125941</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__qb7ad2d01f987.php"/>
		<updated>2022-06-16T19:57:22Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
The sender of this event is [[multid]] which calls these functions:&lt;br /&gt;
* {{c|fwacl_get_config}}, {{c|fwacl_set_config}}&lt;br /&gt;
* {{c|fwacl_find_client}}, {{c|fwacl_append_client}}&lt;br /&gt;
* {{c|fwaclclient_append_ipaddr}}, {{c|fwaclclient_append_ip6addr}}, {{c|fwaclclient_append_ip6prefix}}&lt;br /&gt;
&lt;br /&gt;
So the [[FWACL]] is a list of clients, with appended IPs or prefixes each.&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125940</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__qcd7914f264ca.php"/>
		<updated>2022-06-16T19:54:29Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
The sender of this event is [[multid]] which calls these functions:&lt;br /&gt;
* {{c|fwacl_get_config}}, {{c|fwacl_set_config}}&lt;br /&gt;
* {{c|fwacl_find_client}}, {{c|fwacl_append_client}}&lt;br /&gt;
* {{c|fwaclclient_append_ipaddr}}, {{c|fwaclclient_append_ip6addr}}, {{c|fwaclclient_append_ip6prefix}}&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125939</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q68bad2e3202c.php"/>
		<updated>2022-06-16T19:44:23Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners if this state call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125938</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__qc43cd1aa9c02.php"/>
		<updated>2022-06-16T19:42:04Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
All listeners call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[dsld]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_someone_allowed}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[pcpd]] calls the functions {{c|fwacl_client_allowed}} and {{c|fwacl_peek_config}}.&amp;lt;br&amp;gt;&lt;br /&gt;
[[showfwacl]] only calls {{c|fwacl_peek_config}}.&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125937</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__qdbe7ff8a0abf.php"/>
		<updated>2022-06-16T19:32:12Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&amp;lt;br&amp;gt;&lt;br /&gt;
All listeners call the function {{c|fwacl_init}}, these are [[dsld]], [[pcpd]] and [[showfwacl]].&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125936</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q59ebb7c2731d.php"/>
		<updated>2022-06-16T19:20:35Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
This state is maintained by [[libavmfwacl.so]].&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125935</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q834507ef8c73.php"/>
		<updated>2022-06-16T19:17:32Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
{{json|7520|7.29|12}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:STATE_FWACL_FWACLCFG&amp;diff=125934</id>
		<title>Property:STATE FWACL FWACLCFG</title>
		<link rel="alternate" type="text/html" href="../w/index__q5800b3948af6.php"/>
		<updated>2022-06-16T19:13:57Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''STATE_FWACL_FWACLCFG''' provides the realtime state of the firewall access control list ([[FWACL]]) in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
So far this state always was empty in all probes so the purpose of this state still is an assumption.&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29}}&lt;br /&gt;
STATE_FWACL_FWACLCFG                  : size   19, set by local , local:dsld local:pcpd&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
fwacl {&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:libavmfwacl.so&amp;diff=125933</id>
		<title>Property:libavmfwacl.so</title>
		<link rel="alternate" type="text/html" href="../w/index__qcbbd669092df.php"/>
		<updated>2022-06-16T18:05:51Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{SharedLibrary&lt;br /&gt;
| Goto = {{go|Events}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
todo&lt;br /&gt;
&lt;br /&gt;
{{events}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_FIBER&amp;diff=125932</id>
		<title>Property:BBPD STATE PARAMS FIBER</title>
		<link rel="alternate" type="text/html" href="../w/index__qad01021f5914.php"/>
		<updated>2022-06-16T16:29:57Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_FIBER''' provides the realtime state of the [[Fiber]] frontend in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_FIBER               : size  104, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
gre&lt;br /&gt;
^B^H^N^P\250^A^Z\&amp;quot;Z&lt;br /&gt;
^V&lt;br /&gt;
^T&lt;br /&gt;
&lt;br /&gt;
^@^@^@^@^@^@^@^@^@^@&amp;quot;^D^@^@^@^@H^B^Z@other_fiber^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@^@!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data which may be a dump of some shared memory area. This is from a [[5590]] which was offline.&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_DSL&amp;diff=125931</id>
		<title>Property:BBPD STATE PARAMS DSL</title>
		<link rel="alternate" type="text/html" href="../w/index__qf2329cc42a34.php"/>
		<updated>2022-06-16T16:06:37Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_DSL''' provides the realtime state of the [[DSL]] frontend in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[DSL]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_DSL                 : size   79, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
NrL&lt;br /&gt;
^B^H^N^P\250^A^ZC&lt;br /&gt;
A&lt;br /&gt;
^Xr^F^R^D^@^@^@^@z^N^R^B^@^@^Z^H^@^@^@^@^@^@^@^@^R^D^Z^B^@^@^Z^_^R^C^@^@^@^Z^Xr^F^R^D^@^@^@^@z^N^R^B^@^@^Z^H^@^@^@^@^@^@^@^@!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data which may be a dump of some shared memory area.&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_SFP&amp;diff=125930</id>
		<title>Property:BBPD STATE PARAMS SFP</title>
		<link rel="alternate" type="text/html" href="../w/index__q1df88ffaadae.php"/>
		<updated>2022-06-16T15:41:06Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_SFP''' provides the realtime state of the currently plugged in [[SFP]] module in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_SFP                 : size   54, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
5r3&lt;br /&gt;
^B^H^N^Pd^Z+*)&lt;br /&gt;
^Xacalbfi-absfbl3412-20dac^R^MAB2201212XXXX!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data including the SFP id ({{c|acalbfi-absfbl3412-20dac}}) and serial ({{c|AB2201212XXXX}}).&amp;lt;br&amp;gt;&lt;br /&gt;
This is the id of a [[FRITZ!SFP AON]].&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_SFP&amp;diff=125929</id>
		<title>Property:BBPD STATE PARAMS SFP</title>
		<link rel="alternate" type="text/html" href="../w/index__q3842c16b4871.php"/>
		<updated>2022-06-16T15:40:22Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_SFP''' provides the realtime state of the currently plugged in [[SFP]] module in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_SFP                 : size   54, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
5r3&lt;br /&gt;
^B^H^N^Pd^Z+*)&lt;br /&gt;
^Xacalbfi-absfbl3412-20dac^R^MAB2201212XXXX!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data including the SFP model ({{c|acalbfi-absfbl3412-20dac}}) and serial ({{c|AB2201212XXXX}}).&amp;lt;br&amp;gt;&lt;br /&gt;
This is from a [[FRITZ!SFP AON]].&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_SFP&amp;diff=125928</id>
		<title>Property:BBPD STATE PARAMS SFP</title>
		<link rel="alternate" type="text/html" href="../w/index__q0a9616544ad7.php"/>
		<updated>2022-06-16T15:35:55Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_SFP''' provides the realtime state of the currently plugged in [[SFP]] module in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_SFP                 : size   54, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
5r3&lt;br /&gt;
^B^H^N^Pd^Z+*)&lt;br /&gt;
^Xacalbfi-absfbl3412-20dac^R^MAB2201212XXXX!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data including the SFP model ({{c|acalbfi-absfbl3412-20dac}}) and serial ({{c|AB2201212XXXX}}).&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_SFP&amp;diff=125927</id>
		<title>Property:BBPD STATE PARAMS SFP</title>
		<link rel="alternate" type="text/html" href="../w/index__q1ab6d1192801.php"/>
		<updated>2022-06-16T14:56:44Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_SFP''' provides the realtime state of the currently plugged in [[SFP]] module in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_SFP                 : size   54, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
5r3&lt;br /&gt;
^B^H^N^Pd^Z+*)&lt;br /&gt;
^Xacalbfi-absfbl3412-20dac^R^MAB2201212XXXX!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
The [[JSON]] body contains binary data including the SFP id ({{c|acalbfi-absfbl3412-20dac}}) and serial ({{c|AB2201212XXXX}}).&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_STATE_PARAMS_SFP&amp;diff=125926</id>
		<title>Property:BBPD STATE PARAMS SFP</title>
		<link rel="alternate" type="text/html" href="../w/index__q8061f0761621.php"/>
		<updated>2022-06-16T13:04:03Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcState&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_STATE_PARAMS_SFP''' provides the realtime state of the currently plugged in [[SFP]] module in [[JSON]] format.&lt;br /&gt;
&lt;br /&gt;
This state is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this state sounds [[Fiber]] specific the listeners show it is not. This does not mean that all listeners use this state.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|9}}&lt;br /&gt;
BBPD_STATE_PARAMS_SFP                 : size   54, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
5r3&lt;br /&gt;
^B^H^N^Pd^Z+*)&lt;br /&gt;
^Xacalbfi-absfblxxxx-20dac^R^MAB2201212XXXX!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT&amp;diff=125925</id>
		<title>Property:BBPD EVENT DSL RESET MINMAX SNRBIT</title>
		<link rel="alternate" type="text/html" href="../w/index__qde18cc83de7e.php"/>
		<updated>2022-06-16T11:24:58Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT''' is a trigger event requesting reset of the [[SNR]] min / max recording.&amp;lt;br&amp;gt;&lt;br /&gt;
[[SNR]] (Signal to Noise Ratio) is what is measured during the [[DSL]] modem training. It is the base of how many bits are&amp;lt;br&amp;gt;&lt;br /&gt;
allocated per carrier in the [[DSL]] spectrum. The [[SNR]] is measured constantly, and for diagnosis the minimum and maximum&amp;lt;br&amp;gt;&lt;br /&gt;
per carrier is recorded. This event will reset this recording. A similar mechanism may also be used for the [[DOCSIS]] spectrum.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this event sounds [[DSL]] specific the listeners show it is not. This does not mean that all listeners act on this event.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|7530|7.39|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT   : size    0, set by remote, local:dsl_monitor&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT&amp;diff=125924</id>
		<title>Property:BBPD EVENT DSL RESET MINMAX SNRBIT</title>
		<link rel="alternate" type="text/html" href="../w/index__qc8f025145cb8.php"/>
		<updated>2022-06-16T09:50:10Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT''' is a trigger event requesting reset of the [[SNR]] min / max recording.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this event sounds [[DSL]] specific the listeners show it is not. This does not mean that all listeners act on this event.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|7530|7.39|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RESET_MINMAX_SNRBIT   : size    0, set by remote, local:dsl_monitor&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RETRAIN&amp;diff=125923</id>
		<title>Property:BBPD EVENT DSL RETRAIN</title>
		<link rel="alternate" type="text/html" href="../w/index__qb6bc0a97b584.php"/>
		<updated>2022-06-16T09:36:10Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RETRAIN''' is a trigger event requesting [[Broadband]] modem retraining / resync.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the access technology independent [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this event sounds [[DSL]] specific the listeners show it is not. This does not mean that all listeners act on this event.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RETRAIN               : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RETRAIN&amp;diff=125922</id>
		<title>Property:BBPD EVENT DSL RETRAIN</title>
		<link rel="alternate" type="text/html" href="../w/index__qc436fc3208b7.php"/>
		<updated>2022-06-16T09:30:38Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RETRAIN''' is a trigger event requesting [[Broadband]] modem retraining / resync.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled once [[5530]] probes arrive.&lt;br /&gt;
&lt;br /&gt;
Although this event sounds [[DSL]] specific the listeners show it is not.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RETRAIN               : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RETRAIN&amp;diff=125921</id>
		<title>Property:BBPD EVENT DSL RETRAIN</title>
		<link rel="alternate" type="text/html" href="../w/index__qeef1ba94d063.php"/>
		<updated>2022-06-16T09:23:53Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RETRAIN''' is a trigger event requesting [[Broadband]] modem retraining / resync.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
Listeners are [[dsl_monitor]], [[fiber_monitor]] and likely also [[cable_monitor]].&lt;br /&gt;
&lt;br /&gt;
[[fiber_monitor]] does not appear in the {{r|Dependencies}} below since it is running on the [[Falcon]] CPU of a [[5590]].&amp;lt;br&amp;gt;&lt;br /&gt;
[[Supportdata2]] can not record listeners on this CPU yet. This gap will be filled by [[5530]] probes.&lt;br /&gt;
&lt;br /&gt;
Although this event sounds [[DSL]] specific the listeners show it is not.&amp;lt;br&amp;gt;&lt;br /&gt;
[[AVM]] step by step merges all access technologies to the generic term [[Broadband]].&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RETRAIN               : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RETRAIN&amp;diff=125920</id>
		<title>Property:BBPD EVENT DSL RETRAIN</title>
		<link rel="alternate" type="text/html" href="../w/index__q0dda08e4b62b.php"/>
		<updated>2022-06-16T09:10:25Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RETRAIN''' is a trigger event requesting [[Broadband]] modem retraining / resync.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RETRAIN               : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:BBPD_EVENT_DSL_RETRAIN&amp;diff=125919</id>
		<title>Property:BBPD EVENT DSL RETRAIN</title>
		<link rel="alternate" type="text/html" href="../w/index__qc7aaf1cc8362.php"/>
		<updated>2022-06-16T09:09:27Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''BBPD_EVENT_DSL_RETRAIN''' is the trigger event requesting [[Broadband]] modem retraining &amp;amp; resync.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[bbpd]], the [[Broadband]] frontend state gathering daemon.&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
{{json|5590|7.29|5}}&lt;br /&gt;
@BBPD_EVENT_DSL_RETRAIN               : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=FIT-Image&amp;diff=125918</id>
		<title>FIT-Image</title>
		<link rel="alternate" type="text/html" href="../w/index__qf8d11d430c3d.php"/>
		<updated>2022-06-15T19:19:25Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: /* History */&lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{Navi-Develop-Research&lt;br /&gt;
| Left  = &lt;br /&gt;
| Right = &lt;br /&gt;
| Logo  = &lt;br /&gt;
}}&lt;br /&gt;
&lt;br /&gt;
== FIT-Image ==&lt;br /&gt;
&lt;br /&gt;
=== Introduction ===&lt;br /&gt;
&lt;br /&gt;
Some new models do not contain [[kernel.image]] and [[filesystem.image]] in their firmware image any more but use a new [[fit-image]] instead.&lt;br /&gt;
&lt;br /&gt;
FIT stands for {{c|Flattened Image Tree}} and is a container which can store multiple kernels, filesystems and device trees and metadata about these. FIT is also supported by the {{c|Uboot}} bootloader{{ref|https://gitlab.denx.de/u-boot/u-boot/-/blob/HEAD/include/image.h|Uboot source: image.h include file}}, but AVM uses an own derivative of the format, which so far has been a blackbox.&lt;br /&gt;
&lt;br /&gt;
After analyzing the format I coded {{c|fitimg}} which permits to list, test, extract and recompose [[fit-image]] files.&lt;br /&gt;
&lt;br /&gt;
Initally intended to just extract [[fit-image]]s for the BoxMatrix Firmware-Scanner the [[#Replace|Replace]] command opens the door to modifications of the Fritzbox [[4060]], [[5530]], [[5590]], [[7510]], [[7530ax]] and Repeater [[1200ax]] and [[6000]] models. Latest [[Recovery.exe]] scans showed there *may be* more models to switch over to fit-images. Recoveries for more than 30 models already contain the necessary [[put-fitimage]] code.&lt;br /&gt;
&lt;br /&gt;
=== FIT-Models ===&lt;br /&gt;
&lt;br /&gt;
The FIT format is used for 7 recent WLAN AX capable models.&amp;lt;br&amp;gt;&lt;br /&gt;
The SoCs used {{pl|Hawkeye}}, {{pl|Maple}} and {{pl|BCM63}} are all ARM Cortex based, the {{pl|Falcon}} is MIPS / Interaptiv based.&lt;br /&gt;
&lt;br /&gt;
{{boxtable|FBFW|FRITZ!Box 7510|3=OR [[FRITZ!Box 4060]] OR [[FRITZ!Box 5530 Fiber]] OR [[FRITZ!Box 5590 Fiber]] OR [[FRITZ!Box 7530 AX]] OR [[FRITZ!Repeater 1200 AX]] OR [[FRITZ!Repeater 6000]]}}&lt;br /&gt;
&lt;br /&gt;
=== Freetz-Status ===&lt;br /&gt;
&lt;br /&gt;
{{c|fitimg}} was included in {{c|freetz-ng}}, and so far all 6 {{c|FIT}} models on the market were tested, the [[5590]] is not sold yet.&lt;br /&gt;
&lt;br /&gt;
Daily updated index of all {{c|freetz-ng}} supported FIT models. {{updated|modding}}&amp;lt;br&amp;gt;&lt;br /&gt;
'''The status &amp;quot;untested&amp;quot; shows noone tested the respective model *successfully* so far.'''&amp;lt;br&amp;gt;&lt;br /&gt;
The [[4060]], [[7510]], [[1200ax]] and [[6000]] were tested so far, and work as expected.&amp;lt;br&amp;gt;&lt;br /&gt;
For the  [[7530ax]] and [[5530]] fitimg and [[push_firmware]] are tested to work, but Freetz still needs adaptions to work.&lt;br /&gt;
{{#get_db_data: db=ext&lt;br /&gt;
|from=modding&lt;br /&gt;
|where=model='fritzbox-4060' OR model='fritzbox-5530' OR model='fritzbox-5590' OR model='fritzbox-7510' OR model='fritzbox-7530-ax' OR model='fritzrepeater-1200-ax' OR model='fritzrepeater-6000'&lt;br /&gt;
|order by=sort ASC&lt;br /&gt;
|data=project=project,fws=fws,support=support,home1=home1,home2=home2,git=git,svn=svn,wmodel=wmodel&lt;br /&gt;
}}{{#vardefine:count|0}}&lt;br /&gt;
{| class=&amp;quot;wikitable sortable plainlinks&amp;quot;&lt;br /&gt;
!&lt;br /&gt;
! Model&lt;br /&gt;
! Project&lt;br /&gt;
! Firmwares / Versions (Info)&lt;br /&gt;
! Home1&lt;br /&gt;
! Home2&lt;br /&gt;
! git&lt;br /&gt;
! svn&lt;br /&gt;
{{#display_external_table:template=modding-fit|data=project=project,fws=fws,support=support,home1=home1,home2=home2,git=git,svn=svn,wmodel=wmodel}}&lt;br /&gt;
|-&lt;br /&gt;
! scope=&amp;quot;row&amp;quot; colspan=&amp;quot;8&amp;quot; | {{#var:count}} FIT {{#ifeq:{{#var:count}}|1|model|models}} supported in freetz-ng so far[[FIT-Models::{{#var:count}}| ]]&lt;br /&gt;
|}{{#clear_external_data:}}{{#vardefine:count|0}}&lt;br /&gt;
&lt;br /&gt;
Legend: &amp;amp;nbsp; [[image:support_ok.png|16x16px|ok]] = maintained &amp;amp;nbsp; - &amp;amp;nbsp; [[image:support_eos.png|16x16px|eos]] = unmaintained&lt;br /&gt;
&lt;br /&gt;
=== Download ===&lt;br /&gt;
&lt;br /&gt;
'''The public version of fitimg is discontinued due to permanent man-in-the-middle rape of my work.'''&amp;lt;br&amp;gt;&lt;br /&gt;
Development will continue as a BoxMatrix internal tool for the firmware scanner, what it initially was.&amp;lt;br&amp;gt;&lt;br /&gt;
You will still benefit from the research results here and there are a lot of plans for deeper inspection of FIT.&amp;lt;br&amp;gt;&lt;br /&gt;
After 10 releases which always have been downgraded by patches I give up on trying to contribute clean&amp;lt;br&amp;gt;&lt;br /&gt;
and well tested work to Freetz-ng.None of these patches ever fixed a bug, all bugs always were fixed by me,&amp;lt;br&amp;gt;&lt;br /&gt;
usually at the day of their report. All versions have been tested to work with latest freetz before release.&amp;lt;br&amp;gt;&lt;br /&gt;
All patches so far were chicane, and always broke the manual and the planned functionality, or even features.&amp;lt;br&amp;gt;&lt;br /&gt;
There's no point in feeding this dirty game further. This project got censored to death.&lt;br /&gt;
&lt;br /&gt;
The last and final '''PUBLIC''' version of {{c|fitimg}} could be found here: See the {{r|Known bugs}} for workarounds!&lt;br /&gt;
&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.8.tar.gz fitimg-0.8.tar.gz]'''&amp;lt;/span&amp;gt; - 2022-05-22 - 16 kB - md5: 8625e1aaa230e69a9ec1512b531d352e&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.7.2.tar.gz fitimg-0.7.2.tar.gz]'''&amp;lt;/span&amp;gt; - 2022-03-11 - 15 kB - md5: 7f744dc18c5d7afd451eaeba351877f5&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.7.1.tar.gz fitimg-0.7.1.tar.gz]'''&amp;lt;/span&amp;gt; - 2022-02-26 - 14 kB - md5: bb88d6cd164d01149f549e7122d504c9&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.7.tar.gz fitimg-0.7.tar.gz]'''&amp;lt;/span&amp;gt; - 2022-02-19 - 14 kB - md5: 446ac12ae6e6c57538172fd6aba1744a&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.6.tar.gz fitimg-0.6.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-07-16 - 13 kB - md5: 402a2550acfa7b2f0208cf916bb4c43c&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.5.tar.gz fitimg-0.5.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-02-10 - 13 kB - md5: 4634b04b30544bf0add5026b86cd4604&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.4.tar.gz fitimg-0.4.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-02-08 - 13 kB - md5: f60a5967af01df6065f6006589a2cbc5&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.3.tar.gz fitimg-0.3.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-02-05 - 13 kB - md5: c4964bbddafc8e6547ce56f9249d1ed4&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.2.tar.gz fitimg-0.2.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-01-13 - 12 kB - md5: 00ea7049939935f0e9514c211110e53d&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-0.1.tar.gz fitimg-0.1.tar.gz]'''&amp;lt;/span&amp;gt; - 2021-01-02 - 10 kB - md5: f2974653121a1f1a2cf2db4130a6e306&lt;br /&gt;
* &amp;lt;span class=&amp;quot;plainlinks&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/fitimg-latest.tar.gz fitimg-latest.tar.gz]'''&amp;lt;/span&amp;gt; &amp;lt;- always points to latest version&lt;br /&gt;
&lt;br /&gt;
=== Sabotage ===&lt;br /&gt;
&lt;br /&gt;
'''Attention:''' If you plan to use fitimg in projects install the unaltered original yourself. &amp;lt;br&amp;gt;&lt;br /&gt;
Freetz-ng messes the logic, behaviour and return code system with a complete nonsense patch:&amp;lt;br&amp;gt;&lt;br /&gt;
https://github.com/Freetz-NG/freetz-ng/tree/master/tools/make/fitimg-host/patches - a patch for the sake of patching.&amp;lt;br&amp;gt;&lt;br /&gt;
I wonder why [[grep]] code is not raped to this quick and dirty personal preference hack without thinking of consequences.&amp;lt;br&amp;gt;&lt;br /&gt;
It would be the same stupid stuff and it would render numerous scripts broken. [[FRITZ!OS]] would surely fail to boot.&amp;lt;br&amp;gt;&lt;br /&gt;
1.5 years of fitimg code evolution, messed up in seconds. This is ok since this is free software, just remember this note,&amp;lt;br&amp;gt;&lt;br /&gt;
before you blame my code. I can not care of such a code breaking patch in future development.&amp;lt;br&amp;gt;&lt;br /&gt;
It already breaks logic and well thought intention and it will surely fsck up planned future features.&amp;lt;br&amp;gt;&lt;br /&gt;
Use the original if you want to benefit from my unmessed code intention and quality.&amp;lt;br&amp;gt;&lt;br /&gt;
Thankfully at least [[grep]] has a chance to survive with its intended functionality.&amp;lt;br&amp;gt;&lt;br /&gt;
fitimg has no chance to ever get a mature project with such an intentional sabotage.&amp;lt;br&amp;gt;&lt;br /&gt;
'''This is a perfect approval of a sickness to spit at other people's work!'''&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Here is how you can test for the damaged version. The original released by me responds this with no arguments:&lt;br /&gt;
&lt;br /&gt;
 me@boxmatrix:~$ fitimg&lt;br /&gt;
 &lt;br /&gt;
 ### fitimg ### - nothing to do - you need to pass one of -l -t -x -r -s or -h&lt;br /&gt;
 See 'fitimg --help'&lt;br /&gt;
&lt;br /&gt;
For comparison [[grep]] - same functionality but survives the Freetz-ng software quality degrading thurst.&lt;br /&gt;
&lt;br /&gt;
 me@boxmatrix:~$ grep&lt;br /&gt;
 &lt;br /&gt;
 Usage: grep [OPTION]... PATTERN [FILE]...&lt;br /&gt;
 Try 'grep --help' for more information.&lt;br /&gt;
&lt;br /&gt;
The damaged version of fitimg prints the help function and defeats an error message, with many side effects.&amp;lt;br&amp;gt;&lt;br /&gt;
Now I have to waste time coding a sanity check against such stupid code messups in future versions.&amp;lt;br&amp;gt;&lt;br /&gt;
Time which should better be used for improving the project, instead of defending it against arrogance and / or stupidity.&lt;br /&gt;
&lt;br /&gt;
To everyone: fitimg is free software, reuse it by the terms of the GPLv2+. But if you intentionally modify it to incompatiblity&amp;lt;br&amp;gt;&lt;br /&gt;
to the intended and documented original then: &amp;lt;br&amp;gt;&lt;br /&gt;
&amp;lt;big&amp;gt;&amp;lt;b&amp;gt;Please at least be so fair to rename my long lasting work and add some change info and add&amp;lt;br&amp;gt;your copyright to it instead of redistributing an intentionally broken version under my name!&amp;lt;/b&amp;gt;&amp;lt;/big&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Requirements ===&lt;br /&gt;
&lt;br /&gt;
* {{c|Perl 5.6}} or newer and the modules {{c|Getopt::Std}} (comes with Perl{{ref|https://perldoc.perl.org/modules|Perl core modules}}) and {{c|String::CRC32}}&lt;br /&gt;
&lt;br /&gt;
* If you get an error {{c|Can't locate String/CRC32.pm ...}} install this module from {{c|CPAN}} (no need to be root, works for all systems):&lt;br /&gt;
&lt;br /&gt;
 cpan install String::CRC32&lt;br /&gt;
&lt;br /&gt;
* Depending on your system you can also install as root by one of these methods:&lt;br /&gt;
&lt;br /&gt;
 apt-get install libstring-crc32-perl&lt;br /&gt;
 yum install perl-String-CRC32&lt;br /&gt;
&lt;br /&gt;
'''Optional but highly recommended:''' (fitimg 0.8+)&lt;br /&gt;
&lt;br /&gt;
To get correct results from the list command's -m option fitimg needs to decrompress lzma kernels on the fly.&amp;lt;br&amp;gt;&lt;br /&gt;
A compressed lzma stream does not contain any information about its original size, it must be decompressed.&amp;lt;br&amp;gt;&lt;br /&gt;
If not present yet the required module needs to be compiled and installed as root.&lt;br /&gt;
&lt;br /&gt;
 apt-get install liblzma-dev        # likely already installed for freetz&lt;br /&gt;
 cpan install Compress::Raw::Lzma   # does a lot of compilations and sanity checks but ends in OK&lt;br /&gt;
&lt;br /&gt;
* Depending on your system you can also install as root by one of these methods:&lt;br /&gt;
&lt;br /&gt;
 apt-get install libcompress-raw-lzma-perl&lt;br /&gt;
 yum install perl-Compress-Raw-Lzma&lt;br /&gt;
&lt;br /&gt;
== Usage ==&lt;br /&gt;
&lt;br /&gt;
Here a list of {{c|fitimg}} commands and options, including some usage examples:&lt;br /&gt;
&lt;br /&gt;
=== List ===&lt;br /&gt;
&lt;br /&gt;
The list command {{c|-l}} shows the memory region, size and name of each file in the [[fit-image]].&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -l &amp;lt;infile&amp;gt; [-i] [-f] [-e] [-k] [-m] [-q]&lt;br /&gt;
&lt;br /&gt;
    List all binaries contained in fit-image &amp;lt;infile&amp;gt;, including their load addresses.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -f (freetz names) uses filesystem/kernel.image etc instead of the stored names.&lt;br /&gt;
    Option -e (extension) lists a .fit file extension for inner fit images.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -k (kernel args) also lists memory regions specified in kernel args.  (fitimg 0.8+)&lt;br /&gt;
    Option -m (maximum) also list the max. size of regions where limits apply.  (fitimg 0.8+)&lt;br /&gt;
    Option -q (quiet) could be used to silently test the image structure.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
List using stored names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -l 6000.fit&lt;br /&gt;
41208000-41527046  3272774 qcaarmv8_HW253_kernel&lt;br /&gt;
41c30000-41c33cdd    15581 qcaarmv8_HW253_flat_dt_0&lt;br /&gt;
41c30000-41c33d0e    15630 qcaarmv8_HW253_flat_dt_2&lt;br /&gt;
43000000-44000000 16777216 qcaarmv8_HW253_squashFS_filesystem&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
List using freetz names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -l 6000.fit -f&lt;br /&gt;
41208000-41527046  3272774 kernel.image&lt;br /&gt;
41c30000-41c33cdd    15581 flatdt_0.image&lt;br /&gt;
41c30000-41c33d0e    15630 flatdt_2.image&lt;br /&gt;
43000000-44000000 16777216 filesystem.image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''Listings of all models can be found in the [[#Research|Research]] section below.'''&lt;br /&gt;
&lt;br /&gt;
=== Test ===&lt;br /&gt;
&lt;br /&gt;
The test command {{c|-t}} lists and validates the stored and computed CRC32 checksums of each file in the [[fit-image]].&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -t &amp;lt;infile&amp;gt; [-i] [-f] [-e] [-q]&lt;br /&gt;
&lt;br /&gt;
    Test the integrity of all binaries in fit-image &amp;lt;infile&amp;gt;. Performs CRC32 validation.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -f (freetz names) uses filesystem/kernel.image etc instead of the stored names.&lt;br /&gt;
    Option -e (extension) lists a .fit file extension for inner fit images.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -q (quiet) could be used to silently test the image structure and checksum integrity.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Test using stored names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -t 5530.fit&lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 prxB_HW0257_kernel&lt;br /&gt;
OK: 3c53ca34 3c53ca34     1092 prxB_HW0257_flat_dt_0&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 prxB_HW0257_ramdisk&lt;br /&gt;
OK: aa110233 aa110233  3282652 prxI_HW257_kernel&lt;br /&gt;
OK: cf9e37b4 cf9e37b4     7917 prxI_HW257_flat_dt_0_aon&lt;br /&gt;
OK: b9298e1b b9298e1b     7884 prxI_HW257_flat_dt_0_pon&lt;br /&gt;
OK: 9b59e2d4 9b59e2d4 35458093 prxI_HW257_ramdisk&lt;br /&gt;
no errors in 7 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Test using freetz names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -t 5530.fit -f&lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 kernel2.image&lt;br /&gt;
OK: 3c53ca34 3c53ca34     1092 flatdt2_0.image&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 filesystem2.image&lt;br /&gt;
OK: aa110233 aa110233  3282652 kernel.image&lt;br /&gt;
OK: cf9e37b4 cf9e37b4     7917 flatdt_0_aon.image&lt;br /&gt;
OK: b9298e1b b9298e1b     7884 flatdt_0_pon.image&lt;br /&gt;
OK: 9b59e2d4 9b59e2d4 35458093 filesystem.image&lt;br /&gt;
no errors in 7 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Extract ===&lt;br /&gt;
&lt;br /&gt;
The extract command {{c|-x}} extracts files from the [[fit-image]].&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -x &amp;lt;infile&amp;gt; [-d &amp;lt;dir&amp;gt;] [-i] [-n] [-f] [-e] [-u] [-q]&lt;br /&gt;
 &lt;br /&gt;
    Extract all contents of fit-image &amp;lt;infile&amp;gt; to current directory or &amp;lt;dir&amp;gt;.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -n (no flatdt/tz) suppresses extracting device tree and TrustZone files.&lt;br /&gt;
    Option -f (freetz names) uses filesystem/kernel.image etc instead of the stored names.&lt;br /&gt;
    Option -e (extension) adds a .fit file extension for inner fit images.  (fitimg 0.7.2+)&lt;br /&gt;
    Ootion -u (utime) uses the datestamp of &amp;lt;infile&amp;gt; for extracted files  (fitimg 0.8+)&lt;br /&gt;
    Option -q (quiet) suppresses listing which files were extracted.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Extract using stored names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -x 5530.fit -d temp &lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 prxB_HW0257_kernel&lt;br /&gt;
OK: 3c53ca34 3c53ca34     1092 prxB_HW0257_flat_dt_0&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 prxB_HW0257_ramdisk&lt;br /&gt;
OK: aa110233 aa110233  3282652 prxI_HW257_kernel&lt;br /&gt;
OK: cf9e37b4 cf9e37b4     7917 prxI_HW257_flat_dt_0_aon&lt;br /&gt;
OK: b9298e1b b9298e1b     7884 prxI_HW257_flat_dt_0_pon&lt;br /&gt;
OK: 9b59e2d4 9b59e2d4 35458093 prxI_HW257_ramdisk&lt;br /&gt;
extracted 7 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Extract using freetz names:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -x 5530.fit -d temp -f&lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 kernel2.image&lt;br /&gt;
OK: 3c53ca34 3c53ca34     1092 flatdt2_0.image&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 filesystem2.image&lt;br /&gt;
OK: aa110233 aa110233  3282652 kernel.image&lt;br /&gt;
OK: cf9e37b4 cf9e37b4     7917 flatdt_0_aon.image&lt;br /&gt;
OK: b9298e1b b9298e1b     7884 flatdt_0_pon.image&lt;br /&gt;
OK: 9b59e2d4 9b59e2d4 35458093 filesystem.image&lt;br /&gt;
extracted 7 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Extract using freetz names, no device tree files:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -x 5530.fit -d temp -n -f&lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 kernel2.image&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 filesystem2.image&lt;br /&gt;
OK: aa110233 aa110233  3282652 kernel.image&lt;br /&gt;
OK: 9b59e2d4 9b59e2d4 35458093 filesystem.image&lt;br /&gt;
extracted 4 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Replace ===&lt;br /&gt;
&lt;br /&gt;
The replace command {{c|-r}} creates a new image from the [[fit-image]], replacing files in it.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -r &amp;lt;infile&amp;gt; -o &amp;lt;outfile&amp;gt; [-d &amp;lt;dir&amp;gt;] [-i] [-f] [-e] [-p &amp;lt;num&amp;gt;] [-q]&lt;br /&gt;
&lt;br /&gt;
    Replace all contents of fit-image &amp;lt;infile&amp;gt; which exist in current dir or &amp;lt;dir&amp;gt; and write&lt;br /&gt;
    it to &amp;lt;outfile&amp;gt;, which may be &amp;quot;-&amp;quot; (stdout) in which case -q mode is forced. (fitimg 0.8+)&lt;br /&gt;
    Files which do not exist in current directory or &amp;lt;dir&amp;gt; will not be replaced.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -f (freetz names) uses filesystem/kernel.image etc instead of the stored names.&lt;br /&gt;
    Option -e (extension) prefers a .fit file over one without extension.  (fitimg 0.7.2+)&lt;br /&gt;
    Options -f and -e are just an abstraction, the fit-image always stores the original names.&lt;br /&gt;
    Option -p (padding) ovverrides the default padding size of 64 (0 - 1024) in kB  (fitimg 0.5+)&lt;br /&gt;
    Option -q (quiet) suppresses listing which files were replaced.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Replacing with the original files extracted above:&amp;lt;br&amp;gt;&lt;br /&gt;
Note that starting with fitimg 0.5 you need to pass {{c|-p 0}} for the md5 test. &lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -r 5530.fit -o temp/5530.fit -d temp -f&lt;br /&gt;
Replacing:  1191017-&amp;gt; 1191017 kernel2.image&lt;br /&gt;
Replacing:     1092-&amp;gt;    1092 flatdt2_0.image&lt;br /&gt;
Replacing:  1700705-&amp;gt; 1700705 filesystem2.image&lt;br /&gt;
Replacing:  3282652-&amp;gt; 3282652 kernel.image&lt;br /&gt;
Replacing:     7917-&amp;gt;    7917 flatdt_0_aon.image&lt;br /&gt;
Replacing:     7884-&amp;gt;    7884 flatdt_0_pon.image&lt;br /&gt;
Replacing: 35458093-&amp;gt;35458093 filesystem.image&lt;br /&gt;
replaced 7 files&lt;br /&gt;
&lt;br /&gt;
$ md5sum 5530.fit temp/5530.fit&lt;br /&gt;
91952d629306e88791399a868c4491d9  5530.fit&lt;br /&gt;
91952d629306e88791399a868c4491d9  temp/5530.fit&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Replacing with a modified filesystem.image:&amp;lt;br&amp;gt;&lt;br /&gt;
Note that starting with fitimg 0.5 you need to pass {{c|-p 0}} for the md5 test. &lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ dd if=/dev/zero of=temp/filesystem.image bs=1024 count=16&lt;br /&gt;
16+0 records in&lt;br /&gt;
16+0 records out&lt;br /&gt;
16384 bytes (16 kB) copied, 0.0249391 s, 657 kB/s&lt;br /&gt;
&lt;br /&gt;
$ fitimg -r 5530.fit -o temp/5530.fit -d temp -f&lt;br /&gt;
Replacing:  1191017-&amp;gt; 1191017 kernel2.image&lt;br /&gt;
Replacing:     1092-&amp;gt;    1092 flatdt2_0.image&lt;br /&gt;
Replacing:  1700705-&amp;gt; 1700705 filesystem2.image&lt;br /&gt;
Replacing:  3282652-&amp;gt; 3282652 kernel.image&lt;br /&gt;
Replacing:     7917-&amp;gt;    7917 flatdt_0_aon.image&lt;br /&gt;
Replacing:     7884-&amp;gt;    7884 flatdt_0_pon.image&lt;br /&gt;
Replacing: 35458093-&amp;gt;   16384 filesystem.image&lt;br /&gt;
replaced 7 files&lt;br /&gt;
&lt;br /&gt;
$ md5sum 5530.fit temp/5530.fit&lt;br /&gt;
91952d629306e88791399a868c4491d9  5530.fit&lt;br /&gt;
4dfbe2a3f91037e7fed4832a93ef814c  temp/5530.fit&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l temp/5530.fit -f&lt;br /&gt;
88000000-88122c69  1191017 kernel2.image&lt;br /&gt;
884e2000-884e2444     1092 flatdt2_0.image&lt;br /&gt;
8b000000-8b19f361  1700705 filesystem2.image&lt;br /&gt;
70000000-703216dc  3282652 kernel.image&lt;br /&gt;
70fe4000-70fe5eed     7917 flatdt_0_aon.image&lt;br /&gt;
70fe4000-70fe5ecc     7884 flatdt_0_pon.image&lt;br /&gt;
90000000-90004000    16384 filesystem.image&lt;br /&gt;
&lt;br /&gt;
$ fitimg -t temp/5530.fit -f&lt;br /&gt;
OK: b4761fdd b4761fdd  1191017 kernel2.image&lt;br /&gt;
OK: 3c53ca34 3c53ca34     1092 flatdt2_0.image&lt;br /&gt;
OK: 0ef19ad8 0ef19ad8  1700705 filesystem2.image&lt;br /&gt;
OK: aa110233 aa110233  3282652 kernel.image&lt;br /&gt;
OK: cf9e37b4 cf9e37b4     7917 flatdt_0_aon.image&lt;br /&gt;
OK: b9298e1b b9298e1b     7884 flatdt_0_pon.image&lt;br /&gt;
OK: ab54d286 ab54d286    16384 filesystem.image&lt;br /&gt;
no errors in 7 files&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Copy ===&lt;br /&gt;
&lt;br /&gt;
The copy command {{c|-c}} creates a new unaltered image from the [[fit-image]] and tests it. ('''fitimg 0.2+''')&amp;lt;br&amp;gt;&lt;br /&gt;
This is mainly useful to extract and validate a fit-image from a [[Recovery.exe]] or firmware.image,,&amp;lt;br&amp;gt;&lt;br /&gt;
to add padding to an image, or to extract an inner fit-image from a nested FIT using the -i option.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -c &amp;lt;infile&amp;gt; -o &amp;lt;outfile&amp;gt; [-i] [-f] [-e] [-p &amp;lt;num&amp;gt;] [-u] [-q]&lt;br /&gt;
&lt;br /&gt;
    Copy an unaltered fit-image from &amp;lt;infile&amp;gt; to &amp;lt;outfile&amp;gt; while testing its integrity.&lt;br /&gt;
    &amp;lt;outfile&amp;gt; may be &amp;quot;-&amp;quot; (stdout) in which case quiet mode is forced. (fitimg 0.8+)&lt;br /&gt;
    This is mainly useful to extract and validate a fit-image from a recovery.exe or&lt;br /&gt;
    firmware.image, or to copy the inner image for nested fit-image files.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -f (freetz names) lists filesystem/kernel.image etc instead of the stored names.&lt;br /&gt;
    Option -e (extension) lists a .fit file extension for inner fit images.  (fitimg 0.7.2+)&lt;br /&gt;
    Options -f and -e are just an abstraction, the fit-image always stores the original names.&lt;br /&gt;
    Option -p (padding) ovverrides the default padding size of 64 (0 - 1024) in kB  (fitimg 0.5+)&lt;br /&gt;
    Ootion -u (utime) uses the datestamp of &amp;lt;infile&amp;gt; for the copied file.  (fitimg 0.8+)&lt;br /&gt;
    Option -q (quiet) suppresses listing which files were copied and tested.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Copy and test a [[fit-image]] file:&amp;lt;br&amp;gt;&lt;br /&gt;
Note that starting with fitimg 0.5 you need to pass {{c|-p 0}} for the md5 test. &lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -c 7530ax.fit -o temp/7530ax.fit -f&lt;br /&gt;
OK: f653ffe8 f653ffe8   192275 kernel2.image&lt;br /&gt;
OK: 2040d9dd 2040d9dd      599 flatdt2_0.image&lt;br /&gt;
OK: 34ac9b5e 34ac9b5e  2671938 kernel.image&lt;br /&gt;
OK: 5edb6c64 5edb6c64     3815 flatdt_1.image&lt;br /&gt;
OK: a7ded150 a7ded150     3817 flatdt_0.image&lt;br /&gt;
OK: 29c318fc 29c318fc 31858688 filesystem.image&lt;br /&gt;
no errors copying fit image containing 6 files&lt;br /&gt;
&lt;br /&gt;
$ md5sum 7530ax.fit temp/7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  temp/7530ax.fit&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Copy and test a [[fit-image]] from a firmware.image file:&amp;lt;br&amp;gt;&lt;br /&gt;
Note that starting with fitimg 0.5 you need to pass {{c|-p 0}} for the md5 test. &lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -c 7530ax.image -o temp/7530ax.fit -f&lt;br /&gt;
OK: f653ffe8 f653ffe8   192275 kernel2.image&lt;br /&gt;
OK: 2040d9dd 2040d9dd      599 flatdt2_0.image&lt;br /&gt;
OK: 34ac9b5e 34ac9b5e  2671938 kernel.image&lt;br /&gt;
OK: 5edb6c64 5edb6c64     3815 flatdt_1.image&lt;br /&gt;
OK: a7ded150 a7ded150     3817 flatdt_0.image&lt;br /&gt;
OK: 29c318fc 29c318fc 31858688 filesystem.image&lt;br /&gt;
no errors copying fit image containing 6 files&lt;br /&gt;
&lt;br /&gt;
$ md5sum 7530ax.fit temp/7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  temp/7530ax.fit&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Copy and test a [[fit-image]] from a recovery.exe file:&amp;lt;br&amp;gt;&lt;br /&gt;
Note that starting with fitimg 0.5 you need to pass {{c|-p 0}} for the md5 test. &lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -c 7530ax.exe -o temp/7530ax.fit -f&lt;br /&gt;
OK: f653ffe8 f653ffe8   192275 kernel2.image&lt;br /&gt;
OK: 2040d9dd 2040d9dd      599 flatdt2_0.image&lt;br /&gt;
OK: 34ac9b5e 34ac9b5e  2671938 kernel.image&lt;br /&gt;
OK: 5edb6c64 5edb6c64     3815 flatdt_1.image&lt;br /&gt;
OK: a7ded150 a7ded150     3817 flatdt_0.image&lt;br /&gt;
OK: 29c318fc 29c318fc 31858688 filesystem.image&lt;br /&gt;
no errors copying fit image containing 6 files&lt;br /&gt;
&lt;br /&gt;
$ md5sum 7530ax.fit temp/7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  7530ax.fit&lt;br /&gt;
e41eafa4dc0c4ee6e46f5313dfce737f  temp/7530ax.fit&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Show ===&lt;br /&gt;
&lt;br /&gt;
The show command {{c|-s}} shows the hunk structure of a [[fit-image]], including hex offsets in the file. ('''fitimg 0.2+''')&amp;lt;br&amp;gt;&lt;br /&gt;
Hunks are given names from the descriptions array in the fit-image.&amp;lt;br&amp;gt;&lt;br /&gt;
This command is useful to read metatada of all stored files and to understand the fit-format to improve this program.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -s &amp;lt;infile&amp;gt; [-i] [-q] (fitimg 0.2+)&lt;br /&gt;
&lt;br /&gt;
    Show the complete hunk structure of the fit-image &amp;lt;infile&amp;gt;.&lt;br /&gt;
&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -q (quiet) could be used to silently test the image structure&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Hunk structure listings are pretty long, that's why they are separate listings of all FIT models:&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7530ax_structure.txt 7530ax_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5530_structure.txt 5530_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/6000_structure.txt 6000_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/4060_structure.txt 4060_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_outer_structure.txt 1200ax_outer_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_inner_structure.txt 1200ax_inner_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_outer_structure.txt 7510_outer_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_inner_structure.txt 7510_inner_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5590_structure.txt 5590_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Hexdump ===&lt;br /&gt;
&lt;br /&gt;
The hexdump command {{c|-h}} is a variant of the show command with an extra column listing every single byte&amp;lt;br&amp;gt;&lt;br /&gt;
in hex ('''fitimg 0.5+''') and an extra column showing every printable ASCII character ('''fitimg 0.8+''')&amp;lt;br&amp;gt;&lt;br /&gt;
Binary blobs are clipped to show 128 bytes of their head ('''fitimg 0.5+''') and their tail ('''fitimg 0.8+''').&amp;lt;br&amp;gt;&lt;br /&gt;
This command is useful for deeper inspection of the fit-format, and to add support for new hunk types in future.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
Usage:&lt;br /&gt;
&lt;br /&gt;
  fitimg -h &amp;lt;infile&amp;gt; [-i] [-b &amp;lt;num&amp;gt;] [-q]  (fitimg 0.5+)&lt;br /&gt;
&lt;br /&gt;
    Hexdump and show the complete structure of the fit-image &amp;lt;infile&amp;gt;.&lt;br /&gt;
&lt;br /&gt;
    Hunk payload like binary blobs are clipped to show 128 bytes of their head and their tail.&lt;br /&gt;
    Option -i (inner) processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
    Option -b (bytes) ovverrides the default of 128 bytes clipping of blobs.  (fitimg 0.8+)&lt;br /&gt;
    Option -q (quiet) could be used to silently test the image structure&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Hexdumps are long, that's why these are separate listings of all FIT models:&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7530ax_hexdump.txt 7530ax_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5530_hexdump.txt 5530_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/6000_hexdump.txt 6000_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/4060_hexdump.txt 4060_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_outer_hexdump.txt 1200ax_outer_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_inner_hexdump.txt 1200ax_inner_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_outer_hexdump.txt 7510_outer_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_inner_hexdump.txt 7510_inner_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5590_hexdump.txt 5590_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Help ===&lt;br /&gt;
&lt;br /&gt;
The help command {{c|--help}} prints a short help text and terminates.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg --help&lt;br /&gt;
fitimg version 0.7.2 - (C)  2021-2022 Ralf Steines aka Hippie2000 - &amp;lt;hippie2000@webnmail.de&amp;gt;&lt;br /&gt;
Handle and manipulate firmware images in AVM /var/tmp/fit-image format. GPLv2+.&lt;br /&gt;
Docs and latest version can be found at https://boxmatrix.info/wiki/FIT-Image&lt;br /&gt;
&lt;br /&gt;
Usage:&lt;br /&gt;
  fitimg -l &amp;lt;infile&amp;gt; [-i] [-f] [-e] [-q]&lt;br /&gt;
    List all binaries contained in fit-image &amp;lt;infile&amp;gt;, including their load addresses.&lt;br /&gt;
    Option -q could be used to silently test the image structure.&lt;br /&gt;
&lt;br /&gt;
  fitimg -t &amp;lt;infile&amp;gt; [-i] [-f] [-e] [-q]&lt;br /&gt;
    Test the integrity of all binaries contained in fit-image &amp;lt;infile&amp;gt;. Performs CRC32 validation.&lt;br /&gt;
    Option -q could be used to silently test the image structure and checksum integrity.&lt;br /&gt;
&lt;br /&gt;
  fitimg -x &amp;lt;infile&amp;gt; [-d &amp;lt;dir&amp;gt;] [-i] [-n] [-f] [-e] [-q]&lt;br /&gt;
    Extract all contents of fit-image &amp;lt;infile&amp;gt; or just &amp;lt;file&amp;gt; to current directory or &amp;lt;dir&amp;gt;.&lt;br /&gt;
    Option -n suppresses extracting device tree files.&lt;br /&gt;
    Option -q suppresses listing which files were extracted.&lt;br /&gt;
&lt;br /&gt;
  fitimg -r &amp;lt;infile&amp;gt; -o &amp;lt;outfile&amp;gt; [-d &amp;lt;dir&amp;gt;] [-i] [-f] [-e] [-p &amp;lt;num&amp;gt;] [-q]&lt;br /&gt;
    Replace all contens of fit-image &amp;lt;infile&amp;gt; which exist in current directory or &amp;lt;dir&amp;gt; and write it to &amp;lt;outfile&amp;gt;.&lt;br /&gt;
    Files which do not exist in current directory or &amp;lt;dir&amp;gt; will not be replaced.&lt;br /&gt;
    Option -p ovverrides the default padding size of 64 (0 - 1024) in kB  (fitimg 0.5+)&lt;br /&gt;
    Option -q suppresses listing which files were replaced.&lt;br /&gt;
&lt;br /&gt;
  fitimg -c &amp;lt;infile&amp;gt; -o &amp;lt;outfile&amp;gt; [-i] [-f] [-e] [-p &amp;lt;num&amp;gt;] [-q]  (fitimg 0.2+)&lt;br /&gt;
    Copy an unaltered fit-image from &amp;lt;infile&amp;gt; to &amp;lt;outfile&amp;gt; while testing its integrity.&lt;br /&gt;
    This is mainly useful to extract and validate a fit-image from a recovery.exe or firmware.image.&lt;br /&gt;
    Option -p ovverrides the default padding size of 64 (0 - 1024) in kB  (fitimg 0.5+)&lt;br /&gt;
    Option -q could be used to silently copy and test the image structure and checksum integrity.&lt;br /&gt;
&lt;br /&gt;
  fitimg -s &amp;lt;infile&amp;gt; [-i] [-q]  (fitimg 0.2+)&lt;br /&gt;
    Show the complete hunk structure of the fit-image &amp;lt;infile&amp;gt;.&lt;br /&gt;
    Option -q could be used to silently test the image structure&lt;br /&gt;
&lt;br /&gt;
  fitimg -h &amp;lt;infile&amp;gt; [-i] [-q]  (fitimg 0.5+)&lt;br /&gt;
    Hexdump and show the complete structure of the fit-image &amp;lt;infile&amp;gt;.&lt;br /&gt;
    Hunk payload like binaries are clipped to 128 bytes, enough bytes to not clip kernel-args.&lt;br /&gt;
    Option -q could be used to silently test the image structure&lt;br /&gt;
&lt;br /&gt;
Options:&lt;br /&gt;
  &amp;lt;infile&amp;gt; can be a fit-image, a firmware.image or a recovery.exe.  (fitimg 0.2+)&lt;br /&gt;
  -i processes the inner image for nested fit-image files.  (fitimg 0.7.2+)&lt;br /&gt;
  -f activates Freetz names using filesystem[2].image and kernel[2].image etc instead of the stored names.&lt;br /&gt;
  -e activates a .fit file extension for inner fit images  (fitimg 0.7.2+)&lt;br /&gt;
&lt;br /&gt;
  -? (fitimg 0.2+) or --help print this help text and terminates.&lt;br /&gt;
  -v (fitimg 0.2+) or --version print this program's version and terminates.&lt;br /&gt;
&lt;br /&gt;
Result:&lt;br /&gt;
	Returns 1 on error, otherwise 0.&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Version ===&lt;br /&gt;
&lt;br /&gt;
The version command {{c|--version}} prints the program version and terminates.&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg --version&lt;br /&gt;
fitimg version 0.7.2 - (C)  2021-2022 Ralf Steines aka Hippie2000 - &amp;lt;hippie2000@webnmail.de&amp;gt;&lt;br /&gt;
Handle and manipulate firmware images in AVM /var/tmp/fit-image format. GPLv2+.&lt;br /&gt;
Docs and latest version can be found at https://boxmatrix.info/wiki/FIT-Image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
== Background ==&lt;br /&gt;
&lt;br /&gt;
=== Datestamps ===&lt;br /&gt;
&lt;br /&gt;
'''This info requires fitimg 0.8+ to be true.'''&lt;br /&gt;
&lt;br /&gt;
By default the extract and copy commands use the date stored in the {{c|timestamp}} hunk within the fit-image&amp;lt;br&amp;gt;&lt;br /&gt;
for created files. If the inner fit is chosen by -i for nested fit images the {{c|timestamp}} from there is used.&lt;br /&gt;
&lt;br /&gt;
If the -u (utime) option is passed to both commands the target files will inherit the datestamp of the  &amp;lt;infile&amp;gt;.&amp;lt;br&amp;gt;&lt;br /&gt;
I use this in my firmware scanner to see if an extracted file matches its parent, which may have been updated.&amp;lt;br&amp;gt;&lt;br /&gt;
Besides this I do backup by rsync and reextracted files don't need to be retransfered using this datestamping.&lt;br /&gt;
&lt;br /&gt;
The replace command always uses normal file creation datestamps, since it's intended to create modified files.&lt;br /&gt;
&lt;br /&gt;
=== Nested FIT ===&lt;br /&gt;
&lt;br /&gt;
'''This howto requires fitimg 0.7.2+ to work.'''&lt;br /&gt;
&lt;br /&gt;
The [[7510]] and the [[1200ax]] use nested FIT images. fitimg can not handle these in one pass.&amp;lt;br&amp;gt;&lt;br /&gt;
This will explain how to treat them running fitimg twice for extract and replace each.&amp;lt;br&amp;gt;&lt;br /&gt;
The second invocation is only required if Freetz uses replace kernel,&amp;lt;br&amp;gt;&lt;br /&gt;
otherwise the nested FIT could be treated like a normal FIT, just replacing the filesystem.&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Extracting the outer image:&amp;lt;br&amp;gt;&lt;br /&gt;
Option -f enables freetz names, option '''-e''' appends .fit extension to inner image name to avoid name collisions&lt;br /&gt;
 $ fitimg -x 7510.fit -d temp '''-e''' -f&lt;br /&gt;
 XX: XXXXXXXX 5b555ba9  3580407 kernel.image.fit ### inner fit-image without crc ###&lt;br /&gt;
 OK: 1cfda47b 1cfda47b 28626944 filesystem.image&lt;br /&gt;
 extracted 2 files&lt;br /&gt;
The XXX is normal since the inner FIT image is not checksummed within the outer image.&amp;lt;br&amp;gt;&lt;br /&gt;
Extracting the inner image (option '''-i''' = inner image):&lt;br /&gt;
 $ fitimg -x 7510.fit -d temp '''-i''' -f&lt;br /&gt;
 found 3580407 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
 OK: c8b0bf2d c8b0bf2d  3553495 kernel.image&lt;br /&gt;
 OK: bfc0c3ab bfc0c3ab    12646 flatdt_2.image&lt;br /&gt;
 OK: 696ac3ea 696ac3ea    12661 flatdt_0.image&lt;br /&gt;
 extracted 3 files&lt;br /&gt;
Now we can do our modification to '''temp/filesystem.image''' in place.&amp;lt;br&amp;gt;&lt;br /&gt;
For replace kernel we can do our modification to '''temp/kernel.image''' in place.&amp;lt;br&amp;gt;&lt;br /&gt;
Creating the new inner image in place (disabling padding to save space, option '''-i''' = inner image):&lt;br /&gt;
 $ fitimg -r 7510.fit -o temp/kernel.image.fit -d temp '''-i''' -f -p 0&lt;br /&gt;
 found 3580407 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
 Replacing: 03553495-&amp;gt;03553495 kernel.image&lt;br /&gt;
 Replacing: 00012646-&amp;gt;00012646 flatdt_2.image&lt;br /&gt;
 Replacing: 00012661-&amp;gt;00012661 flatdt_0.image&lt;br /&gt;
 replaced 3 files&lt;br /&gt;
Creating the new outer image ('''padding disabled for md5 test''', don't disable for production!):&amp;lt;br&amp;gt;&lt;br /&gt;
Option '''-e''' prefers files with .fit extension over files without extension.&lt;br /&gt;
 $ fitimg -r 7510.fit -o temp/7510.fit -d temp '''-e''' -f -p 0&lt;br /&gt;
 Replacing: 03580407-&amp;gt;03580407 kernel.image.fit&lt;br /&gt;
 Replacing: 28626944-&amp;gt;28626944 filesystem.image&lt;br /&gt;
 replaced 2 files&lt;br /&gt;
Let's test the new image:&lt;br /&gt;
 $ md5sum 7510.fit temp/7510.fit&lt;br /&gt;
 ea9e8183dce89625402a75496c6a52fc  7510.fit&lt;br /&gt;
 ea9e8183dce89625402a75496c6a52fc  temp/7510.fit&lt;br /&gt;
OK, we succeeded!&lt;br /&gt;
&lt;br /&gt;
=== EVA-Upload ===&lt;br /&gt;
&lt;br /&gt;
All fit-images are uploaded via EVA in a similar way.&lt;br /&gt;
&lt;br /&gt;
Here some simplified pseudo code to explain how recoveries do the job, as far as dumps are available.&lt;br /&gt;
&lt;br /&gt;
 # same for all models&lt;br /&gt;
 '''$fitsize''' = sizeof fit-image   # padded to 0x10000 / 64kB which fitimg does per default&lt;br /&gt;
 &lt;br /&gt;
 # differs per model&lt;br /&gt;
 if ($model = ''''1200ax'''' {                            # Maple 256 MB model&lt;br /&gt;
      '''$endaddr''' = 0x50000000                         # env: memsize + RAM base 0x40000000&lt;br /&gt;
      '''$memsize''' = 0x10000000 - $fitsize              # env: memsize - $fitsize&lt;br /&gt;
 &lt;br /&gt;
 } else if ($model = ''''7530ax'''') {                    # BCM63 512 MB model &lt;br /&gt;
      '''$endaddr''' = 0x20000000                         # env: memsize + RAM base 0x00000000 (0)&lt;br /&gt;
      '''$memsize''' = 0x20000000 - $fitsize              # env: memsize - $fitsize&lt;br /&gt;
 &lt;br /&gt;
 } else if ($model = ''''4060'''' || $model = ''''6000'''') {   # Hawkeye 1 GB  models&lt;br /&gt;
      '''$endaddr''' = 0x80000000                         # env: memsize + RAM base 0x40000000&lt;br /&gt;
      '''$memsize''' = 0x40000000 - $fitsize              # env: memsize - $fitsize&lt;br /&gt;
 &lt;br /&gt;
 } else if ($model = ''''5530'''') {                      # PRX 1 GB model (as the only CPU)&lt;br /&gt;
      '''$endaddr''' = 0x60000000                         # env: memsize + RAM base 0x20000000&lt;br /&gt;
      '''$memsize''' = 0x40000000 - $fitsize              # env: memsize - $fitsize&lt;br /&gt;
 &lt;br /&gt;
 # please help!&lt;br /&gt;
 } else {                                           # missing '''7510''' / '''5590'''&lt;br /&gt;
      print &amp;quot;please send a recovery dump of $model&amp;quot;&lt;br /&gt;
 }&lt;br /&gt;
 &lt;br /&gt;
 # same for all models&lt;br /&gt;
 '''$startaddr''' = $endaddr - $fitsize&lt;br /&gt;
 &lt;br /&gt;
 # EVA communication - all variables are '0x' prepended lowercase hex numbers, leading 0s omitted&lt;br /&gt;
 print EVA &amp;quot;SETENV memsize '''$memsize'''&amp;quot;&lt;br /&gt;
 print EVA &amp;quot;SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1='''$startaddr''','''$endaddr''' mtdparts_ext=update-image.0:'''$fitsize'''@0x0(fit-image)&amp;quot;&amp;quot;&lt;br /&gt;
 print EVA &amp;quot;TYPE I&amp;quot;   # binary&lt;br /&gt;
 print EVA &amp;quot;MEDIA SDRAM&amp;quot;&lt;br /&gt;
 print EVA &amp;quot;P@SW&amp;quot;   # passive&lt;br /&gt;
 print EVA &amp;quot;STOR '''$startaddr''' '''$endaddr'''&amp;quot;&lt;br /&gt;
&lt;br /&gt;
'''$fitsize''' is the size of the [[fit-image]], padded to 0x10000 / 64kB boundaries.&amp;lt;br&amp;gt;&lt;br /&gt;
Since {{c|fitimg}} performs this padding by default [[push_firmware]] just needs to take the image size.&amp;lt;br&amp;gt;&lt;br /&gt;
'''$endaddr''' is the upper end of the RAM, the [[memsize]] value from environment plus the RAM base address.&amp;lt;br&amp;gt;&lt;br /&gt;
'''startaddr''' is the '''$endaddr''' minus the '''$fitsize'''.&amp;lt;br&amp;gt;&lt;br /&gt;
The new '''$memsize''' is the [[memsize]] from env. minus the '''$fitsize''', to protect the 'allocated' portion of RAM..&amp;lt;br&amp;gt;&lt;br /&gt;
Since EVA could not know the unpadded size of the [[fit-image]] the upload has to have the '''$fitsize''' too.&amp;lt;br&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Kernel-Args ===&lt;br /&gt;
&lt;br /&gt;
This is '''nothing the user has to care about''', just info to explain how fitimg works.&lt;br /&gt;
&lt;br /&gt;
Most but not all FIT images contain embedded kernel args which are passed to the filesystem at boot time.&amp;lt;br&amp;gt;&lt;br /&gt;
They are stored in {{c|avm,kernel-args}} hunks and look similar to the {{c|kernel_args_tmp}} passed during [[#EVA-Upload|EVA-Upload]].&amp;lt;br&amp;gt; &lt;br /&gt;
However, they are completely different, since they describe where the rootfs ramdisk is located at boot time.&amp;lt;br&amp;gt;&lt;br /&gt;
Another important hunk named {{c|load}} shows the absolute address where each binary in a FIT is loaded.&lt;br /&gt;
&lt;br /&gt;
Example from the [[7530ax]] filesystem:&lt;br /&gt;
&lt;br /&gt;
 load = 0x19c00000&lt;br /&gt;
 avm,kernel-args = 'mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:31870976@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
Let's use variables to explain:&lt;br /&gt;
&lt;br /&gt;
 load = '''$startaddr'''&lt;br /&gt;
 avm,kernel-args = 'mtdram=ram-filesystem,'''$startaddr''','''$endaddr''' mtdparts_ext=ram-filesystem:'''$blobsize'''@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
'''$startaddr''' is the fixed hex number of the base address in memory and doesn't need adaption.&amp;lt;br&amp;gt;&lt;br /&gt;
'''$blobsize''' is the unpadded decimal size of the filesystem image.&amp;lt;br&amp;gt;&lt;br /&gt;
'''$endaddr''' = '''$startaddr''' + '''$blobsize''' + padding to 0x100000 / 1MB boundaries in hex.&amp;lt;br&amp;gt;&lt;br /&gt;
The padding is special, there will always be padding, so if a blob is already a multiple of 0x100000&amp;lt;br&amp;gt;&lt;br /&gt;
a complete megabyte will be appended. This looks like a bug but fitimg reproduces this to satisfy the md5 tests. &lt;br /&gt;
&lt;br /&gt;
In replace mode fitimg needs to adapt the kernel args to reflect the size changes of the replaced filesystem.&amp;lt;br&amp;gt;&lt;br /&gt;
Since '''$startaddr''' does not need to be altered it's always reused from the original kernel args.&amp;lt;br&amp;gt;&lt;br /&gt;
The '''$blobsize''' is the unpadded  size of the new filesystem, the '''$endaddr''' is computed like shown above.&lt;br /&gt;
&lt;br /&gt;
The [[5590]] has 2 embedded kernel-args, one for the Hawkeye ARM SoC which looks like above,&amp;lt;br&amp;gt;&lt;br /&gt;
and a second one for the PRX MIPS SoC which is special:&lt;br /&gt;
&lt;br /&gt;
 load = 0x73000000&lt;br /&gt;
 avm,kernel-args = 'mtdram=rootfs_ram,0x33000000,0x33800000'&lt;br /&gt;
&lt;br /&gt;
This is also supported by fitimg (0.7.2+) and the '''$startaddr''' and '''$endaddr''' are computed like above. The {{c|load}}&amp;lt;br&amp;gt;&lt;br /&gt;
parameter shows it's shifted by 0x40000000, the base address of the PRX memory as seen from Hawkeye.&amp;lt;br&amp;gt;&lt;br /&gt;
Since fitimg does not alter the {{c|load}} address there's no problem with this offset.&lt;br /&gt;
&lt;br /&gt;
=== Replace-Kernel ===&lt;br /&gt;
&lt;br /&gt;
Independently of the support in Freetz which surely is a big todo fitimg is prepared for replace kernel.&amp;lt;br&amp;gt;&lt;br /&gt;
So far this is only true for all ARM Cortex based FIT image kernels.&amp;lt;br&amp;gt;&lt;br /&gt;
All ARM based kernels in FIT use the same load and entry addresses (see show or hexdunp commands),&amp;lt;br&amp;gt;&lt;br /&gt;
which means the kernel is executed by jumping into the beginning of its decompressed binary, easy to replace.&amp;lt;br&amp;gt;&lt;br /&gt;
This covers the [[4060]], [[7510]], [[7530ax]], [[1200ax]], [[6000]] and the Hawkeye main CPU of the [[5590]].&lt;br /&gt;
&lt;br /&gt;
However, all MIPS based PRX kernels (both in [[5530]], and 2 of 3 in [[5590]]) have differing load and entry addresses.&amp;lt;br&amp;gt;&lt;br /&gt;
The entry address is within the extracted kernel and it has to be gathered first where it jumps and how it could&amp;lt;br&amp;gt;&lt;br /&gt;
be adapted to a new kernel. Until this is resolved fitimg aborts on trying to replace a PRX kernel.&amp;lt;br&amp;gt;&lt;br /&gt;
This may require some compile time magic and/or maybe an entry address to be passed to fitimg.&amp;lt;br&amp;gt;&lt;br /&gt;
Maybe and hopefully it could be gathered from an uncompressed kernel binary without such acrobatics.&lt;br /&gt;
&lt;br /&gt;
=== Size-Limits ===&lt;br /&gt;
&lt;br /&gt;
This is '''nothing the user has to care about''', just info to explain how fitimg works.'&amp;lt;br&amp;gt;&lt;br /&gt;
There are several size limits to care of for fit-images and/or the binaries they contain.&amp;lt;br&amp;gt;&lt;br /&gt;
If any of the limits explained here are exceeded fitimg will abort and will not create an image.  '''(fitimg 0.8+)'''&amp;lt;br&amp;gt;&lt;br /&gt;
This prevents from creating invalid images and reduces the risk to harm a device.&lt;br /&gt;
&lt;br /&gt;
Kernels in [[fit-image]]s are always lzma compressed. They are decompressed to the {{c|load}} address&amp;lt;br&amp;gt;&lt;br /&gt;
specified in fit structure and executed at their {{c|entry}} address which for ARM always equals the {{c|load}} address.&amp;lt;br&amp;gt;&lt;br /&gt;
Each kernel in a fit-image is followed by at least one flatdt file, which is loaded above the '''uncompressed''' kernel.&amp;lt;br&amp;gt;&lt;br /&gt;
There may be multiple flatdt files, but they are configuration options then and loaded at the same address.&amp;lt;br&amp;gt;&lt;br /&gt;
From the load addresses of the kernel and the flatdt file the maximum uncompr. kernel size can be computed.&amp;lt;br&amp;gt;&lt;br /&gt;
This does not work for the [[7530ax]] ARM TrustZone, but that's no Linux kernel anyway but a firmware.&amp;lt;br&amp;gt;&lt;br /&gt;
This check just avoids overlapping memory regions. Further size limits may apply to the kernel.&amp;lt;br&amp;gt;&lt;br /&gt;
Since the load address of a flatdt file may change this size check has to be performed by fitimg. &lt;br /&gt;
&lt;br /&gt;
The list command has a -m option to list maximum usable memory regions and their allocation. '''(fitimg 0.8+)'''&amp;lt;br&amp;gt;&lt;br /&gt;
As you can see below the headroom for the uncompressed kernels is pretty limited.&lt;br /&gt;
&lt;br /&gt;
For the [[7510]] and the [[1200ax]] which use [[#Nested FIT|Nested FIT]] there's an 8MB size limit for the inner fit image&amp;lt;br&amp;gt;&lt;br /&gt;
(which is lzma kernel + flatdt + fit container), and a 28MB or 42MB size limit for the filesystem image.&amp;lt;br&amp;gt;&lt;br /&gt;
The maximum [[fit-image]] size is a result of these 2 limits (+ fit container) and does not need any further check.&amp;lt;br&amp;gt;&lt;br /&gt;
You can see the headroom of the inner fit is limited by the size of the decompressed inner kernel.image,&amp;lt;br&amp;gt;&lt;br /&gt;
unless the flatdt files could be relocated which is neither implemented nor known to work (yet?).&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -l 1200ax.fit -f -m -e&lt;br /&gt;
41208000-4157010f  3571983 kernel.image.fit&lt;br /&gt;
41208000-41a08000  8388608 * max size, 43% used *&lt;br /&gt;
43000000-441de000 18735104 filesystem.image&lt;br /&gt;
43000000-44c00000 29360128 * max size, 64% used *&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 1200ax.fit -f -m -i&lt;br /&gt;
found 3571983 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156cda3  3558819 kernel.image&lt;br /&gt;
41208000-41dda0cc 12394700 * decompressed lzma *&lt;br /&gt;
41208000-41ed3000 13414400 * max size, 92% used *&lt;br /&gt;
41ed3000-41ed5e73    11891 flatdt_0.image&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 7510.fit -f -m -e&lt;br /&gt;
41208000-415721f7  3580407 kernel.image.fit&lt;br /&gt;
41208000-41a08000  8388608 * max size, 43% used *&lt;br /&gt;
43000000-44b4d000 28626944 filesystem.image&lt;br /&gt;
43000000-45a00000 44040192 * max size, 65% used *&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 7510.fit -f -m -i&lt;br /&gt;
found 3580407 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156b8d7  3553495 kernel.image&lt;br /&gt;
41208000-41dda0cc 12394700 * decompressed lzma *&lt;br /&gt;
41208000-41ed5000 13422592 * max size, 92% used *&lt;br /&gt;
41ed5000-41ed8166    12646 flatdt_2.image&lt;br /&gt;
41ed5000-41ed8175    12661 flatdt_0.image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The [[7530ax]], [[5530]], [[6000]] and [[4060]] have 50MB or 80MB size limits for the entire [[fit-image]].&amp;lt;br&amp;gt;&lt;br /&gt;
Since the filesystem is always the last binary in FIT for these models fitimg computes how big it could  grow.&amp;lt;br&amp;gt;&lt;br /&gt;
However, if the kernel size grows the remainder for the filesystem will get smaller.&amp;lt;br&amp;gt;&lt;br /&gt;
For the [[7530ax]] kernel2 is the ARM TrustZone, which can't be checked. It can't be modded either.&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -l 7530ax.fit -f -m &lt;br /&gt;
10800000-1082ef13   192275 kernel2.image&lt;br /&gt;
10000000-10000257      599 flatdt2_0.image&lt;br /&gt;
c0008000-c0294542  2671938 kernel.image&lt;br /&gt;
c0008000-c06c838c  7078796 * decompressed lzma *&lt;br /&gt;
c0008000-c07ab000  8007680 * max size, 88% used *&lt;br /&gt;
c07ab000-c07abee7     3815 flatdt_1.image&lt;br /&gt;
c07ab000-c07abee9     3817 flatdt_0.image&lt;br /&gt;
19c00000-1ba62000 31858688 filesystem.image&lt;br /&gt;
19c00000-1cb420d8 49553624 * max size, 64% used *&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 5530.fit -f -m &lt;br /&gt;
88000000-88122c69  1191017 kernel2.image&lt;br /&gt;
88000000-883ad0a1  3854497 * decompressed lzma *&lt;br /&gt;
88000000-884e2000  5120000 * max size, 75% used *&lt;br /&gt;
884e2000-884e2444     1092 flatdt2_0.image&lt;br /&gt;
8b000000-8b19f361  1700705 filesystem2.image&lt;br /&gt;
70000000-703216dc  3282652 kernel.image&lt;br /&gt;
70000000-70b9f8e5 12187877 * decompressed lzma *&lt;br /&gt;
70000000-70fe4000 16662528 * max size, 73% used *&lt;br /&gt;
70fe4000-70fe5eed     7917 flatdt_0_aon.image&lt;br /&gt;
70fe4000-70fe5ecc     7884 flatdt_0_pon.image&lt;br /&gt;
90000000-921d0c2d 35458093 filesystem.image&lt;br /&gt;
90000000-92c17b98 46234520 * max size, 77% used *&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 6000.fit -f -m &lt;br /&gt;
41208000-41527046  3272774 kernel.image&lt;br /&gt;
41208000-41b1e0cc  9527500 * decompressed lzma *&lt;br /&gt;
41208000-41c30000 10649600 * max size, 89% used *&lt;br /&gt;
41c30000-41c33cdd    15581 flatdt_0.image&lt;br /&gt;
41c30000-41c33d0e    15630 flatdt_2.image&lt;br /&gt;
43000000-44000000 16777216 filesystem.image&lt;br /&gt;
43000000-47cd8d78 80579960 * max size, 21% used *&lt;br /&gt;
&lt;br /&gt;
$ fitimg -l 4060.fit -f -m &lt;br /&gt;
41208000-41538c85  3345541 kernel.image&lt;br /&gt;
41208000-41b520cc  9740492 * decompressed lzma *&lt;br /&gt;
41208000-41c66000 10870784 * max size, 90% used *&lt;br /&gt;
41c66000-41c69f06    16134 flatdt_1.image&lt;br /&gt;
41c66000-41c69f06    16134 flatdt_0.image&lt;br /&gt;
41c66000-41c69ee3    16099 flatdt_2.image&lt;br /&gt;
43000000-4497d000 26726400 filesystem.image&lt;br /&gt;
43000000-47cc2cac 80489644 * max size, 33% used *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The [[5590]] also has an 80MB size limit for the complete [[fit-image]], covering 3 kernels and 3 filesystems.&amp;lt;br&amp;gt;&lt;br /&gt;
But unlike the [[7530ax]], [[5530]], [[6000]] and [[4060]] its main filesystem is not the last binary in FIT.&amp;lt;br&amp;gt;&lt;br /&gt;
The remaining size needs to be calculated for the filesystem, not the filesyetem2. '''TODO!'''&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
$ fitimg -l 5590.fit -f -m&lt;br /&gt;
41208000-41543a43  3390019 kernel.image&lt;br /&gt;
41208000-41b950cc 10014924 * decompressed lzma *&lt;br /&gt;
41208000-41cd1000 11309056 * max size, 89% used *&lt;br /&gt;
41cd1000-41cd4f88    16264 flatdt_0.image&lt;br /&gt;
43000000-44ac1000 28053504 filesystem.image&lt;br /&gt;
88000000-881230df  1192159 kernel3.image&lt;br /&gt;
88000000-883b10a1  3870881 * decompressed lzma *&lt;br /&gt;
88000000-884f2000  5185536 * max size, 75% used *&lt;br /&gt;
884f2000-884f245e     1118 flatdt3_0.image&lt;br /&gt;
8b000000-8b0f2667   992871 filesystem3.image&lt;br /&gt;
70000000-703304dc  3343580 kernel2.image&lt;br /&gt;
70000000-70b598e5 11901157 * decompressed lzma *&lt;br /&gt;
70000000-70fac000 16433152 * max size, 72% used *&lt;br /&gt;
70fac000-70fadbda     7130 flatdt2_0_pon.image&lt;br /&gt;
70fac000-70fadbd4     7124 flatdt2_0_aon.image&lt;br /&gt;
73000000-7378d000  7917568 filesystem2.image&lt;br /&gt;
73000000-75cb4d40 46878016 * max size, 17% used *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== AVM-Kallsyms ===&lt;br /&gt;
&lt;br /&gt;
This is '''nothing the user has to care about''', just info to explain how fitimg works.'&amp;lt;br&amp;gt;&lt;br /&gt;
{{c|Kallsyms}} (kernel all symbols) is a huge table which maps memory addresses in the kernel to function names.&amp;lt;br&amp;gt; &lt;br /&gt;
This table permits to give error messages human readable names. Ie: Instead of {{c|error 3 at 0xc0301020}}&amp;lt;br&amp;gt; &lt;br /&gt;
as you may know it from bluescreens you get a {{c|error 3 at finish_automounts}} and you have a chance to&amp;lt;br&amp;gt;&lt;br /&gt;
understand what's going on. Kallsyms are not necessary to run a kernel, they just help humans with debugging.&lt;br /&gt;
&lt;br /&gt;
All symbols of a running kernel can be obtained from {{c|/proc/kallsyms}}, including symbols from external&amp;lt;br&amp;gt;&lt;br /&gt;
[[Kernel-Modules]] which have been loaded using [[modprobe]] or [[insmod]]. This list is huge!&amp;lt;br&amp;gt;&lt;br /&gt;
The lzma compressed kernel of a [[7530]] is 3.1 MB, decompressed it is 9.6 MB. The export of {{c|/proc/kallsyms}}&amp;lt;br&amp;gt;&lt;br /&gt;
is 2.8 MB! Due to the size kallsyms are stored compressed, with a special compression algorithm designed&amp;lt;br&amp;gt;&lt;br /&gt;
for realtime lookup of symbols from the compressed stream. See [https://github.com/torvalds/linux/blob/master/kernel/kallsyms.c linux/kernel/kallsyms.c].&lt;br /&gt;
&lt;br /&gt;
To be able to extract the symbol table from a kernel without having to run it an unpacked kernel built with&amp;lt;br&amp;gt;&lt;br /&gt;
kallsyms support ([[CONFIG_KALLSYMS]]) has a textual info at its end, to locate the compressed symbol stream&amp;lt;br&amp;gt;&lt;br /&gt;
within the kernel:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
c0812760 R kallsyms_addresses &lt;br /&gt;
c08457b0 R kallsyms_names &lt;br /&gt;
c08457a0 R kallsyms_num_syms &lt;br /&gt;
c08dd0c0 R kallsyms_token_index &lt;br /&gt;
c08dcd30 R kallsyms_token_table&lt;br /&gt;
ELF 32-bit LSB executable, ARM, EABI5 version 1 (SYSV)&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
These pointers do not necesssarily point into the memory region where the decompressed kernel is loaded, but&amp;lt;br&amp;gt;&lt;br /&gt;
they point into the decompressed kernel at the absolute address where it's executed, details explained [https://reverseengineering.stackexchange.com/questions/1922/locating-linux-kernel-symbols-on-arm/1928#1928 here].&amp;lt;br&amp;gt;&lt;br /&gt;
Each Linux kernel in a FIT image is followed by an AVM specific variant of this information:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
0033bc20  hunk 2 [24] - string = 'avm,kallsyms'&lt;br /&gt;
0033bc38  hunk 3 #117 [3] - avm,endianess = 'LE'&lt;br /&gt;
0033bc48  hunk 3 #131 [4] - avm,kernel_text_start = 0xc0208000&lt;br /&gt;
0033bc58  hunk 3 #153 [4] - avm,names = 0xc08457b0 &lt;br /&gt;
0033bc68  hunk 3 #163 [4] - avm,token_table = 0xc08dcd30 &lt;br /&gt;
0033bc78  hunk 3 #179 [4] - avm,token_index = 0xc08dd0c0 &lt;br /&gt;
0033bc88  hunk 3 #195 [4] - avm,num_syms = 0xc08457a0 &lt;br /&gt;
0033bc98  hunk 3 #208 [4] - avm,addresses = 0xc0812760 &lt;br /&gt;
0033bca8  hunk 3 #222 [0] - avm,relative_base = &amp;lt;empty&amp;gt;&lt;br /&gt;
0033bcb4  hunk 3 #240 [0] - avm,offsets = &amp;lt;empty&amp;gt;&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
Since the previous lists both come from the same [[5590]] Hawkeye kernel we can map them:&lt;br /&gt;
&lt;br /&gt;
 avm,endianess = 'LE' = ''''LSB executable''''&lt;br /&gt;
 avm,kernel_text_start = 0xc0208000 = '''kernel text segment base'''&lt;br /&gt;
 avm,names = 0xc08457b0 = '''kallsyms_names'''&lt;br /&gt;
 avm,token_table = 0xc08dcd30 = '''kallsyms_token_table'''&lt;br /&gt;
 avm,token_index = 0xc08dd0c0 = '''kallsyms_token_index''' &lt;br /&gt;
 avm,num_syms = 0xc08457a0 = '''kallsyms_num_syms'''&lt;br /&gt;
 avm,addresses = 0xc0812760 = '''kallsyms_addresses''' &lt;br /&gt;
 avm,relative_base = &amp;lt;empty&amp;gt; = '''kallsyms_relative_base''' &lt;br /&gt;
 avm,offsets = &amp;lt;empty&amp;gt; = '''kallsyms_offsets''' &lt;br /&gt;
&lt;br /&gt;
Besides {{c|avm,kernel_text_start}} all pointers can be taken from a decompressed kernel built with kallsyms.&amp;lt;br&amp;gt;&lt;br /&gt;
But unless we find some nasty AVM FIT debugger in [[AVM-Tarballs]] there's no point in repeating this in the FIT.&amp;lt;br&amp;gt;&lt;br /&gt;
fitimg just copies them unaltered, even if the respective kernel is replaced (which renders this info invalid).&lt;br /&gt;
&lt;br /&gt;
There are 2 ways to locate symbols in kallsyms which exclude each others, either absolute addresses stored in&amp;lt;br&amp;gt;&lt;br /&gt;
{{c|avm,addresses}} table like the example above or an {{c|avm,offsets}} table which is relative to the&amp;lt;br&amp;gt;&lt;br /&gt;
{{c|avm,relative_base}} ([[CONFIG_KALLSYMS_BASE_RELATIVE]]), see this excerpt from a 5530 structure listing&amp;lt;br&amp;gt;&lt;br /&gt;
as an example:&lt;br /&gt;
&lt;br /&gt;
 avm,addresses = &amp;lt;empty&amp;gt;&lt;br /&gt;
 avm,relative_base = 0x882c8ea0 &lt;br /&gt;
 avm,offsets = 0x882bcc70&lt;br /&gt;
&lt;br /&gt;
Pointers marked {{c|&amp;lt;empty&amp;gt;}} are zero size integers in FIT images, which could be translated to {{c|undef}}.&lt;br /&gt;
&lt;br /&gt;
=== FIT-Header ===&lt;br /&gt;
&lt;br /&gt;
All FIT images have a fixed size header, one part is AVM proprietary and one is a {{c|Devicetree Blob (DTB) header}}.&amp;lt;br&amp;gt;&lt;br /&gt;
Excerpt from {{c|fitimg -h 7530ax.fit}}:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
# AVM Flattened Image Tree (FIT) header&lt;br /&gt;
&lt;br /&gt;
00000000 0d00edfe ....  head [4] - magic - always 0x0d00edfe &lt;br /&gt;
00000004 d7fe1102 ....  head [4] - totalsize - BE size of FIT - 0x50 &lt;br /&gt;
00000008 be1205bb ....  head [4] - ed25519_sig0 &lt;br /&gt;
0000000c 0771bff8 .q..  head [4] - ed25519_sig1 &lt;br /&gt;
00000010 f88687b1 ....  head [4] - ed25519_sig2 &lt;br /&gt;
00000014 b763efdd .c..  head [4] - ed25519_sig3 &lt;br /&gt;
00000018 45db1e26 E..&amp;amp;  head [4] - ed25519_sig4 &lt;br /&gt;
0000001c 0ca1c83a ...:  head [4] - ed25519_sig5 &lt;br /&gt;
00000020 e60a3108 ..1.  head [4] - ed25519_sig6 &lt;br /&gt;
00000024 c56ff5fe .o..  head [4] - ed25519_sig7 &lt;br /&gt;
00000028 edafb535 ...5  head [4] - ed25519_sig8 &lt;br /&gt;
0000002c fd74322b .t2+  head [4] - ed25519_sig9 &lt;br /&gt;
00000030 dd662c18 .f,.  head [4] - ed25519_sig10 &lt;br /&gt;
00000034 7c052168 |.!h  head [4] - ed25519_sig11 &lt;br /&gt;
00000038 9e3ba2f9 .;..  head [4] - ed25519_sig12 &lt;br /&gt;
0000003c 81d382e6 ....  head [4] - ed25519_sig13 &lt;br /&gt;
00000040 be457e90 .E~.  head [4] - ed25519_sig14 &lt;br /&gt;
00000044 04a47f08 ....  head [4] - ed25519_sig15 &lt;br /&gt;
&lt;br /&gt;
# Devicetree Blob (DTB) header&lt;br /&gt;
&lt;br /&gt;
00000048 d00dfeed ....  head [4] - magic - always 0xd00dfeed &lt;br /&gt;
0000004c 0211fed7 ....  head [4] - totalsize - LE size of FIT - 0x50 &lt;br /&gt;
00000050 00000038 ...8  head [4] - off_dt_struct - 0x80 - 0x48 = always 0x00000038 &lt;br /&gt;
&lt;br /&gt;
00000054 0211fda8 ....  head [4] - off_dt_strings - LE pointer to descriptions base - 0x48 &lt;br /&gt;
00000058 00000028 ...(  head [4] - off_mem_rsvmap - always 0x00000028 &lt;br /&gt;
0000005c 00000011 ....  head [4] - fdt version - always 0x00000011 = 17 &lt;br /&gt;
00000060 00000010 ....  head [4] - last compatible version - always 0x00000010 = 16 &lt;br /&gt;
00000064 00000000 ....  head [4] - boot_cpuid - always 0x00000000 &lt;br /&gt;
&lt;br /&gt;
00000068 0000012f .../  head [4] - size_dt_strings - size of descriptions array &lt;br /&gt;
0000006c 0211fd70 ...p  head [4] - size_dt_struct - size of FIT body structure &lt;br /&gt;
00000070 00000000 ....  head [4] - padding/reserved 0 - always 0x00000000 &lt;br /&gt;
00000074 00000000 ....  head [4] - padding/reserved 1 - always 0x00000000 &lt;br /&gt;
00000078 00000000 ....  head [4] - padding/reserved 2 - always 0x00000000 &lt;br /&gt;
0000007c 00000000 ....  head [4] - padding/reserved 3 - always 0x00000000 &lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The [[AVM]] part consists of a 4-bye magic, the 32-bit big endian size and 16 32-bit values of signature.&amp;lt;br&amp;gt;&lt;br /&gt;
The signature is 512-bits Ed25519, 64 bytes - algorithm string was found in [[ar7-lite]].&amp;lt;br&amp;gt;&lt;br /&gt;
A nice and short explanation of the algorithm could be found [https://github.com/RubyCrypto/ed25519/blob/main/README.md here].&lt;br /&gt;
&lt;br /&gt;
== Project ==&lt;br /&gt;
&lt;br /&gt;
=== Feedback ===&lt;br /&gt;
&lt;br /&gt;
For bugreports or feature requests please {{contact}}, use our [[IRC-Channels]] or use this forum thread:&lt;br /&gt;
&lt;br /&gt;
* &amp;lt;span class=&amp;quot;pops plainlinks&amp;quot;&amp;gt;[https://www.ip-phone-forum.de/threads/software-fitimg-avm-fit-image-manipulator.308941/ IPPF thread about fitimg, requires an account to post] (german or english language please)&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
=== Known bugs ===&lt;br /&gt;
&lt;br /&gt;
The last and final PUBLIC release v0.8 suffers from a known bug:&lt;br /&gt;
&lt;br /&gt;
All features work and are tested with all known FIT-Images, creating sane images in freetz-ng works as intended.&lt;br /&gt;
&lt;br /&gt;
There's one known bug which only affects analysis of modified images, and only if padding is enaabled:&lt;br /&gt;
&lt;br /&gt;
 ### fitimg ### - Description string table too long (29618)&lt;br /&gt;
&lt;br /&gt;
There's a simple workaround. Just put the fit-image in a [[tar]] and analyze it, or analyze the creatred {{c|.image}} file.&amp;lt;br&amp;gt;&lt;br /&gt;
Another workaround is setting padding to {{c|-p 0}}. I will not fix this bug since there are workarounds.&amp;lt;br&amp;gt;&lt;br /&gt;
Let's see if the master of project interception can write the first constructive patch without just removing this sanity check.&lt;br /&gt;
&lt;br /&gt;
=== History ===&lt;br /&gt;
&lt;br /&gt;
&amp;lt;big&amp;gt;'''Read changes bottom up!'''&amp;lt;/big&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''fitimg-todo''' - future&lt;br /&gt;
 - TODO: Add adaption of the 5530/90 PRX kernels entryaddr, see {{r|Replace-Kernel}} section above.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-server''' - work in progress - internal BoxMatrix tool&lt;br /&gt;
 - Added: fitimg now reports detected nested fit-images in all modes (unless quiet)&lt;br /&gt;
 - Changed: The {{r|Hexdump}} command now lists the signature {{c|ed25519_sig0++}}, see {{r|FIT-Header}}&lt;br /&gt;
 - Removed: Removed the commented out crypto code. The FIT signature now is known, see {{r|FIT-Header}}&lt;br /&gt;
 - Changed: Removed GPL header, changed the license header to PROPRIETARY&lt;br /&gt;
 - Changed: Removed the release() code which is not needed any more.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.8''' - released 2022-05-22 - '''last public release'''&lt;br /&gt;
 - Added: Support for new hunk type 'avm,image-version' (word).&lt;br /&gt;
 - Fixed: Suppressed 'Use of uninitialized value' reports for unknown / new hunk types.&lt;br /&gt;
 - Fixed: Aborting 'Description string table too long (619)' with new [[7530ax]] 07.39-96436-Inhaus.&lt;br /&gt;
 - Added: The list command's -m option now lists correct results for decompressed kernels.&lt;br /&gt;
 - Added: Changed the {{r|Requirements}} to handle buffer to buffer decompression of lzma kernels.&lt;br /&gt;
 - Added: Total fit-image size check for the 5590&lt;br /&gt;
 - Added: Aborts in replace mode if a PRX kernel is to be replaced, which is not supported (yet).&lt;br /&gt;
 - Fixed: Reproduced the strange padding of kernel args which even pad if a blob is aligned.&lt;br /&gt;
 - Added: The -n option of the extract command now also suppresses extracting TrustZone files.&lt;br /&gt;
 - Added: The hexdump command now shows the head and the tail of each binary blob.&lt;br /&gt;
 - Added: The hexdump command now has a -b option to ovverride its 128 bytes clipping of blobs.&lt;br /&gt;
 - Added: The replace and copy commands now force quiet mode if &amp;lt;outfile&amp;gt; is '-' (stdout)&lt;br /&gt;
 - Added: The -u option (utime) makes extract and copy use the datestamp of the &amp;lt;infile&amp;gt;.&lt;br /&gt;
 - Added: The extract and copy commands now use the timestamp stored in the FIT for created files.&lt;br /&gt;
 - Added: The hexdump command now also prints a 4-char ASCII column.&lt;br /&gt;
 - Added: The list command now has a -m option to show maximum memory regions and allocation&lt;br /&gt;
 - Added: Implemented 7530ax, 5530, 5590, 6000 and 4060 fit-image  size check.&lt;br /&gt;
 - Added: Implemented 7510 and 1200ax inner fit and filesystem size check&lt;br /&gt;
 - Added: Implemented memory region size check for all kernels&lt;br /&gt;
 - Changed: The list command only shows kernel arg regions if the -k option is passed.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.7.2''' - released 2022-03-11&lt;br /&gt;
 - Added: Support for listing and manipulating the special 5590 PRX Kernel-Args.&lt;br /&gt;
 - Added: The -l command now also lists memory regions of embedded Kernel-Args.&lt;br /&gt;
 - Added: Explanation in the online docs how fitimg alters embedded Kernel-Args.&lt;br /&gt;
 - Changed: Missing CRC of inner fit images is now listed XXX instead of ugly ???&lt;br /&gt;
 - Added: The -i option now can be passed to all commands to process the inner image&lt;br /&gt;
 - Added: The -e option (extension) enables a .fit file extension for inner fit images&lt;br /&gt;
 - Fixed: Processing recoveries and firmware images was broken since the 0.7 rework&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.7.1''' - released 2022-02-26 - minor changes&lt;br /&gt;
 - Fixed: 5590 freetz names: filesystem.image = ARM, filesystem2 = PRX, filesystem3 = Boot, etc&lt;br /&gt;
 - Added: Extract mode only appends a .fit filename extension if the -i option is passed.&lt;br /&gt;
 - Fixed: Bumped the (C) date (was still 2021).&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.7''' - released 2022-02-19&lt;br /&gt;
 - Fixed: Updated my new Email address in source and documents.&lt;br /&gt;
 - Added: The replace mode has a new option -i to include inner FIT in nested outer images.&lt;br /&gt;
 - Added: Now also supports the new [[5590]] image.&lt;br /&gt;
 - Added: Now also lists the FIT header structure in hexdump (-h) mode, including known infos&lt;br /&gt;
 - Added: Now takes the hunk names from the fit image, no more HWR senstitive config &lt;br /&gt;
          for new fit models besides freetz names and new hunk types&lt;br /&gt;
 - Added: The value of integer hunks is now listed in hex and decimal in show and in hexdump mode&lt;br /&gt;
 - Added: The test, extract and copy commands now support inner fit-images without stored crc (1200ax, 7510)&lt;br /&gt;
 - Added: The stored or freetz filename of an inner fit-image now gets a '.fit' extension &lt;br /&gt;
          to avoid name collisions between inner and outer fit-image files (1200ax, 7510)&lt;br /&gt;
 - Added: Now can distinguish between inner and outer fit-image (1200ax, 7510)&lt;br /&gt;
 - Added: Now also supports the new [[1200ax]] and [[7510]] images.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.6''' - released 2021-07-16 &lt;br /&gt;
 - Added: Now also supports the new [[4060]] image.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.5''' - released 2021-02-10 &lt;br /&gt;
 - Added: The fitimg release archive now contains a readme.txt with the output of fitimg --help.&lt;br /&gt;
 - Added: The new hexdump command (-h) is a variant of the show command for deeper inspection of the fit-image.&lt;br /&gt;
 - Added: Now outputs a warning if an embedded kernel-args string of a replaced (-r) blob couldn't be adapted.&lt;br /&gt;
 - Added: The 64kB default padding can be overridden using the -p &amp;lt;num&amp;gt; switch (0-1024, in kB, -r and -c mode).&lt;br /&gt;
 - Added: Now creates 64kB padded images in replace (-r) and copy (-c) mode, as required by [[push_firmware]] later.&lt;br /&gt;
 - Fixed: Zero sized integer hunks are now listed '&amp;lt;empty&amp;gt;' in show (-s) mode, ie: 'avm,addresses' on a 5530.&lt;br /&gt;
 - Fixed: 'avm,variants' hunk is no longer an integer but a string in show (-s) mode, ie: 'aon, pon' on a 5530.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.4''' - released 2021-02-08 &lt;br /&gt;
 - Fixed: Bug which computed wrong padding of new blob in replace mode.&lt;br /&gt;
 - Fixed: Bug which reported missing blob if last blob in image grew in replace mode.&lt;br /&gt;
 - Fixed: Bug which reported numerous &amp;quot;Use of uninitialized value&amp;quot; messages in replace mode.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.3''' - released 2021-02-05&lt;br /&gt;
&lt;br /&gt;
 - Fixed: The kernel args stored in 7530ax and 6000 image now reflect the size of the modified filesystem (-r).&lt;br /&gt;
 - Checked: Does loadaddr and entrypoint need adaption in replace (-r) command? - no - see research below.&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.2''' - released 2021-01-13&lt;br /&gt;
&lt;br /&gt;
 - Added: The show command (-s) now knows all hunknames of the 7530ax, 5360 and 6000.&lt;br /&gt;
 - Added: A new show command (-s) can show the hunk structure of a [[fit-image]]. Useful for development.&lt;br /&gt;
 - Added: A new copy command (-c) can extract a [[fit-image]] from a [[fit-image]], firmware.image or recovery.exe.&lt;br /&gt;
 - Changed: All commands now work on [[fit-image]], firmware.image and recovery.exe files for the &amp;lt;infile&amp;gt;.&lt;br /&gt;
 - Fixed: A nasty bug calculated wrong offsets in Replace (-r) when the fit-image filesize changes.&lt;br /&gt;
 - Fixed: Removed wrong info in docs and help text which showed a [&amp;lt;file&amp;gt;] filter for the -x command. &lt;br /&gt;
 - Fixed: Bug which reported &amp;quot;Use of uninitialized value&amp;quot; if called without arguments.&lt;br /&gt;
 - Fixed: The release archive now contains a versioned subfolder (in favour of the prior bin folder).&lt;br /&gt;
&lt;br /&gt;
'''fitimg-0.1''' - released 2021-01-02&lt;br /&gt;
&lt;br /&gt;
 Initial release.&lt;br /&gt;
&lt;br /&gt;
== Research ==&lt;br /&gt;
&lt;br /&gt;
=== Please help! ===&lt;br /&gt;
&lt;br /&gt;
The following stuff would help a lot - please {{contact}} if you have one of these models:&lt;br /&gt;
&lt;br /&gt;
* '''supportdata''' of 4060, 5530, 5590, 7510, 1200ax, 7530ax, 6000&lt;br /&gt;
* '''recovery dump''' of 5590, 7510&lt;br /&gt;
&lt;br /&gt;
To create a recovery dump use Wireshark, start capture before you run the recovery.&amp;lt;br&amp;gt;&lt;br /&gt;
When the recovery finished stop capture, save and zip the file and send it to me using [https://anonfiles.com/ anonfiles].&lt;br /&gt;
&lt;br /&gt;
=== 7530ax ===&lt;br /&gt;
&lt;br /&gt;
'''7530ax: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x1CE00000&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=128MB&lt;br /&gt;
linux_fs_start    1&lt;br /&gt;
memsize	0x40000000&lt;br /&gt;
...&lt;br /&gt;
mtd0    0x0,0x0&lt;br /&gt;
mtd1    0xB00000,0x3D00000 = 50MB = fit0/fit1&lt;br /&gt;
mtd2    0x100000,0x300000 = 2MB = urlader&lt;br /&gt;
mtd3    0x300000,0xB00000 = 8MB = nand-tffs&lt;br /&gt;
mtd4    0x3D00000,0x6F00000 = 50MB = fit1/fit0&lt;br /&gt;
mtd5    0x0,0x100000 = 1MB = nvram&lt;br /&gt;
mtd6    0x6F00000,0x7F00000  = 16MB = ubi&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
The 128MB NAND is splitted into 50+50MB fit + 2MB urlader + 8MB nand-tffs + 1MB nvram + 16MB ubi = 127MB. 1MB is lost/hidden for whatever purposes.&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
major minor  #blocks  name&lt;br /&gt;
   1        0       8192 ram0 = 8MB = ramdisk&lt;br /&gt;
  31        0      31112 mtdblock0 = 30,4MB = rootfs_ram (ram-filesystem, squashfs)&lt;br /&gt;
  31        1      51200 mtdblock1 = 50MB = fit0 (brcmnand, fit-image)&lt;br /&gt;
  31        2       2048 mtdblock2 = 2MB = urlader (brcmnand)&lt;br /&gt;
  31        3       8192 mtdblock3 = 8MB = nand-tffs (brcmnand, tffs3-nand)&lt;br /&gt;
  31        4      51200 mtdblock4 = 50MB = fit1 (brcmnand, fit-image)&lt;br /&gt;
  31        5       1024 mtdblock5 = 1MB = nvram (brcmnand)&lt;br /&gt;
  31        6      16384 mtdblock6  = 16MB = ubi (brcmnand, ubi)&lt;br /&gt;
  31        7       2108 mtdblock7 = 2,05MB = [ubi_intern] (ubifs)&lt;br /&gt;
  31        8      12772 mtdblock8  = 12,5MB = avm_userdata (ubifs)&lt;br /&gt;
&lt;br /&gt;
[    3.111993] ubi0: attached mtd6 (name &amp;quot;ubi&amp;quot;, size 16 MiB)&lt;br /&gt;
[    3.117395] ubi0: PEB size: 131072 bytes (128 KiB), LEB size: 126976 bytes&lt;br /&gt;
[    3.124273] ubi0: min./max. I/O unit sizes: 2048/2048, sub-page size 2048&lt;br /&gt;
[    3.131056] ubi0: VID header offset: 2048 (aligned 2048), data offset: 4096&lt;br /&gt;
[    3.138012] ubi0: good PEBs: 128, bad PEBs: 0, corrupted PEBs: 0&lt;br /&gt;
[    3.144014] ubi0: user volume: 2, internal volumes: 1, max. volumes count: 128&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
ubi has an additional internal volume which is 16384−2108−12772 = 1504 blocks = 1.47MB&amp;lt;br&amp;gt;&lt;br /&gt;
avm_userdata (mtdblock8) is mounted via ubifs as internal storage:&lt;br /&gt;
&lt;br /&gt;
 /dev/ubi0_1 /var/media/ftp ubifs rw,sync,noexec,relatime 0 0&lt;br /&gt;
&lt;br /&gt;
'''7530ax: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
While other ARM models use [[tz_update]] for the [[TrustZone]] code the 7530ax stores it in the FIT:&lt;br /&gt;
&lt;br /&gt;
Stored names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
10800000-1082ef13   192275 brcma9TZ_HW256_kernel&lt;br /&gt;
10000000-10000257      599 brcma9TZ_HW256_flat_dt_0&lt;br /&gt;
c0008000-c0294542  2671938 brcma9_HW256_kernel&lt;br /&gt;
c07ab000-c07abee7     3815 brcma9_HW256_flat_dt_1&lt;br /&gt;
c07ab000-c07abee9     3817 brcma9_HW256_flat_dt_0&lt;br /&gt;
19c00000-1ba62000 31858688 brcma9_HW256_squashFS_filesystem&lt;br /&gt;
19c00000-1bb00000 31858688 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
10800000-1082ef13   192275 kernel2.image&lt;br /&gt;
10000000-10000257      599 flatdt2_0.image&lt;br /&gt;
c0008000-c0294542  2671938 kernel.image&lt;br /&gt;
c07ab000-c07abee7     3815 flatdt_1.image&lt;br /&gt;
c07ab000-c07abee9     3817 flatdt_0.image&lt;br /&gt;
19c00000-1ba62000 31858688 filesystem.image&lt;br /&gt;
19c00000-1bb00000 31858688 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7530ax_structure.txt 7530ax_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7530ax_hexdump.txt 7530ax_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0xc07ab000-0xc0008000 = 0x7A3000 = 8007680 bytes = ca. 7.64 MB&lt;br /&gt;
* filesys: no limit besides fitsize&lt;br /&gt;
* fitsize: 50MB&lt;br /&gt;
&lt;br /&gt;
'''7530ax: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in 2 FIT-Images:&lt;br /&gt;
&lt;br /&gt;
 env: firstfreeaddress 0x1CE00000      =&amp;gt;   0x1CE00000 − 0x19c00000 = 0x3200000 = 50MB = max fit0/fit1 partition size&lt;br /&gt;
 &lt;br /&gt;
 0211fb80  hunk 3 #95 [4] - load = 0x19c00000&lt;br /&gt;
 0211fb90  hunk 3 #117 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:'''31858688'''@0x0(rootfs_ram)'&lt;br /&gt;
 &lt;br /&gt;
 021229e4  hunk 3 #95 [4] - load = 0x19c00000&lt;br /&gt;
 021229f4  hunk 3 #117 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:'''31870976'''@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
The difference between the loadaddr and hex start addr in kernel args to the [[firstfreeaddress]] in env is exactly the 50MB max filesysten size.&amp;lt;br&amp;gt;&lt;br /&gt;
This means startaddr and loadaddr remain static, endaddr must change, padded to 0x100000 / 1MB boundaries. The decimal size at the end of kernel args must change too, unpadded.&lt;br /&gt;
&lt;br /&gt;
From 3 supportdata bootlogs:&lt;br /&gt;
&lt;br /&gt;
 [    0.000000] Kernel command line: slub_debug=FLZP  mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:'''31858688'''@0x0(rootfs_ram) console=ttyAMA0 earlyprintk debug irqaffinity=0 ethaddr=74:42:7F:* mtdparts=brcmnand.0:50M@0xB00000(fit0),2M@0x100000(urlader),8M@0x300000(nand-tffs),50M@0x3D00000(fit1),1M@0x0(nvram),16M@0x6F00000(ubi)  audit=1 pci=pcie_bus_safe&lt;br /&gt;
 [    0.000000] Kernel command line: slub_debug=FL    mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:'''32210944'''@0x0(rootfs_ram) console=ttyAMA0 earlyprintk debug irqaffinity=0 ethaddr=2C:91:AB:* mtdparts=brcmnand.0:50M@0xB00000(fit0),2M@0x100000(urlader),8M@0x300000(nand-tffs),50M@0x3D00000(fit1),1M@0x0(nvram),16M@0x6F00000(ubi)  audit=1 pci=pcie_bus_safe&lt;br /&gt;
 [    0.000000] Kernel command line: slub_debug=FL  mtdram=ram-filesystem,0x19c00000,0x1bb00000 mtdparts_ext=ram-filesystem:'''32489472'''@0x0(rootfs_ram) console=ttyAMA0 earlyprintk debug irqaffinity=0 ethaddr=1C:ED:6F:* mtdparts=brcmnand.0:50M@0xB00000(fit0),2M@0x100000(urlader),8M@0x300000(nand-tffs),50M@0x3D00000(fit1),1M@0x0(nvram),16M@0x6F00000(ubi)  audit=1 pci=pcie_bus_safe&lt;br /&gt;
&lt;br /&gt;
'''7530ax: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7530ax_recdump.txt 7530ax_recdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
 env: memsize 0x20000000     =&amp;gt;   0x20000000 - 34733863 = 0x1DEE00D9&lt;br /&gt;
 [[fit-image]]: 34733863 = 0x211FF27&lt;br /&gt;
 &lt;br /&gt;
 SETENV memsize 0x1dee0000&lt;br /&gt;
 SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1=0x1dee0000,0x20000000 mtdparts_ext=update-image.0:0x2120000@0x0(fit-image)&amp;quot;&lt;br /&gt;
 TYPE I&lt;br /&gt;
 MEDIA SDRAM&lt;br /&gt;
 P@SW&lt;br /&gt;
 STOR 0x1dee0000 0x20000000&lt;br /&gt;
&lt;br /&gt;
The 7530ax RAM is located at 0x00000000 to 0x20000000.&lt;br /&gt;
&lt;br /&gt;
* '''The 7530ax flashing method research is finished, see the [[#EVA-Upload|EVA-Upload]] section below.'''&lt;br /&gt;
* '''The 7530ax was successfully freetzed, but with a nonstandard busybox, see [https://github.com/Freetz-NG/freetz-ng/issues/483 this github issue].'''&lt;br /&gt;
&lt;br /&gt;
=== 5530 ===&lt;br /&gt;
&lt;br /&gt;
'''5530: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x6043F420&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=128MB&lt;br /&gt;
linux_fs_start    0&lt;br /&gt;
memsize	0x40000000&lt;br /&gt;
...&lt;br /&gt;
mtd0	0x0,0x0&lt;br /&gt;
mtd1	0x980000,0x3B80000 = 50MB = fit0/fit1&lt;br /&gt;
mtd2	0x0,0x180000 = 1.5MB = urlader&lt;br /&gt;
mtd3	0x180000,0x980000 = 8MB = nand-tffs&lt;br /&gt;
mtd4	0x3B80000,0x6D80000 = 50MB = fit1/fit0&lt;br /&gt;
mtd5	0x6D80000,0x8000000 = 18.5MB = ubi&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The 128MB NAND is splitted into 50+50MB fit + 1.5MB urlader + 8MB nand-tffs + 18.5MB ubi = 128MB.&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
There's no mtd device listing in supportdata so we take the bootlog:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
[    7.523648] Creating 5 MTD partitions on &amp;quot;nand.0&amp;quot;:&lt;br /&gt;
[    7.528426] 0x000000980000-0x000003b80000 : &amp;quot;fit0&amp;quot;&lt;br /&gt;
[    7.535728] 0x000000000000-0x000000180000 : &amp;quot;urlader&amp;quot;&lt;br /&gt;
[    7.541332] 0x000000180000-0x000000980000 : &amp;quot;nand-tffs&amp;quot;&lt;br /&gt;
[    7.547264] 0x000003b80000-0x000006d80000 : &amp;quot;fit1&amp;quot;&lt;br /&gt;
[    7.552870] 0x000006d80000-0x000008000000 : &amp;quot;ubi&amp;quot;&lt;br /&gt;
...&lt;br /&gt;
[   12.074234] ubi0: attached mtd4 (name &amp;quot;ubi&amp;quot;, size 18 MiB)&lt;br /&gt;
[   12.078226] ubi0: PEB size: 131072 bytes (128 KiB), LEB size: 126976 bytes&lt;br /&gt;
[   12.085046] ubi0: min./max. I/O unit sizes: 2048/2048, sub-page size 2048&lt;br /&gt;
[   12.091811] ubi0: VID header offset: 2048 (aligned 2048), data offset: 4096&lt;br /&gt;
[   12.098755] ubi0: good PEBs: 148, bad PEBs: 0, corrupted PEBs: 0&lt;br /&gt;
[   12.104746] ubi0: user volume: 0, internal volumes: 1, max. volumes count: 128&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''5530: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names: '''Note that both ramdisks are [[gzip]] compressed [[cpio]] archives.'''&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
88000000-88122c69  1191017 prxB_HW0257_kernel     # entryaddr = 0x88298f10&lt;br /&gt;
884e2000-884e2444     1092 prxB_HW0257_flat_dt_0&lt;br /&gt;
8b000000-8b19f361  1700705 prxB_HW0257_ramdisk&lt;br /&gt;
70000000-703216dc  3282652 prxI_HW257_kernel      # entryaddr = 0x7077a400&lt;br /&gt;
70fe4000-70fe5eed     7917 prxI_HW257_flat_dt_0_aon&lt;br /&gt;
70fe4000-70fe5ecc     7884 prxI_HW257_flat_dt_0_pon&lt;br /&gt;
90000000-921d0c2d 35458093 prxI_HW257_ramdisk&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names: '''Note that both filesystems are [[gzip]] compressed [[cpio]] archives.'''&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
88000000-88122c69  1191017 kernel2.image&lt;br /&gt;
884e2000-884e2444     1092 flatdt2_0.image&lt;br /&gt;
8b000000-8b19f361  1700705 filesystem2.image&lt;br /&gt;
70000000-703216dc  3282652 kernel.image&lt;br /&gt;
70fe4000-70fe5eed     7917 flatdt_0_aon.image&lt;br /&gt;
70fe4000-70fe5ecc     7884 flatdt_0_pon.image&lt;br /&gt;
90000000-921d0c2d 35458093 filesystem.image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5530_structure.txt 5530_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5530_hexdump.txt 5530_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* '''Both PRX kernels have an entry address which does not equal the load address!'''&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0x70fe4000-0x70000000 = 0xfe4000 = 16662528 bytes = ca. 15.89 MB&lt;br /&gt;
* filesys: no limit besides fitsize&lt;br /&gt;
* fitsize: 50MB&lt;br /&gt;
&lt;br /&gt;
'''5530: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in FIT-Image:&lt;br /&gt;
&lt;br /&gt;
* There are no embedded kernel-args in 5530 fit.&lt;br /&gt;
&lt;br /&gt;
From supportdata bootlog:&lt;br /&gt;
&lt;br /&gt;
* There is no Kernel command line in 5530 bootlog.&lt;br /&gt;
&lt;br /&gt;
'''5530: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5530_recdump.txt 5530_recdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
 env: memsize 0x40000000&lt;br /&gt;
 &lt;br /&gt;
 SETENV memsize 0x3d470000&lt;br /&gt;
 SETENV SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1=0x5d470000,0x60000000 mtdparts_ext=update-image.0:0x2b90000@0x0(fit-image)&amp;quot;&lt;br /&gt;
 TYPE I&lt;br /&gt;
 MEDIA SDRAM&lt;br /&gt;
 P@SW&lt;br /&gt;
 STOR 0x5d470000 0x60000000&lt;br /&gt;
&lt;br /&gt;
The 5530 RAM is located at 0x20000000 to 0x60000000.&lt;br /&gt;
&lt;br /&gt;
* '''The 5530 flashing method research is finished, see the [[#EVA-Upload|EVA-Upload]] section below.'''&lt;br /&gt;
* '''The 5530 was experimentally freetzed, but that's still a big todo,  see [https://github.com/Freetz-NG/freetz-ng/discussions/495 this github issue].'''&lt;br /&gt;
&lt;br /&gt;
=== 6000 ===&lt;br /&gt;
&lt;br /&gt;
'''6000: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x50500000&lt;br /&gt;
flashsize nor_size=0MB sflash_size=0KB nand_size=0MB emmc_size=1888MB&lt;br /&gt;
linux_fs_start 0&lt;br /&gt;
memsize	0x40000000&lt;br /&gt;
...&lt;br /&gt;
mtd0	0x0,0x0&lt;br /&gt;
mtd1	0x3000000,0x8000000 = 80MB = fit0/1&lt;br /&gt;
mtd2	0x0,0x2000000 = 32MB = urlader - wtf&lt;br /&gt;
mtd3	0x2000000,0x3000000 = 16MB = nand-tffs&lt;br /&gt;
mtd4	0x8000000,0xD000000 = 80MB = fit1/0&lt;br /&gt;
mtd5	0xD000000,0x75FFBE00 = 1680MB (1679.98389MB) = not ubi!&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The 1888MB NAND is splitted into 80+80MB fit + 32MB urlader + 16MB nand-tffs + 1680MB not ubi = 1888MB.&amp;lt;br&amp;gt;&lt;br /&gt;
This layout looks pretty unusual, maybe it's from a developer box.&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
* There's no partition info in supportdata, neither in bootlog nor does a mtd device listing exist.&lt;br /&gt;
&lt;br /&gt;
'''6000: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41527046  3272774 qcaarmv8_HW253_kernel&lt;br /&gt;
41c30000-41c33cdd    15581 qcaarmv8_HW253_flat_dt_0&lt;br /&gt;
41c30000-41c33d0e    15630 qcaarmv8_HW253_flat_dt_2&lt;br /&gt;
43000000-44000000 16777216 qcaarmv8_HW253_squashFS_filesystem&lt;br /&gt;
43000000-44100000 16777216 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41527046  3272774 kernel.image&lt;br /&gt;
41c30000-41c33cdd    15581 flatdt_0.image&lt;br /&gt;
41c30000-41c33d0e    15630 flatdt_2.image&lt;br /&gt;
43000000-44000000 16777216 filesystem.image&lt;br /&gt;
43000000-44100000 16777216 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/6000_structure.txt 6000_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/6000_hexdump.txt 6000_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0x41c30000-0x41208000 = 0xA28000 = 10649600 bytes = ca. 10.16 MB&lt;br /&gt;
* filesys: no limit besides fitsize&lt;br /&gt;
* fitsize: 80MB&lt;br /&gt;
&lt;br /&gt;
'''6000: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in 2 FIT-Images:&lt;br /&gt;
&lt;br /&gt;
 env: firstfreeaddress 0x50500000      =&amp;gt;   0x50500000 - 0x43000000 = 0xD500000 = 213MB = hmmmm!?!&lt;br /&gt;
 &lt;br /&gt;
 01326f3c  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 01326f4c  hunk 3 #267 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,'''0x44100000''' mtdparts_ext=ram-filesystem:'''16777216'''@0x0(rootfs_ram)'&lt;br /&gt;
 &lt;br /&gt;
 0130fbf4  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 0130fc04  hunk 3 #267 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,'''0x44000000''' mtdparts_ext=ram-filesystem:'''16609280'''@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
From 2 supportdata bootlogs:&lt;br /&gt;
 [    0.000000]    Kernel command line: mtdram=ram-filesystem,0x43000000,'''0x44100000''' mtdparts_ext=ram-filesystem:'''16777216'''@0x0(rootfs_ram) block2mtd.block2mtd=/dev/mmcblk0p18,0x400000,nand-tffs  console=ttyMSM0,115200,n8 swiotlb=1 audit=1&lt;br /&gt;
 [    0.000000][0] Kernel command line: mtdram=ram-filesystem,0x43000000,'''0x44000000''' mtdparts_ext=ram-filesystem:'''16605184'''@0x0(rootfs_ram) block2mtd.block2mtd=/dev/mmcblk0p18,0x400000,nand-tffs  console=ttyMSM0,115200,n8 swiotlb=1 audit=1&lt;br /&gt;
&lt;br /&gt;
'''6000: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/6000_recdump.txt 6000_recdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
 env: memsize 0x40000000     =&amp;gt;   0x40000000 - 19988559 = 0x3ECEFFB1&lt;br /&gt;
 [[fit-image]]: 19988559 = 0x131004F&lt;br /&gt;
 &lt;br /&gt;
 SETENV memsize 0x3ece0000&lt;br /&gt;
 SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1=0x7ece0000,0x80000000 mtdparts_ext=update-image.0:0x1320000@0x0(fit-image)&amp;quot;&lt;br /&gt;
 TYPE I&lt;br /&gt;
 MEDIA SDRAM&lt;br /&gt;
 P@SW&lt;br /&gt;
 STOR 0x7ece0000 0x80000000&lt;br /&gt;
&lt;br /&gt;
The 6000 RAM is located at 0x40000000 to 0x80000000.&lt;br /&gt;
&lt;br /&gt;
* '''The 6000 flashing method research is finished, see the [[#EVA-Upload|EVA-Upload]] section below.'''&lt;br /&gt;
* '''The 6000 was successfully freetzed, see [https://github.com/Freetz-NG/freetz-ng/commit/b2fd9e3930d1cd46895bae72555e8c3b97f059ab this github commit].'''&lt;br /&gt;
&lt;br /&gt;
=== 4060 ===&lt;br /&gt;
&lt;br /&gt;
'''4060: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x50500000&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=0MB emmc_size=1888MB&lt;br /&gt;
linux_fs_start	1&lt;br /&gt;
memsize:  0x40000000&lt;br /&gt;
...&lt;br /&gt;
mtd0:  0x0,0x0&lt;br /&gt;
mtd1:  0x3000000,0x8000000 = 80MB = fit0/fit1&lt;br /&gt;
mtd2:  0x0,0x2000000 = 32MB = urlader&lt;br /&gt;
mtd3:  0x2000000,0x3000000 = 16MB = nand-tffs&lt;br /&gt;
mtd4:  0x8000000,0xD000000 = 80MB = fit1/fit0&lt;br /&gt;
mtd5:  0xD000000,0x75BFC000 = 1676MB (1675,984375) = data&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
major minor  #blocks  name&lt;br /&gt;
   1        0       4096 ram0 = 16 x 4MB RAM&lt;br /&gt;
                         ....&lt;br /&gt;
   1       15       4096 ram15&lt;br /&gt;
  31        0      26344 mtdblock0 = 25.7MB = rootfs_ram (ram-filesystem, squashfs)&lt;br /&gt;
  31        1      16384 mtdblock1 = 16MB = bootloader_ram ???&lt;br /&gt;
 179        0    1933312 mmcblk0 = 1888MB = gpt (full emmc)&lt;br /&gt;
 179        1        495 mmcblk0p1 = 495KB = alignto512&lt;br /&gt;
 179        2        512 mmcblk0p2 = 512KB = 0:SBL1&lt;br /&gt;
 179        3        256 mmcblk0p3 = 256KB = 0:BOOTCONFIG&lt;br /&gt;
 179        4        256 mmcblk0p4 = 256KB = 0:BOOTCONFIG1&lt;br /&gt;
 179        5       4096 mmcblk0p5 = 4MB = 0:QSEE&lt;br /&gt;
 179        6       4096 mmcblk0p6 = 4MB = 0:QSEE_1&lt;br /&gt;
 179        7        256 mmcblk0p7 = 256KB = 0:DEVCFG&lt;br /&gt;
 179        8        256 mmcblk0p8 = 256KB = 0:DEVCFG_1&lt;br /&gt;
 179        9        256 mmcblk0p9 = 256KB = 0:RPM&lt;br /&gt;
 179       10        256 mmcblk0p10 = 256KB = 0:RPM_1&lt;br /&gt;
 179       11        256 mmcblk0p11 = 256KB = 0:CDT&lt;br /&gt;
 179       12        256 mmcblk0p12 = 256KB = 0:CDT_1&lt;br /&gt;
 179       13        512 mmcblk0p13 = 512KB = 0:APPSBL&lt;br /&gt;
 179       14        512 mmcblk0p14 = 512KB = 0:APPSBL_1&lt;br /&gt;
 179       15        512 mmcblk0p15 = 512KB = 0:CONFIG&amp;quot;&lt;br /&gt;
 179       16        512 mmcblk0p16 = 512KB = 0:CONFIG&amp;quot;_1&lt;br /&gt;
 179       17      81920 mmcblk0p17 = 80MB = fit0 (fit-image)&lt;br /&gt;
 179       18      16384 mmcblk0p18 = 16MB = nand-tffs (tffs)&lt;br /&gt;
 179       19      81920 mmcblk0p19 = 80MB = fit1 (fit-image)&lt;br /&gt;
 179       20    1716208 mmcblk0p20 = 1676MB = data (ext4)&lt;br /&gt;
 179       32        512 mmcblk0rpmb&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''4060: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41538c85  3345541 qcaarmv8_HW261_kernel&lt;br /&gt;
41c66000-41c69f06    16134 qcaarmv8_HW261_flat_dt_1&lt;br /&gt;
41c66000-41c69f06    16134 qcaarmv8_HW261_flat_dt_0&lt;br /&gt;
41c66000-41c69ee3    16099 qcaarmv8_HW261_flat_dt_2&lt;br /&gt;
43000000-4497d000 26726400 qcaarmv8_HW261_squashFS_filesystem&lt;br /&gt;
43000000-44a00000 26726400 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41538c85  3345541 kernel.image&lt;br /&gt;
41c66000-41c69f06    16134 flatdt_1.image&lt;br /&gt;
41c66000-41c69f06    16134 flatdt_0.image&lt;br /&gt;
41c66000-41c69ee3    16099 flatdt_2.image&lt;br /&gt;
43000000-4497d000 26726400 filesystem.image&lt;br /&gt;
43000000-44a00000 26726400 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/4060_structure.txt 4060_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/4060_hexdump.txt 4060_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0x41c30000-0x41208000 = 0xA5E000 = 10870784 bytes = ca. 10.37 MB&lt;br /&gt;
* filesys: no limit besides fitsize&lt;br /&gt;
* fitsize: 80MB&lt;br /&gt;
&lt;br /&gt;
'''4060: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in 2 FIT-Images:&lt;br /&gt;
&lt;br /&gt;
 firstfreeaddress	0x50500000      =&amp;gt;   0x50500000 - 0x43000000 = 0xD500000 = 213MB = hmmmm!?!&lt;br /&gt;
 &lt;br /&gt;
 01cb9f6c  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 01cb9f7c  hunk 3 #267 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,0x44a00000 mtdparts_ext=ram-filesystem:'''26726400'''@0x0(rootfs_ram)'&lt;br /&gt;
 &lt;br /&gt;
 01cf7064  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 01cf7074  hunk 3 #267 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,0x44a00000 mtdparts_ext=ram-filesystem:'''26955776'''@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
From 2 supportdata bootlogs:&lt;br /&gt;
&lt;br /&gt;
 [    0.000000] Kernel command line: mtdram=ram-filesystem,0x43000000,0x44a00000 mtdparts_ext=ram-filesystem:'''26976256'''@0x0(rootfs_ram) block2mtd.block2mtd=/dev/mmcblk0p18,0x400000,nand-tffs  console=ttyMSM0,115200,n8 swiotlb=1 audit=1&lt;br /&gt;
 &lt;br /&gt;
 [    0.000000] Kernel command line: mtdram=ram-filesystem,0x43000000,0x44a00000 mtdparts_ext=ram-filesystem:'''26955776'''@0x0(rootfs_ram) block2mtd.block2mtd=/dev/mmcblk0p18,0x400000,nand-tffs  console=ttyMSM0,115200,n8 swiotlb=1 audit=1&lt;br /&gt;
&lt;br /&gt;
'''4060: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/4060_recdump.txt 4060_recdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
 firstfreeaddress	0x50500000&lt;br /&gt;
 memsize:  0x40000000&lt;br /&gt;
 &lt;br /&gt;
 SETENV memsize 0x3e300000&lt;br /&gt;
 SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1=0x7e300000,0x80000000 mtdparts_ext=update-image.0:0x1d00000@0x0(fit-image)&amp;quot;&lt;br /&gt;
 TYPE I&lt;br /&gt;
 MEDIA SDRAM&lt;br /&gt;
 P@SW&lt;br /&gt;
 STOR 0x7e300000 0x80000000&lt;br /&gt;
&lt;br /&gt;
The 4060 RAM is located at 0x40000000 to 0x80000000.&lt;br /&gt;
&lt;br /&gt;
* '''The 4060 flashing method research is finished, see the [[#EVA-Upload|EVA-Upload]] section below.'''&lt;br /&gt;
* '''The 4060 was successfully freetzed, see [https://github.com/Freetz-NG/freetz-ng/commit/1fdb3204fea8b1cdeabe4e291ac4bbd2f70a3a71 this github commit].'''&lt;br /&gt;
&lt;br /&gt;
=== 1200ax ===&lt;br /&gt;
&lt;br /&gt;
The 1200ax uses a nested [[fit-image]]. The outer image consists of SquashFS and Kernel binaries, the Kernel part (type &amp;quot;avm,fit&amp;quot;) is not checksummed and is an inner FIT image, containing the real Kernel and Flat Device-Tree binaries. Unless it has to be altered it could be treated as a black box kernel.image.&lt;br /&gt;
&lt;br /&gt;
'''1200ax: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x4B000000&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=128MB&lt;br /&gt;
linux_fs_start	1&lt;br /&gt;
memsize	0x10000000&lt;br /&gt;
---&lt;br /&gt;
mtd0	0x0,0x1C00000 = 28MB = filesystem&lt;br /&gt;
mtd1	0xD40000,0x1540000 = 8MB = fit0&lt;br /&gt;
mtd2	0x0,0x540000 = 5.25MB = urlader&lt;br /&gt;
mtd3	0x540000,0xD40000 = 8MB = nand-tffs&lt;br /&gt;
mtd4	0x1540000,0x1D40000 = 8MB = fit1&lt;br /&gt;
mtd5	0x1D40000,0x8000000 = 98,75MB = ubi&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The 128MB NAND is splitted into 8+8MB fit + 5.25MB urlader + 8MB nand-tffs + 98,75MB ubi = 128MB.&amp;lt;br&amp;gt;&lt;br /&gt;
'''The fit partitions are obviously for the inner FIT (ca. 3.5MB), the filesystem is stored in ubi.'''&amp;lt;br&amp;gt;&lt;br /&gt;
'''Do not try the PUT mtd1 method with the outer FIT image, it may brick your device!'''&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
There's no mtd device listing in supportdata but this could be constructed from the bootlog:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
mtd0    fit0&lt;br /&gt;
mtd1    urlader&lt;br /&gt;
mtd2    nand-tffs&lt;br /&gt;
mtd3    fit1&lt;br /&gt;
mtd4    ubi&lt;br /&gt;
mtd5    - reserved-filesystem&lt;br /&gt;
mtd6    - filesystem&lt;br /&gt;
mtd7    - config&lt;br /&gt;
mtd8    - avm_update&lt;br /&gt;
&lt;br /&gt;
mtd5-9 may be wrong since the ubi contains one internal volume and may shift all by 1;&lt;br /&gt;
&lt;br /&gt;
[    4.106334][0] ubi0: attached mtd4 (name &amp;quot;ubi&amp;quot;, size 98 MiB)&lt;br /&gt;
[    4.106362][0] ubi0: PEB size: 131072 bytes (128 KiB), LEB size: 126976 bytes&lt;br /&gt;
[    4.111102][0] ubi0: min./max. I/O unit sizes: 2048/2048, sub-page size 2048&lt;br /&gt;
[    4.118106][0] ubi0: VID header offset: 2048 (aligned 2048), data offset: 4096&lt;br /&gt;
[    4.125200][0] ubi0: good PEBs: 790, bad PEBs: 0, corrupted PEBs: 0&lt;br /&gt;
[    4.132248][0] ubi0: user volume: 4, internal volumes: 1, max. volumes count: 128&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''1200ax: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
outer image:&lt;br /&gt;
41208000-4157010f  3571983 maple_HW268_kernel&lt;br /&gt;
43000000-441de000 18735104 maple_HW268_squashFS_filesystem&lt;br /&gt;
43000000-44200000 18735104 * kernel-args *&lt;br /&gt;
&lt;br /&gt;
inner image:&lt;br /&gt;
found 3571983 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156cda3  3558819 maple_HW268_kernel&lt;br /&gt;
41ed3000-41ed5e73    11891 maple_HW268_flat_dt_0&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
outer image:&lt;br /&gt;
41208000-4157010f  3571983 kernel.image&lt;br /&gt;
43000000-441de000 18735104 filesystem.image&lt;br /&gt;
43000000-44200000 18735104 * kernel-args *&lt;br /&gt;
&lt;br /&gt;
inner image:&lt;br /&gt;
found 3571983 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156cda3  3558819 kernel.image&lt;br /&gt;
41ed3000-41ed5e73    11891 flatdt_0.image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_outer_structure.txt 1200ax_outer_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_outer_hexdump.txt 1200ax_outer_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_inner_structure.txt 1200ax_inner_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_inner_hexdump.txt 1200ax_inner_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0x41ed3000-0x41208000 = 0xCCB000 = 13414400 bytes = ca. 12.79 MB - theory&lt;br /&gt;
* inner fit: 8MB&lt;br /&gt;
* filesys: 28MB&lt;br /&gt;
* fitsize: no limit besides the above&lt;br /&gt;
&lt;br /&gt;
'''1200ax: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in FIT-Image:&lt;br /&gt;
&lt;br /&gt;
 0154634c  hunk 3 #95 [4] - loadaddr = 0x43000000&lt;br /&gt;
 0154635c  hunk 3 #115 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,0x44200000 mtdparts_ext=ram-filesystem:18735104@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
From supportdata bootlog:&lt;br /&gt;
&lt;br /&gt;
 [    0.000000][0] Kernel command line:  swiotlb=1 slub_debug=&lt;br /&gt;
&lt;br /&gt;
'''1200ax: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/1200ax_recdump.txt 1200ax_recdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
&lt;br /&gt;
 env: firstfreeaddress	0x4B000000&lt;br /&gt;
 env: memsize	0x10000000&lt;br /&gt;
&lt;br /&gt;
 SETENV memsize 0xeb60000&lt;br /&gt;
 SETENV kernel_args_tmp &amp;quot;avm_fwupdate mtdram1=0x4eb60000,0x50000000 mtdparts_ext=update-image.0:0x14a0000@0x0(fit-image)&amp;quot;&lt;br /&gt;
 TYPE I&lt;br /&gt;
 MEDIA SDRAM&lt;br /&gt;
 P@SW&lt;br /&gt;
 STOR 0x4eb60000 0x50000000&lt;br /&gt;
&lt;br /&gt;
The 1200ax RAM is located at 0x40000000 to 0x50000000.&lt;br /&gt;
&lt;br /&gt;
* '''The 1200ax flashing method research is finished, see the [[#EVA-Upload|EVA-Upload]] section below.'''&lt;br /&gt;
* '''The 1200ax was successfully freetzed, see [https://github.com/freetz-ng/freetz-ng/commit/a47cce927 this github commit].'''&lt;br /&gt;
&lt;br /&gt;
=== 7510 ===&lt;br /&gt;
&lt;br /&gt;
The 7510 uses a nested [[fit-image]]. The outer image consists of SquashFS and Kernel binaries, the Kernel part (type &amp;quot;avm,fit&amp;quot;) is not checksummed and is an inner FIT image, containing the real Kernel and Flat Device-Tree binaries. Unless it has to be altered it could be treated as a black box kernel.image.&lt;br /&gt;
&lt;br /&gt;
'''7510: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x4B000000&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=128MB&lt;br /&gt;
linux_fs_start	0&lt;br /&gt;
memsize	0x20000000&lt;br /&gt;
...&lt;br /&gt;
mtd0	0x0,0x2A00000 = 42MB = filesystem&lt;br /&gt;
mtd1	0xD40000,0x1540000 = 8MB = fit0&lt;br /&gt;
mtd2	0x0,0x540000 = 5.25MB = urlader&lt;br /&gt;
mtd3	0x540000,0xD40000 = 8MB = nand-tffs&lt;br /&gt;
mtd4	0x1540000,0x1D40000 = 8MB = fit1&lt;br /&gt;
mtd5	0x1D40000,0x8000000 = 98.75MB = ubi&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
The 128MB NAND is splitted into 8+8MB fit + 5.25MB urlader + 8MB nand-tffs + 98,75MB ubi = 128MB.&amp;lt;br&amp;gt;&lt;br /&gt;
'''The fit partitions are obviously for the inner FIT (ca. 3.5MB), the filesystem is stored in ubi.'''&amp;lt;br&amp;gt;&lt;br /&gt;
'''Do not try the PUT mtd1 method with the outer FIT image, it may brick your device!'''&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
major minor  #blocks  name&lt;br /&gt;
   1        0       4096 ram0 = 16 x 4MB RAM&lt;br /&gt;
                         ....&lt;br /&gt;
   1       15       4096 ram15&lt;br /&gt;
  31        0       8192 mtdblock0 = 8MB = fit0&lt;br /&gt;
  31        1       5376 mtdblock1 = 5.25MB = urlader&lt;br /&gt;
  31        2       8192 mtdblock2 = 8MB = nand-tffs&lt;br /&gt;
  31        3       8192 mtdblock3 = 8MB = fit1&lt;br /&gt;
  31        4     101120 mtdblock4 = 98.75MB = ubi&lt;br /&gt;
  31        5      43028 mtdblock5 = 42MB = filesystem&lt;br /&gt;
  31        6      43028 mtdblock6 = 42MB = reserved-filesystem&lt;br /&gt;
  31        7       2108 mtdblock7 = 2.06MB = config&lt;br /&gt;
  31        8       4340 mtdblock8 = 4.24MB = nand-filesystem&lt;br /&gt;
&lt;br /&gt;
ubi has an internal volume which is 101120−43028−43028−2108−4340 = 8616 blocks = 8.41MB&lt;br /&gt;
&lt;br /&gt;
[    6.302564][0] ubi0: attached mtd4 (name &amp;quot;ubi&amp;quot;, size 98 MiB)&lt;br /&gt;
[    6.302591][0] ubi0: PEB size: 131072 bytes (128 KiB), LEB size: 126976 bytes&lt;br /&gt;
[    6.307283][0] ubi0: min./max. I/O unit sizes: 2048/2048, sub-page size 2048&lt;br /&gt;
[    6.314363][0] ubi0: VID header offset: 2048 (aligned 2048), data offset: 4096&lt;br /&gt;
[    6.321452][0] ubi0: good PEBs: 790, bad PEBs: 0, corrupted PEBs: 0&lt;br /&gt;
[    6.328483][0] ubi0: user volume: 4, internal volumes: 1, max. volumes count: 128&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''7510: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
outer image:&lt;br /&gt;
41208000-415721f7  3580407 maple_HW271_kernel&lt;br /&gt;
43000000-44b4d000 28626944 maple_HW271_squashFS_filesystem&lt;br /&gt;
43000000-44c00000 28626944 * kernel-args *&lt;br /&gt;
&lt;br /&gt;
inner image:&lt;br /&gt;
found 3580407 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156b8d7  3553495 maple_HW271_kernel&lt;br /&gt;
41ed5000-41ed8166    12646 maple_HW271_flat_dt_2&lt;br /&gt;
41ed5000-41ed8175    12661 maple_HW271_flat_dt_0&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
outer image:&lt;br /&gt;
41208000-415721f7  3580407 kernel.image&lt;br /&gt;
43000000-44b4d000 28626944 filesystem.image&lt;br /&gt;
43000000-44c00000 28626944 * kernel-args *&lt;br /&gt;
&lt;br /&gt;
inner image:&lt;br /&gt;
found 3580407 bytes inner fit-image at offset 0x00000138 (312)&lt;br /&gt;
41208000-4156b8d7  3553495 kernel.image&lt;br /&gt;
41ed5000-41ed8166    12646 flatdt_2.image&lt;br /&gt;
41ed5000-41ed8175    12661 flatdt_0.image&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_outer_structure.txt 7510_outer_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_outer_hexdump.txt 7510_outer_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_inner_structure.txt 7510_inner_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/7510_inner_hexdump.txt 7510_inner_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
Size limits:&lt;br /&gt;
* kernel: 0x41ed5000-0x41208000 = 0xCCD000 = 13422592 bytes = ca. 12.80 MB - theory&lt;br /&gt;
* inner fit: 8MB&lt;br /&gt;
* filesys: 42MB&lt;br /&gt;
* fitsize: no limit besides the above&lt;br /&gt;
&lt;br /&gt;
'''7510: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in outer FIT-Image (kernel-args are always args of the squashfs):&lt;br /&gt;
&lt;br /&gt;
 01eb7434  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 01eb7444  hunk 3 #115 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,0x44c00000 mtdparts_ext=ram-filesystem:28626944@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
From supportdata bootlog:&lt;br /&gt;
&lt;br /&gt;
 [    0.000000][0] Kernel command line:  swiotlb=1 slub_debug=&lt;br /&gt;
&lt;br /&gt;
'''7510: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* TODO: There is no recovery dump yet&lt;br /&gt;
&lt;br /&gt;
Strings from the recovery:&lt;br /&gt;
&lt;br /&gt;
 SETENV memsize 0x%x&lt;br /&gt;
 SETENV kernel_args_tmp mtdram%u=0x%x,0x%x   =&amp;gt;  filesystem + kernel image ram upload&lt;br /&gt;
 avm_fwupdate   =&amp;gt;  %s for the following:&lt;br /&gt;
 SETENV kernel_args_tmp &amp;quot;%smtdram1=0x%x,0x%x mtdparts_ext=update-image.0:0x%x@0x0(fit-image)&amp;quot;  =&amp;gt;  fit-image ram upload&lt;br /&gt;
&lt;br /&gt;
=== 5590 ===&lt;br /&gt;
&lt;br /&gt;
'''5590: Partition layout'''&lt;br /&gt;
&lt;br /&gt;
[[Bootloader-Environment]]:&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
firstfreeaddress	0x50500000&lt;br /&gt;
flashsize	nor_size=0MB sflash_size=0KB nand_size=0MB emmc_size=1888MB&lt;br /&gt;
linux_fs_start    1&lt;br /&gt;
memsize	0x40000000&lt;br /&gt;
...&lt;br /&gt;
mtd0	0x0,0x0&lt;br /&gt;
mtd1	0x3000000,0x8000000 = 80MB = fit0/fit1&lt;br /&gt;
mtd2	0x0,0x2000000 = 32MB = urlader?&lt;br /&gt;
mtd3	0x2000000,0x3000000 = 16MB = nand-tffs?&lt;br /&gt;
mtd4	0x8000000,0xD000000 = 80MB = fit1/fit0&lt;br /&gt;
mtd5	0xD000000,0x75BFC000 = 1676MB = ubi?&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
[[Linux-Partitions]]:&lt;br /&gt;
&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
major minor  #blocks  name&lt;br /&gt;
   1        0       4096 ram0 = 16 x 4MB RAM&lt;br /&gt;
                         ....&lt;br /&gt;
   1       15       4096 ram15&lt;br /&gt;
  31        0      27400 mtdblock0 = 26.8MB = rootfs_ram (ram-filesystem, squashfs)&lt;br /&gt;
  31        1      16384 mtdblock1 = 16MB = bootloader_ram ???&lt;br /&gt;
 179        0    1933312 mmcblk0 = 1888MB = gpt (full emmc)&lt;br /&gt;
 179        1        495 mmcblk0p1 = 495KB = alignto512&lt;br /&gt;
 179        2        512 mmcblk0p2 = 512KB = 0:SBL1&lt;br /&gt;
 179        3        256 mmcblk0p3 = 256KB = 0:BOOTCONFIG&lt;br /&gt;
 179        4        256 mmcblk0p4 = 256KB = 0:BOOTCONFIG1&lt;br /&gt;
 179        5       4096 mmcblk0p5 = 4MB = 0:QSEE&lt;br /&gt;
 179        6       4096 mmcblk0p6 = 4MB = 0:QSEE_1&lt;br /&gt;
 179        7        256 mmcblk0p7 = 256KB = 0:DEVCFG&lt;br /&gt;
 179        8        256 mmcblk0p8 = 256KB = 0:DEVCFG_1&lt;br /&gt;
 179        9        256 mmcblk0p9 = 256KB = 0:RPM&lt;br /&gt;
 179       10        256 mmcblk0p10 = 256KB = 0:RPM_1&lt;br /&gt;
 179       11        256 mmcblk0p11 = 256KB = 0:CDT&lt;br /&gt;
 179       12        256 mmcblk0p12 = 256KB = 0:CDT_1&lt;br /&gt;
 179       13        512 mmcblk0p13 = 512KB = 0:APPSBL&lt;br /&gt;
 179       14        512 mmcblk0p14 = 512KB = 0:APPSBL_1&lt;br /&gt;
 179       15        512 mmcblk0p15 = 512KB = 0:CONFIG&amp;quot;&lt;br /&gt;
 179       16        512 mmcblk0p16 = 512KB = 0:CONFIG&amp;quot;_1&lt;br /&gt;
 179       17      81920 mmcblk0p17 = 80MB = fit0 (fit-image)&lt;br /&gt;
 179       18      16384 mmcblk0p18 = 16MB = nand-tffs (tffs)&lt;br /&gt;
 179       19      81920 mmcblk0p19 = 80MB = fit1 (fit-image)&lt;br /&gt;
 179       20    1716208 mmcblk0p20 = 1676MB = data (ext4)&lt;br /&gt;
 179       32        512 mmcblk0rpmb&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
&lt;br /&gt;
'''5590: FIT-Image listings'''&lt;br /&gt;
&lt;br /&gt;
Stored names:  '''Note that prxB_HW0273_ramdisk is a [[gzip]] compressed [[cpio]] archive.'''&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41543a43  3390019 qcaarmv8_HW272_kernel&lt;br /&gt;
41cd1000-41cd4f88    16264 qcaarmv8_HW272_flat_dt_0&lt;br /&gt;
43000000-44ac1000 28053504 qcaarmv8_HW272_squashFS_filesystem&lt;br /&gt;
43000000-44b00000 28053504 * kernel-args *&lt;br /&gt;
88000000-881230df  1192159 prxB_HW0273_kernel     # entryaddr = 0x88299590&lt;br /&gt;
884f2000-884f245e     1118 prxB_HW0273_flat_dt_0&lt;br /&gt;
8b000000-8b0f2667   992871 prxB_HW0273_ramdisk&lt;br /&gt;
70000000-703304dc  3343580 prxI_HW273_kernel      # entryaddr = 0x707a3c00&lt;br /&gt;
70fac000-70fadbda     7130 prxI_HW273_flat_dt_0_pon&lt;br /&gt;
70fac000-70fadbd4     7124 prxI_HW273_flat_dt_0_aon&lt;br /&gt;
73000000-7378d000  7917568 prxI_HW273_squashFS_filesystem&lt;br /&gt;
33000000-33800000  7917568 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Freetz names:  '''Note that filesystem3 is a [[gzip]] compressed [[cpio]] archive.'''&lt;br /&gt;
&amp;lt;pre&amp;gt;&lt;br /&gt;
41208000-41543a43  3390019 kernel.image&lt;br /&gt;
41cd1000-41cd4f88    16264 flatdt_0.image&lt;br /&gt;
43000000-44ac1000 28053504 filesystem.image&lt;br /&gt;
43000000-44b00000 28053504 * kernel-args *&lt;br /&gt;
88000000-881230df  1192159 kernel3.image&lt;br /&gt;
884f2000-884f245e     1118 flatdt3_0.image&lt;br /&gt;
8b000000-8b0f2667   992871 filesystem3.image&lt;br /&gt;
70000000-703304dc  3343580 kernel2.image&lt;br /&gt;
70fac000-70fadbda     7130 flatdt2_0_pon.image&lt;br /&gt;
70fac000-70fadbd4     7124 flatdt2_0_aon.image&lt;br /&gt;
73000000-7378d000  7917568 filesystem2.image&lt;br /&gt;
33000000-33800000  7917568 * kernel-args *&lt;br /&gt;
&amp;lt;/pre&amp;gt;&lt;br /&gt;
Structure:&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5590_structure.txt 5590_structure.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* See: &amp;lt;span class=&amp;quot;plainlinks pops&amp;quot;&amp;gt;'''[https://boxmatrix.info/hosted/hippie2000/5590_hexdump.txt 5590_hexdump.txt]'''&amp;lt;/span&amp;gt;&lt;br /&gt;
* '''Both PRX kernels have an entry address which does not equal the load address!'''&lt;br /&gt;
Size limits:&lt;br /&gt;
* ARM kernel: 0x41cd1000-0x41208000 = 0xAC9000 = 11309056 bytes = ca. 10.79 MB&lt;br /&gt;
* PRX kernel: 0x70fac000-0x70000000 = 0xFAC000 = 16433152 vytes = ca. 15.67 MB&lt;br /&gt;
* fitsize: 80MB&lt;br /&gt;
&lt;br /&gt;
'''5590: Kernel-args'''&lt;br /&gt;
&lt;br /&gt;
Embedded in FIT-Image for the Hawkeye SoC:&lt;br /&gt;
&lt;br /&gt;
 01e00de4  hunk 3 #95 [4] - load = 0x43000000&lt;br /&gt;
 01e00df4  hunk 3 #267 [97] - avm,kernel-args = 'mtdram=ram-filesystem,0x43000000,0x44b00000 mtdparts_ext=ram-filesystem:28053504@0x0(rootfs_ram)'&lt;br /&gt;
&lt;br /&gt;
Embedded in FIT-Image for the PRX SoC:&lt;br /&gt;
&lt;br /&gt;
 02ad7e98  hunk 3 #95 [4] - load = 0x73000000&lt;br /&gt;
 02ad7ea8  hunk 3 #267 [40] - avm,kernel-args = 'mtdram=rootfs_ram,0x33000000,0x33800000'&lt;br /&gt;
&lt;br /&gt;
From supportdata bootlog:&lt;br /&gt;
&lt;br /&gt;
 [    0.000000][0] Kernel command line: mtdram=ram-filesystem,0x43000000,0x44b00000 mtdparts_ext=ram-filesystem:28057600@0x0(rootfs_ram) block2mtd.block2mtd=/dev/mmcblk0p18,0x400000,nand-tffs  console=ttyMSM0,115200,n8 swiotlb=1 audit=1 coherent_pool=2M vmalloc=400M&lt;br /&gt;
&lt;br /&gt;
'''5590: Recovery upload'''&lt;br /&gt;
&lt;br /&gt;
* TODO: There is no recovery dump yet&lt;br /&gt;
&lt;br /&gt;
Strings from the recovery:&lt;br /&gt;
&lt;br /&gt;
* TODO: There is no recovery yet&lt;br /&gt;
&lt;br /&gt;
=== FRITZ!OS ===&lt;br /&gt;
&lt;br /&gt;
Collecting files in [[FRITZ!OS]] which are only available in FIT models:&lt;br /&gt;
&lt;br /&gt;
* [[E03-flash_update]] using [[bootslotctl]]&lt;br /&gt;
* [[bootslotctl]] using [[libbootslotctl.so]] and [[libfdt.so]] and the tempfile [[bootedslot]].&lt;br /&gt;
* [[annexctl]] using [[libannexctl.so]]&lt;br /&gt;
* [[bbpd]] also  using [[libannexctl.so]]&lt;br /&gt;
* [[omcid]] also using [[libannexctl.so]] (fiber only) &lt;br /&gt;
&lt;br /&gt;
{{smw}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_HOMENET_NEWDEVICES&amp;diff=125917</id>
		<title>Property:NW IPC EVT HOMENET NEWDEVICES</title>
		<link rel="alternate" type="text/html" href="../w/index__qbadea94535bb.php"/>
		<updated>2022-06-15T14:49:53Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_HOMENET_NEWDEVICES''' is a network event informing about new devices in the [[LAN]].&lt;br /&gt;
&lt;br /&gt;
The semder of this event is [[libcmapi.so]] for [[ctlmgr]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[cloudmsgd]] which so far was not running in any [[Supportdata2]] probe so is missing in the {{r|Dependencies}}.&lt;br /&gt;
&lt;br /&gt;
{{json|4060|7.30}}&lt;br /&gt;
@NW_IPC_EVT_HOMENET_NEWDEVICES        : size  341, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
landevice_ipc {&lt;br /&gt;
name = &amp;quot;A20e&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;A6:89:B1:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;1 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360093;&lt;br /&gt;
} {&lt;br /&gt;
name = &amp;quot;Galaxy-S21-5G&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;96:EA:18:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;172 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360123;&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_HOMENET_NEWDEVICES&amp;diff=125916</id>
		<title>Property:NW IPC EVT HOMENET NEWDEVICES</title>
		<link rel="alternate" type="text/html" href="../w/index__qb98707646b56.php"/>
		<updated>2022-06-15T14:49:00Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_HOMENET_NEWDEVICES''' is a network event informing about new devices in the [[LAN]].&lt;br /&gt;
&lt;br /&gt;
The semder of this event is [[libcmapi.so]] for [[ctlmgr]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[cloudmsgd]] which was not running in any [[Supportdata2]] probe so is missing in the {{r|Dependencies}}.&lt;br /&gt;
&lt;br /&gt;
{{json|4060|7.30}}&lt;br /&gt;
@NW_IPC_EVT_HOMENET_NEWDEVICES        : size  341, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
landevice_ipc {&lt;br /&gt;
name = &amp;quot;A20e&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;A6:89:B1:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;1 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360093;&lt;br /&gt;
} {&lt;br /&gt;
name = &amp;quot;Galaxy-S21-5G&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;96:EA:18:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;172 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360123;&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_HOMENET_NEWDEVICES&amp;diff=125915</id>
		<title>Property:NW IPC EVT HOMENET NEWDEVICES</title>
		<link rel="alternate" type="text/html" href="../w/index__q836bddd24b55.php"/>
		<updated>2022-06-15T14:44:35Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_HOMENET_NEWDEVICES''' is a network event informing about new devices in the [[LAN]].&lt;br /&gt;
&lt;br /&gt;
{{json|4060|7.30}}&lt;br /&gt;
@NW_IPC_EVT_HOMENET_NEWDEVICES        : size  341, set by local ,&lt;br /&gt;
   DATA: &amp;lt;&amp;lt;!EOF!&lt;br /&gt;
landevice_ipc {&lt;br /&gt;
name = &amp;quot;A20e&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;A6:89:B1:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;1 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360093;&lt;br /&gt;
} {&lt;br /&gt;
name = &amp;quot;Galaxy-S21-5G&amp;quot;;&lt;br /&gt;
ip = &amp;quot;192.168.xx.xx&amp;quot;;&lt;br /&gt;
mac = &amp;quot;96:EA:18:xx:xx:xx&amp;quot;;&lt;br /&gt;
connection = &amp;quot;&amp;quot;;&lt;br /&gt;
speed = &amp;quot;172 Mbit/s&amp;quot;;&lt;br /&gt;
is_mesh_device = no;&lt;br /&gt;
timestamp = 360123;&lt;br /&gt;
}&lt;br /&gt;
&lt;br /&gt;
&lt;br /&gt;
// EOF&lt;br /&gt;
!EOF!&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_LOOP_PREVENTED&amp;diff=125914</id>
		<title>Property:NW IPC EVT LOOP PREVENTED</title>
		<link rel="alternate" type="text/html" href="../w/index__q479fc836c9f2.php"/>
		<updated>2022-06-15T13:31:40Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_LOOP_PREVENTED''' is a network event informing about a prevented [[Switching-Loop]].&amp;lt;br&amp;gt;&lt;br /&gt;
A switching loop occurs when there is more than one layer 2 path between two endpoints and can flood a network{{ref|https://en.wikipedia.org/wiki/Switching_loop|Wikipedia: Switching loop}}.&lt;br /&gt;
&lt;br /&gt;
The only listener of this event is [[multid]] and the sender is [[libmeshd.so]] for [[meshd]].&lt;br /&gt;
&lt;br /&gt;
[[libmeshd.so]] / [[meshd]] is the [[Mesh]] topology manager and manages a tree of nodes. Starting with fw 7.19 these nodes are&amp;lt;br&amp;gt;&lt;br /&gt;
managed by an internal [[LDAP]] manager (search the {{c|Symbols}} of [[libmeshd.so]] for {{c|LDAPManager}}) and can have filters each.&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[meshd]] ldap *}} functions in the {{c|Endpoints}} section of the [[meshd]] article.&lt;br /&gt;
&lt;br /&gt;
In fw 7.39 [[AVM]] added {{c|LoopContext}} functions to [[libmeshd.so]], one of which is sending this event for [[multid]].&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[multid]] loop *}} functions in the {{c|Endpoints}} section of the [[multid]] article.&lt;br /&gt;
&lt;br /&gt;
The {{r|JSON-Data}} below is empty since there is no fw 7.39 [[Supportdata2]] probe with a prevented network loop yet.&amp;lt;br&amp;gt;&lt;br /&gt;
It likely will have a [[JSON]] attachment with details about the applied loop prevention filter and the node it applies to.&lt;br /&gt;
&lt;br /&gt;
{{json|7530|7.39|5}}&lt;br /&gt;
@NW_IPC_EVT_LOOP_PREVENTED            : size    0, set by remote, local:multid&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_LOOP_PREVENTED&amp;diff=125913</id>
		<title>Property:NW IPC EVT LOOP PREVENTED</title>
		<link rel="alternate" type="text/html" href="../w/index__q916d25857565.php"/>
		<updated>2022-06-15T13:30:56Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_LOOP_PREVENTED''' is a network event informing about a prevented [[Switching-Loop]].&amp;lt;br&amp;gt;&lt;br /&gt;
A switching loop occurs when there is more than one layer 2 path between two endpoints and can flood a network{{ref|https://en.wikipedia.org/wiki/Switching_loop|Wikipedia: Switching loop}}.&lt;br /&gt;
&lt;br /&gt;
The only listener of this event is [[multid]] and the sender is [[libmeshd.so]] for [[meshd]].&lt;br /&gt;
&lt;br /&gt;
[[libmeshd.so]] / [[meshd]] is the [[Mesh]] topology manager and manages a tree of nodes. Starting with fw 7.19 these nodes are&amp;lt;br&amp;gt;&lt;br /&gt;
managed by an internal [[LDAP]] manager (search the {{c|Symbols}} of [[libmeshd.so]] for {{c|LDAPManager}}) and can have filters each.&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[meshd]] ldap *}} functions in the {{c|Endpoints}} section of the [[meshd]] article.&lt;br /&gt;
&lt;br /&gt;
In fw 7.39 [[AVM]] added {{c|LoopContext}} functions to [[libmeshd.so]], one of which is sending this event for [[multid]].&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[multid]] loop *}} functions in the {{c|Endpoints}} section of the [[multid]] article.&lt;br /&gt;
&lt;br /&gt;
The {{r|JSON-Data}} below is empty since there is no fw 7.39 [[Supportdata2]] probe with a prevented network loop yet.&amp;lt;br&amp;gt;&lt;br /&gt;
It likely will have a [[JSON]] attachment with details about the applied loop prevention filter and node in question.&lt;br /&gt;
&lt;br /&gt;
{{json|7530|7.39|5}}&lt;br /&gt;
@NW_IPC_EVT_LOOP_PREVENTED            : size    0, set by remote, local:multid&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:NW_IPC_EVT_LOOP_PREVENTED&amp;diff=125912</id>
		<title>Property:NW IPC EVT LOOP PREVENTED</title>
		<link rel="alternate" type="text/html" href="../w/index__q2df6f1143d84.php"/>
		<updated>2022-06-15T13:30:18Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''NW_IPC_EVT_LOOP_PREVENTED''' is a network event informing about a prevented [[Switching-Loop]].&amp;lt;br&amp;gt;&lt;br /&gt;
A switching loop occurs when there is more than one layer 2 path between two endpoints and can flood a network{{ref|https://en.wikipedia.org/wiki/Switching_loop|Wikipedia: Switching loop}}.&lt;br /&gt;
&lt;br /&gt;
The only listener of this event is [[multid]] and the sender is [[libmeshd.so]] for [[meshd]].&lt;br /&gt;
&lt;br /&gt;
[[libmeshd.so]] / [[meshd]] is the [[Mesh]] topology manager and manages a tree of nodes. Starting with fw 7.19 these nodes are&amp;lt;br&amp;gt;&lt;br /&gt;
managed by an internal [[LDAP]] manager (search the {{c|Symbols}} of [[libmeshd.so]] for {{c|LDAPManager}}) and can have filters each.&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[meshd]] ldap *}} functions in the {{c|Endpoints}} section of the [[meshd]] article.&lt;br /&gt;
&lt;br /&gt;
In fw 7.39 [[AVM]] added {{c|LoopContext}} functions to [[libmeshd.so]], one of which is sending this event for [[multid]].&amp;lt;br&amp;gt;&lt;br /&gt;
See also the {{c|[[aicmd]] [[multid]] loop *}} functions in the {{c|Endpoints}} section of the [[multid]] article.&lt;br /&gt;
&lt;br /&gt;
The {{r|JSON-Data}} below is empty since there is no fw 7.39 [[Supportdata2]] probe with a prevented network loop yet.&amp;lt;br&amp;gt;&lt;br /&gt;
It likely will have a [[JSON]] attachment with details about the applied loop prevention filter and node.&lt;br /&gt;
&lt;br /&gt;
{{json|7530|7.39|5}}&lt;br /&gt;
@NW_IPC_EVT_LOOP_PREVENTED            : size    0, set by remote, local:multid&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:docsisinfo_cm_log_event&amp;diff=125911</id>
		<title>Property:docsisinfo cm log event</title>
		<link rel="alternate" type="text/html" href="../w/index__q54a075484e62.php"/>
		<updated>2022-06-15T13:15:20Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''docsisinfo_cm_log_event''' is an [[Inter-CPU]] event for [[DOCSIS]] modem event logging.&lt;br /&gt;
&lt;br /&gt;
Unfortunately there is no sample data to explain this further.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[docsisinfod]] on the [[ARM]] CPU of [[Puma6]] and [[Puma7]] models.&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libcmapi.so]] for [[ctlmgr]] on the [[ATOM]] CPU.&lt;br /&gt;
&lt;br /&gt;
{{json|6490|7.29|5}}&lt;br /&gt;
@docsisinfo_cm_log_event              : size    0, set by remote, local:_anony2365-1229095999&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
This box has no sync since it is in [[IP-Client]] mode.&amp;lt;br&amp;gt;&lt;br /&gt;
{{help-docsis}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:docsisinfo_cm_log_event&amp;diff=125910</id>
		<title>Property:docsisinfo cm log event</title>
		<link rel="alternate" type="text/html" href="../w/index__qed3d7ff14f1a.php"/>
		<updated>2022-06-15T13:14:36Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''docsisinfo_cm_log_event''' is an [[Inter-CPU]] event for [[DOCSIS]] modem event logging.&lt;br /&gt;
&lt;br /&gt;
Unfortunately there is no sample data to explain this further.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[docsisinfod]] on the [[ARM]] CPU of [[Puma6]] and [[Puma7]] models.&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libcmapi.so]] for [[ctlmgr]] on the [[ATOM]] CPU.&lt;br /&gt;
&lt;br /&gt;
{{json|6490|7.29|5}}&lt;br /&gt;
@docsisinfo_cm_log_event              : size    0, set by remote, remote:&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
This box has no sync since it is in [[IP-Client]] mode.&amp;lt;br&amp;gt;&lt;br /&gt;
{{help-docsis}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:AVM_DSL_DIAG_TR69_CTRL&amp;diff=125909</id>
		<title>Property:AVM DSL DIAG TR69 CTRL</title>
		<link rel="alternate" type="text/html" href="../w/index__q597a220f3709.php"/>
		<updated>2022-06-15T12:19:58Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''AVM_DSL_DIAG_TR69_CTRL''' is the trigger event requesting [[DSL]] modem diagnosis.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[libtr069.so]] for [[ctlmgr]]. The only listener is [[dsl_monitor]].&lt;br /&gt;
&lt;br /&gt;
Maybe this event can have a [[JSON]] attachment with diagnosis commands. Requires more [[Supportdata2]] probes to know.&lt;br /&gt;
&lt;br /&gt;
{{json|7510|7.30|5}}&lt;br /&gt;
@AVM_DSL_DIAG_TR69_CTRL               : size    0, set by remote, local:dsl_mgr_diagnose_tr69&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:TR069_AVM_LTE_DumpFile_Available&amp;diff=125908</id>
		<title>Property:TR069 AVM LTE DumpFile Available</title>
		<link rel="alternate" type="text/html" href="../w/index__qfac06f6edbb0.php"/>
		<updated>2022-06-15T12:00:04Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''TR069_AVM_LTE_DumpFile_Available''' is the trigger event announcing a mobile modem diagnosis dump.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[mobiled]] through its plugin library [[modem_base.lua]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libtr069.so]] for [[ctlmgr]].&lt;br /&gt;
&lt;br /&gt;
Maybe this event can have a [[JSON]] attachment with details about the dump. Requires more [[Supportdata2]] probes to know.&lt;br /&gt;
&lt;br /&gt;
{{json|7510|7.30|5}}&lt;br /&gt;
@TR069_AVM_LTE_DumpFile_Available     : size    0, set by remote, local:TR069_AVM_CLIENT&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:TR069_AVM_LTE_DumpFile_Available&amp;diff=125907</id>
		<title>Property:TR069 AVM LTE DumpFile Available</title>
		<link rel="alternate" type="text/html" href="../w/index__qa469e441742e.php"/>
		<updated>2022-06-15T11:55:07Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''TR069_AVM_LTE_DumpFile_Available''' is the trigger event announcing a mobile modem diagnosis dump.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[mobiled]] through its plugin library [[modem_base.lua]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libtr069.so]] for [[ctlmgr]].&lt;br /&gt;
&lt;br /&gt;
Maybe this event can have a [[JSON]] attachment with details about the dump. Requires more [[Supportdata2]] probes.&lt;br /&gt;
&lt;br /&gt;
{{json|7510|7.30|5}}&lt;br /&gt;
@TR069_AVM_LTE_DumpFile_Available     : size    0, set by remote, local:TR069_AVM_CLIENT&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:TR069_AVM_LTE_DumpFile_Available&amp;diff=125906</id>
		<title>Property:TR069 AVM LTE DumpFile Available</title>
		<link rel="alternate" type="text/html" href="../w/index__qe710432db2ff.php"/>
		<updated>2022-06-15T11:54:42Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''TR069_AVM_LTE_DumpFile_Available''' is the trigger event announcing a mobile modem diagnosis dump.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[mobiled]] through its plugin library [[modem_base.lua]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libtr069.so]] for [[ctlmgr]].&lt;br /&gt;
&lt;br /&gt;
Maybe this event can hwve a [[JSON]] attachment with details about the dump. Requires more [[Supportdata2]] probes.&lt;br /&gt;
&lt;br /&gt;
{{json|7510|7.30|5}}&lt;br /&gt;
@TR069_AVM_LTE_DumpFile_Available     : size    0, set by remote, local:TR069_AVM_CLIENT&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
	<entry>
		<id>https://boxmatrix.info/w/index.php?title=Property:TR069_AVM_LTE_DumpFile_Available&amp;diff=125905</id>
		<title>Property:TR069 AVM LTE DumpFile Available</title>
		<link rel="alternate" type="text/html" href="../w/index__q877eae35a6bd.php"/>
		<updated>2022-06-15T11:51:51Z</updated>

		<summary type="html">&lt;p&gt;Hippie2000: &lt;/p&gt;
&lt;hr /&gt;
&lt;div&gt;{{AvmipcEvent&lt;br /&gt;
| Goto = {{go|JSON-Data}}&lt;br /&gt;
| Details =&lt;br /&gt;
&lt;br /&gt;
'''TR069_AVM_LTE_DumpFile_Available''' is the trigger event announcing a mobile modem diagnosis dump.&lt;br /&gt;
&lt;br /&gt;
This event is sent by [[mobiled]] through its plugin library [[modem_base.lua]].&amp;lt;br&amp;gt;&lt;br /&gt;
The only listener is [[libtr069.so]] for [[ctlmgr]].&lt;br /&gt;
&lt;br /&gt;
{{json|7510|7.30|5}}&lt;br /&gt;
@TR069_AVM_LTE_DumpFile_Available     : size    0, set by remote, local:TR069_AVM_CLIENT&lt;br /&gt;
{{endcode}}&lt;br /&gt;
&lt;br /&gt;
}}&lt;/div&gt;</summary>
		<author><name>Hippie2000</name></author>
		
	</entry>
</feed>