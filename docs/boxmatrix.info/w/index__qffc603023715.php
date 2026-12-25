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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Power-2DSupply">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-09-05T09:12:04+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Power-2DSupply">
		<rdfs:label>Power-Supply</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Power-2DSupply"/>
		<swivt:page rdf:resource="../wiki/Power-2DSupply"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Disposables rdf:datatype="../2001/XMLSchema#double">5</property:Disposables>
		<property:Power-2DSupplies rdf:datatype="../2001/XMLSchema#double">131</property:Power-2DSupplies>
		<property:Rechargeables rdf:datatype="../2001/XMLSchema#double">7</property:Rechargeables>
		<property:Ref-2DLinks rdf:resource="../service/power-supply-units/"/>
		<property:References rdf:datatype="../2001/XMLSchema#double">1</property:References>
		<property:Has_query rdf:resource="&wiki;Power-2DSupply-23_QUERY606e09b0f11413ccae482f8bc3a9a8d5"/>
		<property:Has_query rdf:resource="&wiki;Power-2DSupply-23_QUERY666b710fcaa5f8edbe21e4e973f00224"/>
		<property:Has_query rdf:resource="&wiki;Power-2DSupply-23_QUERY3a50ce4d45bcfc62249393412b1156fe"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-01-16T02:25:32Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459595.6010648</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Power-Supply</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Power-2DSupply-23_QUERY606e09b0f11413ccae482f8bc3a9a8d5">
		<swivt:masterPage rdf:resource="&wiki;Power-2DSupply"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">template</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">3</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[PSU-Model::+]] [[PSU-Location::batt]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Power-Supply</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Power-2DSupply-23_QUERY666b710fcaa5f8edbe21e4e973f00224">
		<swivt:masterPage rdf:resource="&wiki;Power-2DSupply"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">template</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">3</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[PSU-Model::+]] [[PSU-Location::accu]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Power-Supply</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Power-2DSupply-23_QUERY3a50ce4d45bcfc62249393412b1156fe">
		<swivt:masterPage rdf:resource="&wiki;Power-2DSupply"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">template</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">5</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">&lt;q&gt;[[PSU-Model::+]] [[PSU-Location::ext]] OR  &lt;q&gt;[[PSU-Location::int]]&lt;/q&gt; &lt;/q&gt;</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Power-Supply</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ADisposables" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3APower-2DSupplies" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ARechargeables" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ARef-2DLinks" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AReferences" />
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