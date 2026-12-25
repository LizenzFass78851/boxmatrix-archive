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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Supportdata-2DProbes">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-09-07T22:26:42+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Supportdata-2DProbes">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ADevelopment"/>
		<rdfs:label>Supportdata-Probes</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Supportdata-2DProbes"/>
		<swivt:page rdf:resource="../wiki/Supportdata-2DProbes"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Extended-2DProbes rdf:datatype="../2001/XMLSchema#double">297</property:Extended-2DProbes>
		<property:Meta-2DDescription rdf:datatype="../2001/XMLSchema#string">Per model scans of all known current and past Firmware, Labor, Recovery and Source-Code releases.</property:Meta-2DDescription>
		<property:Meta-2DTitle rdf:datatype="../2001/XMLSchema#string">Supportdata-Probes - BoxMatrix</property:Meta-2DTitle>
		<property:Supportdata-2DModels rdf:datatype="../2001/XMLSchema#double">130</property:Supportdata-2DModels>
		<property:Supportdata-2DObjects rdf:datatype="../2001/XMLSchema#string">3693</property:Supportdata-2DObjects>
		<property:Supportdata-2DProbes rdf:datatype="../2001/XMLSchema#double">873</property:Supportdata-2DProbes>
		<property:Supportdata-2DSections rdf:datatype="../2001/XMLSchema#string">23</property:Supportdata-2DSections>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-11-22T21:20:30Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459906.3892361</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Supportdata-Probes</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/sdata">
		<rdfs:label>sdata</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/sdata"/>
		<swivt:page rdf:resource="../wiki/sdata"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:redirectsTo rdf:resource="&wiki;Supportdata-2DProbes"/>
		<owl:sameAs rdf:resource="&wiki;Supportdata-2DProbes"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">sdata</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ADevelopment" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AExtended-2DProbes" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DDescription" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DTitle" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ASupportdata-2DModels" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ASupportdata-2DObjects" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ASupportdata-2DProbes" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ASupportdata-2DSections" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#redirectsTo" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>