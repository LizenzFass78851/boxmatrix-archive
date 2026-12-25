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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/AVMIPC-2DDatastore">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-04-01T16:38:24+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/AVMIPC-2DDatastore">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AExternal-2DData"/>
		<rdfs:label>AVMIPC-Datastore</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/AVMIPC-2DDatastore"/>
		<swivt:page rdf:resource="../wiki/AVMIPC-2DDatastore"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:AVMIPC-2DEvents rdf:datatype="../2001/XMLSchema#string">29</property:AVMIPC-2DEvents>
		<property:AVMIPC-2DNodes rdf:datatype="../2001/XMLSchema#string">118</property:AVMIPC-2DNodes>
		<property:AVMIPC-2DStates rdf:datatype="../2001/XMLSchema#string">59</property:AVMIPC-2DStates>
		<property:FOS75x-2DNews rdf:datatype="../2001/XMLSchema#double">30</property:FOS75x-2DNews>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-02-22T11:26:35Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459997.976794</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">AVMIPC-Datastore</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/AVMIPC-2DEndpoint">
		<rdfs:label>AVMIPC-Endpoint</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/AVMIPC-2DEndpoint"/>
		<swivt:page rdf:resource="../wiki/AVMIPC-2DEndpoint"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:redirectsTo rdf:resource="&wiki;AVMIPC-2DDatastore"/>
		<owl:sameAs rdf:resource="&wiki;AVMIPC-2DDatastore"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">AVMIPC-Endpoint</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AExternal-2DData" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AAVMIPC-2DEvents" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AAVMIPC-2DNodes" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AAVMIPC-2DStates" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AFOS75x-2DNews" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#redirectsTo" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>