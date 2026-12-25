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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3Akskbtrace">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-06-18T00:28:42+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3Akskbtrace">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AAVM-2DCommands"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AShell-2DCommands"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ACommand-2DIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AExternal-2DObjects"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdfs:label>kskbtrace</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3Akskbtrace"/>
		<swivt:page rdf:resource="../wiki/Property-3Akskbtrace"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Command-2DOrigin rdf:datatype="../2001/XMLSchema#string">Property:AVM</property:Command-2DOrigin>
		<property:Info-2DText rdf:datatype="../2001/XMLSchema#string">Kernel socket buffer capture / trace.</property:Info-2DText>
		<property:Meta-2DDescription rdf:datatype="../2001/XMLSchema#string">kskbtrace - Kernel socket buffer capture / trace. - BoxMatrix FRITZ!Box Research Wiki</property:Meta-2DDescription>
		<property:Meta-2DTitle rdf:datatype="../2001/XMLSchema#string">kskbtrace - AVM-Commands - BoxMatrix</property:Meta-2DTitle>
		<property:Ref-2DLinks rdf:resource="../2014/08/what-is-skb-in-linux-kernel-what-are.html"/>
		<property:References rdf:datatype="../2001/XMLSchema#double">1</property:References>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-04-26T02:13:52Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459695.592963</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">kskbtrace</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/kskbtrace">
		<rdfs:label>kskbtrace</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/kskbtrace"/>
		<swivt:page rdf:resource="../wiki/kskbtrace"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">0</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:redirectsTo rdf:resource="../wiki/Special%3AURIResolver/Property-3Akskbtrace"/>
		<owl:sameAs rdf:resource="../wiki/Special%3AURIResolver/Property-3Akskbtrace"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">kskbtrace</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AAVM-2DCommands" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AShell-2DCommands" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ACommand-2DIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AExternal-2DObjects" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ACommand-2DOrigin" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AInfo-2DText" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DDescription" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AMeta-2DTitle" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ARef-2DLinks" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AReferences" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#redirectsTo" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>