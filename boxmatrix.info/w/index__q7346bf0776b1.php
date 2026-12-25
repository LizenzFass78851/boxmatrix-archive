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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Labor-2DFeeds">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-04-01T03:52:40+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Labor-2DFeeds">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ANews"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ANews-2DFeeds"/>
		<rdfs:label>Labor-Feeds</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Labor-2DFeeds"/>
		<swivt:page rdf:resource="../wiki/Labor-2DFeeds"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Labor-2DFeeds rdf:datatype="../2001/XMLSchema#double">1</property:Labor-2DFeeds>
		<property:Labor-2DLangs rdf:datatype="../2001/XMLSchema#double">1</property:Labor-2DLangs>
		<property:Labor-2DNews rdf:datatype="../2001/XMLSchema#double">10</property:Labor-2DNews>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2018-11-05T21:10:03Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2458428.3819792</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Labor-Feeds</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ANews" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ANews-2DFeeds" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ALabor-2DFeeds" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ALabor-2DLangs" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ALabor-2DNews" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>