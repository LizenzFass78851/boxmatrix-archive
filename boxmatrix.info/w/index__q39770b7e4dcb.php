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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Gallery-2DNews">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-04-02T01:09:29+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Gallery-2DNews">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ANews"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>Gallery-News</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Gallery-2DNews"/>
		<swivt:page rdf:resource="../wiki/Gallery-2DNews"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2015-03-01T10:13:18Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2457082.9259028</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Gallery-News</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ANews" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>