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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Selectors">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-09-05T01:23:48+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Selectors">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ASelectors"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ABoxMatrix"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>Selectors</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Selectors"/>
		<swivt:page rdf:resource="../wiki/Selectors"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Accessory-2DProperties rdf:datatype="../2001/XMLSchema#double">86</property:Accessory-2DProperties>
		<property:Accessory-2DSelectors rdf:datatype="../2001/XMLSchema#double">5</property:Accessory-2DSelectors>
		<property:Company-2DProperties rdf:datatype="../2001/XMLSchema#double">13</property:Company-2DProperties>
		<property:Company-2DSelectors rdf:datatype="../2001/XMLSchema#double">2</property:Company-2DSelectors>
		<property:Component-2DProperties rdf:datatype="../2001/XMLSchema#double">12</property:Component-2DProperties>
		<property:Component-2DSelectors rdf:datatype="../2001/XMLSchema#double">1</property:Component-2DSelectors>
		<property:Environment-2DProperties rdf:datatype="../2001/XMLSchema#double">6</property:Environment-2DProperties>
		<property:Environment-2DSelectors rdf:datatype="../2001/XMLSchema#double">0</property:Environment-2DSelectors>
		<property:Event-2DProperties rdf:datatype="../2001/XMLSchema#double">12</property:Event-2DProperties>
		<property:Event-2DSelectors rdf:datatype="../2001/XMLSchema#double">1</property:Event-2DSelectors>
		<property:Meta-2DDescription rdf:datatype="../2001/XMLSchema#string">Lookup Linux based FRITZ!Box models by their features. The selectors permit comparison of each model's capabilities and filtering by hundreds of properties.</property:Meta-2DDescription>
		<property:Meta-2DTitle rdf:datatype="../2001/XMLSchema#string">Selectors - BoxMatrix</property:Meta-2DTitle>
		<property:Model-2DProperties rdf:datatype="../2001/XMLSchema#double">674</property:Model-2DProperties>
		<property:Model-2DSelectors rdf:datatype="../2001/XMLSchema#double">73</property:Model-2DSelectors>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-02-25T00:48:59Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2460000.5340162</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Selectors</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ASelectors" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ABoxMatrix" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AAccessory-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AAccessory-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ACompany-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ACompany-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AComponent-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AComponent-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEnvironment-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEnvironment-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEvent-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEvent-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DDescription" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DTitle" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModel-2DProperties" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModel-2DSelectors" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>