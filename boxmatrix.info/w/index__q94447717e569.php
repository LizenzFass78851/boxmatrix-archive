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

	<owl:Ontology rdf:about="../wiki/Special%3AExportRDF/Property-3ATDK">
		<swivt:creationDate rdf:datatype="../2001/XMLSchema#dateTime">2023-09-06T10:46:48+02:00</swivt:creationDate>
		<owl:imports rdf:resource="../swivt/1.0"/>
	</owl:Ontology>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ATDK">
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ACompanies"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3AIndex"/>
		<rdf:type rdf:resource="../wiki/Special%3AURIResolver/Category-3ATODO-2DBusiness"/>
		<rdfs:label>TDK</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3ATDK"/>
		<swivt:page rdf:resource="../wiki/Property-3ATDK"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Active_-28company-29 rdf:datatype="../2001/XMLSchema#boolean">true</property:Active_-28company-29>
		<property:Full-2DName rdf:datatype="../2001/XMLSchema#string">TDK Electronics AG</property:Full-2DName>
		<property:HQ-2DCity rdf:datatype="../2001/XMLSchema#string">Munich</property:HQ-2DCity>
		<property:HQ-2DCountry rdf:datatype="../2001/XMLSchema#string">Germany</property:HQ-2DCountry>
		<property:HQ-2DState rdf:datatype="../2001/XMLSchema#string">Bavaria</property:HQ-2DState>
		<property:Homepage.int rdf:datatype="../2001/XMLSchema#string">https://de.tdk-electronics.tdk.com/</property:Homepage.int>
		<property:Products rdf:datatype="../2001/XMLSchema#double">2</property:Products>
		<property:Has_query rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK-23_QUERYfb8274aba9b60f4056de7007ea6af02a"/>
		<property:Has_query rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK-23_QUERY6ff4cbdad338e5e19be0a58d72f2cb44"/>
		<swivt:wikiPageModificationDate rdf:datatype="../2001/XMLSchema#dateTime">2022-03-30T09:03:12Z</swivt:wikiPageModificationDate>
		<property:Modification_date-23aux rdf:datatype="../2001/XMLSchema#double">2459668.8772222</property:Modification_date-23aux>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">TDK</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Property-3ATDK-23_QUERYfb8274aba9b60f4056de7007ea6af02a">
		<swivt:masterPage rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">1</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">table</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">2</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[SoldTo::Property:TDK]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">TDK</swivt:wikiPageSortKey>
	</swivt:Subject>
	<swivt:Subject rdf:about="../wiki/Special%3AURIResolver/Property-3ATDK-23_QUERY6ff4cbdad338e5e19be0a58d72f2cb44">
		<swivt:masterPage rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<property:Query_depth rdf:datatype="../2001/XMLSchema#double">0</property:Query_depth>
		<property:Query_format rdf:datatype="../2001/XMLSchema#string">table</property:Query_format>
		<property:Query_size rdf:datatype="../2001/XMLSchema#double">3</property:Query_size>
		<property:Query_string rdf:datatype="../2001/XMLSchema#string">[[Category:Index]] [[Category:Components]] [[Category:TDK-Components]]</property:Query_string>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">TDK</swivt:wikiPageSortKey>
	</swivt:Subject>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEPCOS">
		<rdfs:label>EPCOS</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AEPCOS"/>
		<swivt:page rdf:resource="../wiki/Property-3AEPCOS"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:SoldTo rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">EPCOS</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AEPCOS-2D1967-2DAC">
		<rdfs:label>EPCOS-1967-AC</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AEPCOS-2D1967-2DAC"/>
		<swivt:page rdf:resource="../wiki/Property-3AEPCOS-2D1967-2DAC"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Chip-2DVendor rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">EPCOS-1967-AC</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AE82793C475N">
		<rdfs:label>E82793C475N</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AE82793C475N"/>
		<swivt:page rdf:resource="../wiki/Property-3AE82793C475N"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<property:Chip-2DVendor rdf:resource="../wiki/Special%3AURIResolver/Property-3ATDK"/>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">E82793C475N</swivt:wikiPageSortKey>
	</owl:DatatypeProperty>
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3ASoldTo">
		<rdfs:label>SoldTo</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3ASoldTo"/>
		<swivt:page rdf:resource="../wiki/Property-3ASoldTo"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">SoldTo</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_wpg"/>
	</owl:ObjectProperty>
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AChip-2DVendor">
		<rdfs:label>Chip-Vendor</rdfs:label>
		<rdfs:isDefinedBy rdf:resource="../wiki/Special%3AExportRDF/Property-3AChip-2DVendor"/>
		<swivt:page rdf:resource="../wiki/Property-3AChip-2DVendor"/>
		<swivt:wikiNamespace rdf:datatype="../2001/XMLSchema#integer">102</swivt:wikiNamespace>
		<swivt:wikiPageContentLanguage rdf:datatype="../2001/XMLSchema#string">en</swivt:wikiPageContentLanguage>
		<swivt:wikiPageSortKey rdf:datatype="../2001/XMLSchema#string">Chip-Vendor</swivt:wikiPageSortKey>
		<swivt:type rdf:resource="../swivt/1.0#_wpg"/>
	</owl:ObjectProperty>
	<owl:DatatypeProperty rdf:about="../swivt/1.0#creationDate" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ACompanies" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3AIndex" />
	<owl:Class rdf:about="../wiki/Special%3AURIResolver/Category-3ATODO-2DBusiness" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#page" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiNamespace" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageContentLanguage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AActive_-28company-29" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AFull-2DName" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHQ-2DCity" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHQ-2DCountry" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHQ-2DState" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHomepage.int" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AProducts" />
	<owl:ObjectProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AHas_query" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageModificationDate" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AModification_date-23aux" />
	<owl:DatatypeProperty rdf:about="../swivt/1.0#wikiPageSortKey" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#masterPage" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_depth" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_format" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_size" />
	<owl:DatatypeProperty rdf:about="../wiki/Special%3AURIResolver/Property-3AQuery_string" />
	<owl:ObjectProperty rdf:about="../swivt/1.0#type" />
	<!-- Created by Semantic MediaWiki, https://www.semantic-mediawiki.org/ -->
</rdf:RDF>