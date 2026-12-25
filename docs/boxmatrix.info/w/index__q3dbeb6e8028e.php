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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/TIATM-2DEnvironment">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-04-02T19:13:57+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/TIATM-2DEnvironment">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>TIATM-Environment</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/TIATM-2DEnvironment"/>
		<swivt:page rdf:resource="../wiki/TIATM-2DEnvironment"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:TIATM-2DVariables rdf:datatype="../2001/XMLSchema#double">41</property:TIATM-2DVariables>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2021-01-26T23:59:06Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459241.499375</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">TIATM-Environment</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ATIATM-2DVariables" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>