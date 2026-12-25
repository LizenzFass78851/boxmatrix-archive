<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE rdf:RDF[
	<!ENTITY rdf '../1999/02/22-rdf-syntax-ns#'>
	<!ENTITY rdfs '../2000/01/rdf-schema#'>
	<!ENTITY owl '../2002/07/owl#'>
	<!ENTITY swivt '../swivt/1.0#'>
	<!ENTITY wiki '../wiki/Special%3AURIResolver/'>
	<!ENTITY category '../wiki/Special%3AURIResolver/Category-3A'>
	<!ENTITY property '../wiki/Special%3AURIResolver/Property-3A'>
	<!ENTITY wikiurl '../wiki/'>
]>

<rdf:RDF
	xmlns:rdf="&rdf;"
	xmlns:rdfs="&rdfs;"
	xmlns:owl ="&owl;"
	xmlns:swivt="&swivt;"
	xmlns:wiki="&wiki;"
	xmlns:category="&category;"
	xmlns:property="&property;">

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3ADef-2DBranding">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-12-10T07:29:44+01:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ADef-2DBranding">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ABox-2DFirmware-2DProperties"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ABox-2DModels-2DProperties"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>Def-Branding</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3ADef-2DBranding"/>
		<swivt:page rdf:resource="../wiki/Property-3ADef-2DBranding"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Info-2DText rdf:datatype="../2001/XMLSchema#string">The default [[Branding]] used for each model if the [[Property:firmware_version|firmware_version]] variable is missing or empty</property:Info-2DText>
		<property:Meta-2DDescription rdf:datatype="../2001/XMLSchema#string">Def-Branding - The default Branding used for each model if the Property:firmware_version|firmware_version variable is missing or empty - BoxMatrix FRITZ!Box Research Wiki</property:Meta-2DDescription>
		<property:Meta-2DTitle rdf:datatype="../2001/XMLSchema#string">Def-Branding - Branding-Selector - BoxMatrix</property:Meta-2DTitle>
		<property:ScanItem rdf:datatype="../2001/XMLSchema#string">[[CONFIG_OEM_DEFAULT]] in [[rc.conf]] or [[rc.init]]</property:ScanItem>
		<property:ScanPart rdf:datatype="../2001/XMLSchema#string">rootfs</property:ScanPart>
		<property:Scanner rdf:datatype="../2001/XMLSchema#string">Firmware-Scanner</property:Scanner>
		<property:Has_query rdf:resource="../wiki/Special%3AURIResolver/Property-3ADef-2DBranding-23_QUERY0d667681aa960d91caeb218df43da7cf"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2019-12-19T19:13:05Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2458837.3007523</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Def-Branding</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_txt"/>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Property-3ADef-2DBranding-23_QUERY0d667681aa960d91caeb218df43da7cf">
		<swivt:masterPage rdf:resource="../wiki/Special%3AURIResolver/Property-3ADef-2DBranding"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">table</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">1</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[Def-Branding::+]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Def-Branding</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ABox-2DFirmware-2DProperties" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ABox-2DModels-2DProperties" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AInfo-2DText" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DDescription" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DTitle" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AScanItem" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AScanPart" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AScanner" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_query" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#type" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#masterPage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_depth" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_format" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_size" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_string" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>