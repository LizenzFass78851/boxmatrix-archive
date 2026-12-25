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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3AInput-2DCurrent-2DMax">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-12-10T17:46:06+01:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AInput-2DCurrent-2DMax">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AAccessories-2DProperties"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3APSU-2DProperties"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>Input-Current-Max</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AInput-2DCurrent-2DMax"/>
		<swivt:page rdf:resource="../wiki/Property-3AInput-2DCurrent-2DMax"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Has_query rdf:resource="../wiki/Special%3AURIResolver/Property-3AInput-2DCurrent-2DMax-23_QUERY31c8667c0236f3dcc758046514fd0c25"/>
		<property:Corresponds_to rdf:datatype="../2001/XMLSchema#string">1 mA</property:Corresponds_to>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2015-02-07T17:39:52Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2457061.2360185</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Input-Current-Max</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_qty"/>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Property-3AInput-2DCurrent-2DMax-23_QUERY31c8667c0236f3dcc758046514fd0c25">
		<swivt:masterPage rdf:resource="../wiki/Special%3AURIResolver/Property-3AInput-2DCurrent-2DMax"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">template</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">1</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[PSU-Model::+]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Input-Current-Max</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AAccessories-2DProperties" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3APSU-2DProperties" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AProperty-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_query" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ACorresponds_to" />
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