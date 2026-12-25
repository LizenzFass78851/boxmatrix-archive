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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Nick-2DNames">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-09-04T10:54:05+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Nick-2DNames">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ABox-2DModels"/>
		<rdfs:label>Nick-Names</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Nick-2DNames"/>
		<swivt:page rdf:resource="../wiki/Nick-2DNames"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Nick-2DNames rdf:datatype="../2001/XMLSchema#double">173</property:Nick-2DNames>
		<property:Nicked-2DModels rdf:datatype="../2001/XMLSchema#double">166</property:Nicked-2DModels>
		<property:Has_query rdf:resource="&wiki;Nick-2DNames-23_QUERY27c52e1b215b1d18ead0bd8a9d5e4da0"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2021-01-04T22:45:57Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459219.4485764</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Nick-Names</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Nick-2DNames-23_QUERY27c52e1b215b1d18ead0bd8a9d5e4da0">
		<swivt:masterPage rdf:resource="&wiki;Nick-2DNames"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">table</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">1</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[Box-Model::+]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Nick-Names</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ABox-2DModels" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ANick-2DNames" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ANicked-2DModels" />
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