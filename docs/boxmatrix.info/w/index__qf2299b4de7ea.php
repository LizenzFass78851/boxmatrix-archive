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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Open-2DSource">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-04-02T07:27:16+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Open-2DSource">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ASoftware"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>Open-Source</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Open-2DSource"/>
		<swivt:page rdf:resource="../wiki/Open-2DSource"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:OSS-2DCategories rdf:datatype="../2001/XMLSchema#double">197</property:OSS-2DCategories>
		<property:OSS-2DForks rdf:datatype="../2001/XMLSchema#double">2078</property:OSS-2DForks>
		<property:OSS-2DFormats rdf:datatype="../2001/XMLSchema#double">15</property:OSS-2DFormats>
		<property:OSS-2DHosters rdf:datatype="../2001/XMLSchema#double">13</property:OSS-2DHosters>
		<property:OSS-2DLanguages rdf:datatype="../2001/XMLSchema#double">35</property:OSS-2DLanguages>
		<property:OSS-2DMainTopics rdf:datatype="../2001/XMLSchema#double">15</property:OSS-2DMainTopics>
		<property:OSS-2DProjects rdf:datatype="../2001/XMLSchema#double">1372</property:OSS-2DProjects>
		<property:OSS-2DSpecials rdf:datatype="../2001/XMLSchema#double">4</property:OSS-2DSpecials>
		<property:OSS-2DSubTopics rdf:datatype="../2001/XMLSchema#double">119</property:OSS-2DSubTopics>
		<property:OSS-2DTopics rdf:datatype="../2001/XMLSchema#double">134</property:OSS-2DTopics>
		<property:Has_query rdf:resource="&wiki;Open-2DSource-23_QUERY99421afdb482b295b9d8d832cdeab2f3"/>
		<property:Has_query rdf:resource="&wiki;Open-2DSource-23_QUERYf1dd053c532e1e6435beaccfab6fc35b"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2021-12-01T23:10:35Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459550.4656829</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Open-Source</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Open-2DSource-23_QUERY99421afdb482b295b9d8d832cdeab2f3">
		<swivt:masterPage rdf:resource="&wiki;Open-2DSource"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">0</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">list</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">1</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[:Open-Source]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Open-Source</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Open-2DSource-23_QUERYf1dd053c532e1e6435beaccfab6fc35b">
		<swivt:masterPage rdf:resource="&wiki;Open-2DSource"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">0</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">list</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">1</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[:Open-Source]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Open-Source</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ASoftware" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DCategories" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DForks" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DFormats" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DHosters" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DLanguages" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DMainTopics" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DProjects" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DSpecials" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DSubTopics" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AOSS-2DTopics" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_query" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#masterPage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_depth" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_format" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_size" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_string" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>