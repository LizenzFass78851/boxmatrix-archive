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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3ALC_MESSAGES">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-07-22T03:20:49+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ALC_MESSAGES">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ALinux-2DEnvironment"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AEnvironment-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AExternal-2DObjects"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>LC MESSAGES</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3ALC_MESSAGES"/>
		<swivt:page rdf:resource="../wiki/Property-3ALC_MESSAGES"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Info-2DText rdf:datatype="../2001/XMLSchema#string">The [[Locale]] used to translate double-quoted strings preceded by a '$'.</property:Info-2DText>
		<property:Meta-2DDescription rdf:datatype="../2001/XMLSchema#string">LC_MESSAGES - The Locale used to translate double-quoted strings preceded by a '$'. - BoxMatrix FRITZ!Box Research Wiki</property:Meta-2DDescription>
		<property:Meta-2DTitle rdf:datatype="../2001/XMLSchema#string">LC_MESSAGES - Linux-Environment - BoxMatrix</property:Meta-2DTitle>
		<property:Variable-2DOrigin rdf:resource="&wiki;bash"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2020-02-29T14:04:14Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2458909.0862732</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">LC MESSAGES</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_txt"/>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/LC_MESSAGES">
		<rdfs:label>LC MESSAGES</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/LC_MESSAGES"/>
		<swivt:page rdf:resource="../wiki/LC_MESSAGES"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:redirectsTo rdf:resource="../wiki/Special%3AURIResolver/Property-3ALC_MESSAGES"/>
		<owl:sameAs rdf:resource="../wiki/Special%3AURIResolver/Property-3ALC_MESSAGES"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">LC MESSAGES</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ALinux-2DEnvironment" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AEnvironment-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AExternal-2DObjects" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AInfo-2DText" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DDescription" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DTitle" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AVariable-2DOrigin" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#type" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#redirectsTo" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>