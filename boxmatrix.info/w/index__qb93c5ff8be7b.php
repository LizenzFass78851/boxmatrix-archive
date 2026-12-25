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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3AInfo-2DText">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-06-18T00:05:55+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AInfo-2DText">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ATODO-2DSelector"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AHelper-2DProperties"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AEnvironment-2DIndex"/>
		<rdfs:label>Info-Text</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AInfo-2DText"/>
		<swivt:page rdf:resource="../wiki/Property-3AInfo-2DText"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Info-2DText rdf:datatype="../2001/XMLSchema#string">Description strings of environment variables containing wiki markup</property:Info-2DText>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2013-11-24T11:32:36Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2456620.9809722</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Info-Text</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_txt"/>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Property-3AMVC-23_ERR8cba492737ccd43e67fa70da07b80709">
		<swivt:masterPage rdf:resource="../wiki/Special%3AURIResolver/Property-3AMVC"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<property:Has_improper_value_for rdf:resource="../wiki/Special%3AURIResolver/Property-3AInfo-2DText"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">MVC</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_improper_value_for">
		<rdfs:label>Has improper value for</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AHas_improper_value_for"/>
		<swivt:page rdf:resource="../wiki/Property-3AHas_improper_value_for"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Has improper value for</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ATODO-2DSelector" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AHelper-2DProperties" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AEnvironment-2DIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#type" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#masterPage" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_improper_value_for" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>