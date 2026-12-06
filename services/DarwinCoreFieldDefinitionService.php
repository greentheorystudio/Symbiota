<?php
class DarwinCoreFieldDefinitionService {

    public static function getDeterminationArr(): array
    {
        $fieldArr = array();
        $fieldArr['occurrencecoreid'] = array('header' => 'occurrenceCoreID', 'sql' => 'o.guid AS occurrencecoreid', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        $fieldArr['identifiedby'] = array('header' => 'identifiedBy', 'sql' => 'd.identifiedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identifiedBy');
        $fieldArr['dateidentified'] = array('header' => 'dateIdentified', 'sql' => 'd.dateidentified', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:dateIdentified');
        $fieldArr['identificationqualifier'] = array('header' => 'identificationQualifier', 'sql' => 'd.identificationqualifier', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationQualifier');
        $fieldArr['scientificname'] = array('header' => 'scientificName', 'sql' => 'd.sciname AS scientificname', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:scientificName');
        $fieldArr['scientificnameauthorship'] = array('header' => 'scientificNameAuthorship', 'sql' => 'd.scientificnameauthorship', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:scientificNameAuthorship');
        $fieldArr['genus'] = array('header' => 'genus', 'sql' => 'CONCAT_WS(" ", t.unitind1, t.unitname1) AS genus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:genus');
        $fieldArr['specificepithet'] = array('header' => 'specificEpithet', 'sql' => 'CONCAT_WS(" ", t.unitind2, t.unitname2) AS specificepithet', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:specificEpithet');
        $fieldArr['taxonrank'] = array('header' => 'taxonRank', 'sql' => 't.unitind3 AS taxonrank', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:taxonRank');
        $fieldArr['infraspecificepithet'] = array('header' => 'infraspecificEpithet', 'sql' => 't.unitname3 AS infraspecificepithet', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:infraspecificEpithet');
        $fieldArr['identificationreferences'] = array('header' => 'identificationReferences', 'sql' => 'd.identificationreferences', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationReferences');
        $fieldArr['identificationremarks'] = array('header' => 'identificationRemarks', 'sql' => 'd.identificationremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationRemarks');
        $fieldArr['modified'] = array('header' => 'modified', 'sql' => 'd.initialtimestamp AS modified', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:modified');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'd.detid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getEventArr(): array
    {
        $fieldArr = array();
        $fieldArr['id'] = array('header' => 'id', 'sql' => 'e.guid AS id', 'definition' => '/datatermindex.php?domain=occurrence-collecting-event--guid');
        $fieldArr['datasetid'] = array('header' => 'datasetID', 'sql' => 'c.collectionguid AS datasetid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:datasetID');
        $fieldArr['locationcoreid'] = array('header' => 'locationCoreID', 'sql' => 'l.guid AS locationcoreid', 'definition' => '/datatermindex.php?domain=occurrence-location--guid');
        $fieldArr['eventtype'] = array('header' => 'eventType', 'sql' => 'e.eventtype', 'definition' => 'https://rs.tdwg.org/dwc/terms/eventType');
        $fieldArr['fieldnotes'] = array('header' => 'fieldNotes', 'sql' => 'e.fieldnotes', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:fieldNotes');
        $fieldArr['fieldnumber'] = array('header' => 'fieldNumber', 'sql' => 'e.fieldnumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:fieldNumber');
        $fieldArr['recordedby'] = array('header' => 'recordedBy', 'sql' => 'CONCAT_WS("; ", e.recordedby, e.associatedcollectors) AS recordedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:recordedBy');
        $fieldArr['recordnumber'] = array('header' => 'recordNumber', 'sql' => 'e.recordnumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:recordNumber');
        $fieldArr['eventdate'] = array('header' => 'eventDate', 'sql' => 'e.eventdate', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventDate');
        $fieldArr['eventtime'] = array('header' => 'eventTime', 'sql' => 'e.eventtime', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventTime');
        $fieldArr['year'] = array('header' => 'year', 'sql' => 'e.`year`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:year');
        $fieldArr['month'] = array('header' => 'month', 'sql' => 'e.`month`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:month');
        $fieldArr['day'] = array('header' => 'day', 'sql' => 'e.`day`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:day');
        $fieldArr['startdayofyear'] = array('header' => 'startDayOfYear', 'sql' => 'e.startdayofyear', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:startDayOfYear');
        $fieldArr['enddayofyear'] = array('header' => 'endDayOfYear', 'sql' => 'e.enddayofyear', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:endDayOfYear');
        $fieldArr['verbatimeventdate'] = array('header' => 'verbatimEventDate', 'sql' => 'e.verbatimeventdate', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimEventDate');
        $fieldArr['habitat'] = array('header' => 'habitat', 'sql' => 'e.habitat', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:habitat');
        $fieldArr['decimallatitude'] = array('header' => 'decimalLatitude', 'sql' => 'e.decimallatitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLatitude');
        $fieldArr['decimallongitude'] = array('header' => 'decimalLongitude', 'sql' => 'e.decimallongitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLongitude');
        $fieldArr['geodeticdatum'] = array('header' => 'geodeticDatum', 'sql' => 'e.geodeticdatum', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:geodeticDatum');
        $fieldArr['coordinateuncertaintyinmeters'] = array('header' => 'coordinateUncertaintyInMeters', 'sql' => 'e.coordinateuncertaintyinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:coordinateUncertaintyInMeters');
        $fieldArr['footprintwkt'] = array('header' => 'footprintWKT', 'sql' => 'e.footprintwkt', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:footprintWKT');
        $fieldArr['eventremarks'] = array('header' => 'eventRemarks', 'sql' => 'e.eventremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventRemarks');
        $fieldArr['georeferencedby'] = array('header' => 'georeferencedBy', 'sql' => 'e.georeferencedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferencedBy');
        $fieldArr['georeferenceprotocol'] = array('header' => 'georeferenceProtocol', 'sql' => 'e.georeferenceprotocol', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceProtocol');
        $fieldArr['georeferencesources'] = array('header' => 'georeferenceSources', 'sql' => 'e.georeferencesources', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceSources');
        $fieldArr['georeferenceverificationstatus'] = array('header' => 'georeferenceVerificationStatus', 'sql' => 'e.georeferenceverificationstatus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceVerificationStatus');
        $fieldArr['georeferenceremarks'] = array('header' => 'georeferenceRemarks', 'sql' => 'e.georeferenceremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceRemarks');
        $fieldArr['minimumdepthinmeters'] = array('header' => 'minimumDepthInMeters', 'sql' => 'e.minimumdepthinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:minimumDepthInMeters');
        $fieldArr['maximumdepthinmeters'] = array('header' => 'maximumDepthInMeters', 'sql' => 'e.maximumdepthinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:maximumDepthInMeters');
        $fieldArr['verbatimdepth'] = array('header' => 'verbatimDepth', 'sql' => 'e.verbatimdepth', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimDepth');
        $fieldArr['samplingprotocol'] = array('header' => 'samplingProtocol', 'sql' => 'e.samplingprotocol', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:samplingProtocol');
        $fieldArr['samplingeffort'] = array('header' => 'samplingEffort', 'sql' => 'e.samplingeffort', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:samplingEffort');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'e.eventid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getGeneticArr(): array
    {
        $fieldArr = array();
        $fieldArr['occurrencecoreid'] = array('header' => 'occurrenceCoreID', 'sql' => 'o.guid AS occurrencecoreid', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        $fieldArr['targetgene'] = array('header' => 'targetGene', 'sql' => 'g.targetgene', 'definition' => 'https://genomicsstandardsconsortium.github.io/mixs/0000044');
        $fieldArr['targetsubfragment'] = array('header' => 'targetSubfragment', 'sql' => 'g.targetsubfragment', 'definition' => 'https://genomicsstandardsconsortium.github.io/mixs/0000045');
        $fieldArr['dnasequence'] = array('header' => 'dnaSequence', 'sql' => 'g.dnasequence', 'definition' => 'https://rs.gbif.org/extension/gbif/1.0/dna_derived_data_2024-07-11.xml#DNA_sequence');
        $fieldArr['url'] = array('header' => 'url', 'sql' => 'g.url AS scientificname', 'definition' => 'https://genomicsstandardsconsortium.github.io/mixs/0000091');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'g.idoccurgenetic AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getImageArr(): array
    {
        $fieldArr = array();
        $fieldArr['occurrencecoreid'] = array('header' => 'occurrenceCoreID', 'sql' => 'o.guid AS occurrencecoreid', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        $fieldArr['identifier'] = array('header' => 'identifier', 'sql' => 'IFNULL(i.originalurl, i.url) as identifier', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#identifier');
        $fieldArr['rights'] = array('header' => 'rights', 'sql' => 'c.rights', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#rights');
        $fieldArr['rightsholder'] = array('header' => 'rightsHolder', 'sql' => 'IFNULL(c.rightsholder, CONCAT(c.collectionname, " (", CONCAT_WS("-", c.institutioncode, c.collectioncode), ")")) AS rightsholder', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#rightsHolder');
        $fieldArr['creator'] = array('header' => 'creator', 'sql' => 'i.photographer AS creator', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#creator');
        $fieldArr['accessrights'] = array('header' => 'accessRights', 'sql' => 'c.accessrights', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#accessRights');
        $fieldArr['title'] = array('header' => 'title', 'sql' => '"" AS title', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#title');
        $fieldArr['caption'] = array('header' => 'caption', 'sql' => 'i.caption', 'definition' => 'https://ac.tdwg.org/termlist/#ac_caption');
        $fieldArr['comments'] = array('header' => 'comments', 'sql' => 'i.notes AS comments', 'definition' => 'https://ac.tdwg.org/termlist/#ac_comments');
        $fieldArr['description'] = array('header' => 'description', 'sql' => '"" AS description', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#description');
        $fieldArr['format'] = array('header' => 'format', 'sql' => 'i.format', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#format');
        $fieldArr['associatedspecimenreference'] = array('header' => 'associatedSpecimenReference', 'sql' => '"" AS associatedspecimenreference', 'definition' => 'https://ac.tdwg.org/termlist/#ac_associatedSpecimenReference');
        $fieldArr['metadatalanguage'] = array('header' => 'metadataLanguage', 'sql' => '"" AS metadatalanguage', 'definition' => 'https://ac.tdwg.org/termlist/#ac_metadataLanguage');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'i.imgid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getLocationArr(): array
    {
        $fieldArr = array();
        $fieldArr['id'] = array('header' => 'id', 'sql' => 'l.guid AS id', 'definition' => '/datatermindex.php?domain=occurrence-location--guid');
        $fieldArr['datasetid'] = array('header' => 'datasetID', 'sql' => 'c.collectionguid AS datasetid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:datasetID');
        $fieldArr['namedplace'] = array('header' => 'namedPlace', 'sql' => 'l.locationname AS namedplace', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:namedPlace');
        $fieldArr['sitenumber'] = array('header' => 'siteNumber', 'sql' => 'l.locationcode AS sitenumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:siteNumber');
        $fieldArr['island'] = array('header' => 'island', 'sql' => 'l.island', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:island');
        $fieldArr['islandgroup'] = array('header' => 'islandGroup', 'sql' => 'l.islandgroup', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:islandGroup');
        $fieldArr['waterbody'] = array('header' => 'waterBody', 'sql' => 'l.waterbody', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:waterBody');
        $fieldArr['continent'] = array('header' => 'continent', 'sql' => 'l.continent', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:continent');
        $fieldArr['country'] = array('header' => 'country', 'sql' => 'l.country', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:country');
        $fieldArr['stateprovince'] = array('header' => 'stateProvince', 'sql' => 'l.stateprovince', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:stateProvince');
        $fieldArr['county'] = array('header' => 'county', 'sql' => 'l.county', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:county');
        $fieldArr['municipality'] = array('header' => 'municipality', 'sql' => 'l.municipality', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:municipality');
        $fieldArr['locality'] = array('header' => 'locality', 'sql' => 'l.locality', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:locality');
        $fieldArr['decimallatitude'] = array('header' => 'decimalLatitude', 'sql' => 'l.decimallatitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLatitude');
        $fieldArr['decimallongitude'] = array('header' => 'decimalLongitude', 'sql' => 'l.decimallongitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLongitude');
        $fieldArr['geodeticdatum'] = array('header' => 'geodeticDatum', 'sql' => 'l.geodeticdatum', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:geodeticDatum');
        $fieldArr['coordinateuncertaintyinmeters'] = array('header' => 'coordinateUncertaintyInMeters', 'sql' => 'l.coordinateuncertaintyinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:coordinateUncertaintyInMeters');
        $fieldArr['footprintwkt'] = array('header' => 'footprintWKT', 'sql' => 'l.footprintwkt', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:footprintWKT');
        $fieldArr['coordinateprecision'] = array('header' => 'coordinatePrecision', 'sql' => 'l.coordinateprecision', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:coordinatePrecision');
        $fieldArr['locationremarks'] = array('header' => 'locationRemarks', 'sql' => 'l.locationremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:locationRemarks');
        $fieldArr['verbatimcoordinates'] = array('header' => 'verbatimCoordinates', 'sql' => 'l.verbatimcoordinates', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimCoordinates');
        $fieldArr['verbatimcoordinatesystem'] = array('header' => 'verbatimCoordinateSystem', 'sql' => 'l.verbatimcoordinatesystem', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimCoordinateSystem');
        $fieldArr['georeferencedby'] = array('header' => 'georeferencedBy', 'sql' => 'l.georeferencedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferencedBy');
        $fieldArr['georeferenceprotocol'] = array('header' => 'georeferenceProtocol', 'sql' => 'l.georeferenceprotocol', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceProtocol');
        $fieldArr['georeferencesources'] = array('header' => 'georeferenceSources', 'sql' => 'l.georeferencesources', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceSources');
        $fieldArr['georeferenceverificationstatus'] = array('header' => 'georeferenceVerificationStatus', 'sql' => 'l.georeferenceverificationstatus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceVerificationStatus');
        $fieldArr['georeferenceremarks'] = array('header' => 'georeferenceRemarks', 'sql' => 'l.georeferenceremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceRemarks');
        $fieldArr['minimumelevationinmeters'] = array('header' => 'minimumElevationInMeters', 'sql' => 'l.minimumelevationinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:minimumElevationInMeters');
        $fieldArr['maximumelevationinmeters'] = array('header' => 'maximumElevationInMeters', 'sql' => 'l.maximumelevationinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:maximumElevationInMeters');
        $fieldArr['verbatimelevation'] = array('header' => 'verbatimElevation', 'sql' => 'l.verbatimelevation', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimElevation');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'l.locationid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getMeasurementOrFactArr($core): array
    {
        $fieldArr = array();
        if($core === 'event'){
            $fieldArr['eventcoreid'] = array('header' => 'eventCoreID', 'sql' => 'e.guid AS eventcoreid', 'definition' => '/datatermindex.php?domain=occurrence-collecting-event--guid');
        }
        elseif($core === 'location'){
            $fieldArr['locationcoreid'] = array('header' => 'locationCoreID', 'sql' => 'l.guid AS locationcoreid', 'definition' => '/datatermindex.php?domain=occurrence-location--guid');
        }
        else{
            $fieldArr['occurrencecoreid'] = array('header' => 'occurrenceCoreID', 'sql' => 'o.guid AS occurrencecoreid', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        }
        $fieldArr['measurementtype'] = array('header' => 'measurementType', 'sql' => 'm.field AS measurementtype', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:measurementType');
        $fieldArr['measurementvalue'] = array('header' => 'measurementValue', 'sql' => 'm.datavalue AS measurementvalue', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:measurementValue');
        $fieldArr['measurementunit'] = array('header' => 'measurementUnit', 'sql' => '"" AS measurementunit', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:measurementUnit');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'm.mofid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getMediaArr(): array
    {
        $fieldArr = array();
        $fieldArr['occurrencecoreid'] = array('header' => 'occurrenceCoreID', 'sql' => 'o.guid AS occurrencecoreid', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        $fieldArr['identifier'] = array('header' => 'identifier', 'sql' => 'm.accessuri as identifier', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#identifier');
        $fieldArr['rights'] = array('header' => 'rights', 'sql' => 'c.rights', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#rights');
        $fieldArr['rightsholder'] = array('header' => 'rightsHolder', 'sql' => 'IFNULL(c.rightsholder, CONCAT(c.collectionname, " (", CONCAT_WS("-", c.institutioncode, c.collectioncode), ")")) AS rightsholder', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#rightsHolder');
        $fieldArr['creator'] = array('header' => 'creator', 'sql' => 'm.creator', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#creator');
        $fieldArr['accessrights'] = array('header' => 'accessRights', 'sql' => 'c.accessrights', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#accessRights');
        $fieldArr['title'] = array('header' => 'title', 'sql' => 'm.title', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#title');
        $fieldArr['caption'] = array('header' => 'caption', 'sql' => '"" AS caption', 'definition' => 'https://ac.tdwg.org/termlist/#ac_caption');
        $fieldArr['comments'] = array('header' => 'comments', 'sql' => 'm.notes AS comments', 'definition' => 'https://ac.tdwg.org/termlist/#ac_comments');
        $fieldArr['description'] = array('header' => 'description', 'sql' => 'm.description', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#description');
        $fieldArr['format'] = array('header' => 'format', 'sql' => 'm.format', 'definition' => 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms/#format');
        $fieldArr['associatedspecimenreference'] = array('header' => 'associatedSpecimenReference', 'sql' => '"" as associatedspecimenreference', 'definition' => 'https://ac.tdwg.org/termlist/#ac_associatedSpecimenReference');
        $fieldArr['metadatalanguage'] = array('header' => 'metadataLanguage', 'sql' => '"" as metadatalanguage', 'definition' => 'https://ac.tdwg.org/termlist/#ac_metadataLanguage');
        $fieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'm.mediaid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $fieldArr;
    }

    public static function getOccurrenceArr(): array
    {
        $occurFieldArr = array();
        $occurFieldArr['id'] = array('header' => 'id', 'sql' => 'o.guid AS id', 'definition' => '/datatermindex.php?domain=occurrence--guid');
        $occurFieldArr['institutioncode'] = array('header' => 'institutionCode', 'sql' => 'IFNULL(o.institutioncode, c.institutioncode) AS institutioncode', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:institutionCode');
        $occurFieldArr['collectioncode'] = array('header' => 'collectionCode', 'sql' => 'IFNULL(o.collectioncode, c.collectioncode) AS collectioncode', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:collectionCode');
        $occurFieldArr['collectionid'] = array('header' => 'collectionID', 'sql' => 'IFNULL(o.collectionid, c.collectionguid) AS collectionid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:collectionID');
        $occurFieldArr['ownerinstitutioncode'] = array('header' => 'ownerInstitutionCode', 'sql' => 'o.ownerinstitutioncode', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:ownerInstitutionCode');
        $occurFieldArr['institutionid'] = array('header' => 'institutionID', 'sql' => 'o.institutionid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:institutionID');
        $occurFieldArr['datasetid'] = array('header' => 'datasetID', 'sql' => 'c.collectionguid AS datasetid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:datasetID');
        $occurFieldArr['basisofrecord'] = array('header' => 'basisOfRecord', 'sql' => 'o.basisofrecord', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:basisOfRecord');
        $occurFieldArr['occurrenceid'] = array('header' => 'occurrenceID', 'sql' => 'IFNULL(o.occurrenceid, o.guid) AS occurrenceid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:occurrenceID');
        $occurFieldArr['catalognumber'] = array('header' => 'catalogNumber', 'sql' => 'o.catalognumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:catalogNumber');
        $occurFieldArr['othercatalognumbers'] = array('header' => 'otherCatalogNumbers', 'sql' => 'o.othercatalognumbers', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:otherCatalogNumbers');
        $occurFieldArr['kingdom'] = array('header' => 'kingdom', 'sql' => '"" AS t_kingdom', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:kingdom');
        $occurFieldArr['phylum'] = array('header' => 'phylum', 'sql' => '"" AS t_phylum', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:phylum');
        $occurFieldArr['class'] = array('header' => 'class', 'sql' => '"" AS t_class', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:class');
        $occurFieldArr['order'] = array('header' => 'order', 'sql' => '"" AS t_order', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:order');
        $occurFieldArr['family'] = array('header' => 'family', 'sql' => 'o.family', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:family');
        $occurFieldArr['scientificname'] = array('header' => 'scientificName', 'sql' => 'o.sciname AS scientificname', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:scientificName');
        $occurFieldArr['taxonid'] = array('header' => 'taxonID', 'sql' => 'o.tid AS taxonid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:taxonID');
        $occurFieldArr['scientificnameauthorship'] = array('header' => 'scientificNameAuthorship', 'sql' => 'IFNULL(t.author, o.scientificnameauthorship) AS scientificnameauthorship', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:scientificNameAuthorship');
        $occurFieldArr['genus'] = array('header' => 'genus', 'sql' => 'IF(t.rankid >= 180, CONCAT_WS(" ", t.unitind1, t.unitname1), NULL) AS genus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:genus');
        $occurFieldArr['specificepithet'] = array('header' => 'specificEpithet', 'sql' => 'CONCAT_WS(" ", t.unitind2, t.unitname2) AS specificepithet', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:specificEpithet');
        $occurFieldArr['infraspecificepithet'] = array('header' => 'infraspecificEpithet', 'sql' => 't.unitname3 AS infraspecificepithet', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:infraspecificEpithet');
        $occurFieldArr['taxonrank'] = array('header' => 'taxonRank', 'sql' => 't.unitind3 AS taxonrank', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:taxonRank');
        $occurFieldArr['identifiedby'] = array('header' => 'identifiedBy', 'sql' => 'o.identifiedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identifiedBy');
        $occurFieldArr['dateidentified'] = array('header' => 'dateIdentified', 'sql' => 'o.dateidentified', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:dateIdentified');
        $occurFieldArr['identificationreferences'] = array('header' => 'identificationReferences', 'sql' => 'o.identificationreferences', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationReferences');
        $occurFieldArr['identificationremarks'] = array('header' => 'identificationRemarks', 'sql' => 'o.identificationremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationRemarks');
        $occurFieldArr['taxonremarks'] = array('header' => 'taxonRemarks', 'sql' => 'o.taxonremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:taxonRemarks');
        $occurFieldArr['identificationqualifier'] = array('header' => 'identificationQualifier', 'sql' => 'o.identificationqualifier', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:identificationQualifier');
        $occurFieldArr['typestatus'] = array('header' => 'typeStatus', 'sql' => 'o.typestatus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:typeStatus');
        $occurFieldArr['recordedby'] = array('header' => 'recordedBy', 'sql' => 'CONCAT_WS("; ", o.recordedby, o.associatedcollectors) AS recordedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:recordedBy');
        $occurFieldArr['recordnumber'] = array('header' => 'recordNumber', 'sql' => 'o.recordnumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:recordNumber');
        $occurFieldArr['eventdate'] = array('header' => 'eventDate', 'sql' => 'o.eventdate', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventDate');
        $occurFieldArr['eventtime'] = array('header' => 'eventTime', 'sql' => 'o.eventtime', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventTime');
        $occurFieldArr['year'] = array('header' => 'year', 'sql' => 'o.`year`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:year');
        $occurFieldArr['month'] = array('header' => 'month', 'sql' => 'o.`month`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:month');
        $occurFieldArr['day'] = array('header' => 'day', 'sql' => 'o.`day`', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:day');
        $occurFieldArr['startdayofyear'] = array('header' => 'startDayOfYear', 'sql' => 'o.startdayofyear', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:startDayOfYear');
        $occurFieldArr['enddayofyear'] = array('header' => 'endDayOfYear', 'sql' => 'o.enddayofyear', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:endDayOfYear');
        $occurFieldArr['verbatimeventdate'] = array('header' => 'verbatimEventDate', 'sql' => 'o.verbatimeventdate', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimEventDate');
        $occurFieldArr['occurrenceremarks'] = array('header' => 'occurrenceRemarks', 'sql' => 'CONCAT_WS("; ", o.occurrenceremarks, o.verbatimattributes) AS occurrenceremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:occurrenceRemarks');
        $occurFieldArr['habitat'] = array('header' => 'habitat', 'sql' => 'CONCAT_WS("; ", o.habitat, o.substrate) AS habitat', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:habitat');
        $occurFieldArr['fieldnumber'] = array('header' => 'fieldNumber', 'sql' => 'o.fieldnumber', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:fieldNumber');
        $occurFieldArr['fieldnotes'] = array('header' => 'fieldNotes', 'sql' => 'o.fieldnotes', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:fieldNotes');
        $occurFieldArr['samplingprotocol'] = array('header' => 'samplingProtocol', 'sql' => 'o.samplingprotocol', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:samplingProtocol');
        $occurFieldArr['samplingeffort'] = array('header' => 'samplingEffort', 'sql' => 'o.samplingeffort', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:samplingEffort');
        $occurFieldArr['eventid'] = array('header' => 'eventID', 'sql' => 'o.eventid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:eventID');
        $occurFieldArr['informationwithheld'] = array('header' => 'informationWithheld', 'sql' => 'o.informationwithheld', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:informationWithheld');
        $occurFieldArr['datageneralizations'] = array('header' => 'dataGeneralizations', 'sql' => 'o.datageneralizations', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:dataGeneralizations');
        $occurFieldArr['dynamicproperties'] = array('header' => 'dynamicProperties', 'sql' => 'o.dynamicproperties', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:dynamicProperties');
        $occurFieldArr['associatedoccurrences'] = array('header' => 'associatedOccurrences', 'sql' => 'o.associatedoccurrences', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:associatedOccurrences');
        $occurFieldArr['associatedtaxa'] = array('header' => 'associatedTaxa', 'sql' => 'o.associatedtaxa', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:associatedTaxa');
        $occurFieldArr['reproductivecondition'] = array('header' => 'reproductiveCondition', 'sql' => 'o.reproductivecondition', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:reproductiveCondition');
        $occurFieldArr['establishmentmeans'] = array('header' => 'establishmentMeans', 'sql' => 'o.establishmentmeans', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:establishmentMeans');
        $occurFieldArr['lifestage'] = array('header' => 'lifeStage', 'sql' => 'o.lifestage', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:lifeStage');
        $occurFieldArr['sex'] = array('header' => 'sex', 'sql' => 'o.sex', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:sex');
        $occurFieldArr['behavior'] = array('header' => 'behavior', 'sql' => 'o.behavior', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:behavior');
        $occurFieldArr['individualcount'] = array('header' => 'individualCount', 'sql' => 'o.individualcount', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:individualCount');
        $occurFieldArr['preparations'] = array('header' => 'preparations', 'sql' => 'o.preparations', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:preparations');
        $occurFieldArr['locationid'] = array('header' => 'locationID', 'sql' => 'o.locationid', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:locationID');
        $occurFieldArr['island'] = array('header' => 'island', 'sql' => 'o.island', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:island');
        $occurFieldArr['islandgroup'] = array('header' => 'islandGroup', 'sql' => 'o.islandgroup', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:islandGroup');
        $occurFieldArr['waterbody'] = array('header' => 'waterBody', 'sql' => 'o.waterbody', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:waterBody');
        $occurFieldArr['continent'] = array('header' => 'continent', 'sql' => 'o.continent', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:continent');
        $occurFieldArr['country'] = array('header' => 'country', 'sql' => 'o.country', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:country');
        $occurFieldArr['stateprovince'] = array('header' => 'stateProvince', 'sql' => 'o.stateprovince', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:stateProvince');
        $occurFieldArr['county'] = array('header' => 'county', 'sql' => 'o.county', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:county');
        $occurFieldArr['municipality'] = array('header' => 'municipality', 'sql' => 'o.municipality', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:municipality');
        $occurFieldArr['locality'] = array('header' => 'locality', 'sql' => 'o.locality', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:locality');
        $occurFieldArr['locationremarks'] = array('header' => 'locationRemarks', 'sql' => 'o.locationremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:locationRemarks');
        $occurFieldArr['decimallatitude'] = array('header' => 'decimalLatitude', 'sql' => 'o.decimallatitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLatitude');
        $occurFieldArr['decimallongitude'] = array('header' => 'decimalLongitude', 'sql' => 'o.decimallongitude', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:decimalLongitude');
        $occurFieldArr['geodeticdatum'] = array('header' => 'geodeticDatum', 'sql' => 'o.geodeticdatum', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:geodeticDatum');
        $occurFieldArr['coordinateuncertaintyinmeters'] = array('header' => 'coordinateUncertaintyInMeters', 'sql' => 'o.coordinateuncertaintyinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:coordinateUncertaintyInMeters');
        $occurFieldArr['coordinateprecision'] = array('header' => 'coordinatePrecision', 'sql' => 'o.coordinateprecision', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:coordinatePrecision');
        $occurFieldArr['verbatimcoordinatesystem'] = array('header' => 'verbatimCoordinateSystem', 'sql' => 'o.verbatimcoordinatesystem', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimCoordinateSystem');
        $occurFieldArr['verbatimcoordinates'] = array('header' => 'verbatimCoordinates', 'sql' => 'o.verbatimcoordinates', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimCoordinates');
        $occurFieldArr['georeferencedby'] = array('header' => 'georeferencedBy', 'sql' => 'o.georeferencedby', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferencedBy');
        $occurFieldArr['georeferenceprotocol'] = array('header' => 'georeferenceProtocol', 'sql' => 'o.georeferenceprotocol', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceProtocol');
        $occurFieldArr['georeferencesources'] = array('header' => 'georeferenceSources', 'sql' => 'o.georeferencesources', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceSources');
        $occurFieldArr['georeferenceverificationstatus'] = array('header' => 'georeferenceVerificationStatus', 'sql' => 'o.georeferenceverificationstatus', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceVerificationStatus');
        $occurFieldArr['georeferenceremarks'] = array('header' => 'georeferenceRemarks', 'sql' => 'o.georeferenceremarks', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:georeferenceRemarks');
        $occurFieldArr['minimumelevationinmeters'] = array('header' => 'minimumElevationInMeters', 'sql' => 'o.minimumelevationinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:minimumElevationInMeters');
        $occurFieldArr['maximumelevationinmeters'] = array('header' => 'maximumElevationInMeters', 'sql' => 'o.maximumelevationinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:maximumElevationInMeters');
        $occurFieldArr['minimumdepthinmeters'] = array('header' => 'minimumDepthInMeters', 'sql' => 'o.minimumdepthinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:minimumDepthInMeters');
        $occurFieldArr['maximumdepthinmeters'] = array('header' => 'maximumDepthInMeters', 'sql' => 'o.maximumdepthinmeters', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:maximumDepthInMeters');
        $occurFieldArr['verbatimdepth'] = array('header' => 'verbatimDepth', 'sql' => 'o.verbatimdepth', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimDepth');
        $occurFieldArr['verbatimelevation'] = array('header' => 'verbatimElevation', 'sql' => 'o.verbatimelevation', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:verbatimElevation');
        $occurFieldArr['disposition'] = array('header' => 'disposition', 'sql' => 'o.disposition', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:disposition');
        $occurFieldArr['language'] = array('header' => 'language', 'sql' => 'o.`language`', 'definition' => 'https://dwc.tdwg.org/terms/#dc:language');
        $occurFieldArr['modified'] = array('header' => 'modified', 'sql' => 'IFNULL(o.modified, o.datelastmodified) AS modified', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:modified');
        $occurFieldArr['license'] = array('header' => 'license', 'sql' => 'c.rights AS license', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:license');
        $occurFieldArr['rightsholder'] = array('header' => 'rightsHolder', 'sql' => 'c.rightsholder', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:rightsHolder');
        $occurFieldArr['accessrights'] = array('header' => 'accessRights', 'sql' => 'c.accessrights', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:accessRights');
        $occurFieldArr['references'] = array('header' => 'references', 'sql' => '"" AS t_references', 'definition' => 'https://dwc.tdwg.org/terms/#dcterms:references');
        $occurFieldArr['footprintwkt'] = array('header' => 'footprintWKT', 'sql' => 'o.footprintwkt', 'definition' => 'https://dwc.tdwg.org/terms/#dwc:footprintWKT');
        $occurFieldArr['datelastmodified'] = array('header' => 'dateLastModified', 'sql' => 'o.datelastmodified', 'definition' => 'https://dwc.tdwg.org/list/#dwc_dateLastModified');
        $occurFieldArr['providermanagedid'] = array('header' => 'providerManagedID', 'sql' => 'o.occid AS providermanagedid', 'definition' => 'https://ac.tdwg.org/termlist/#ac_providerManagedID');
        return $occurFieldArr;
    }
}
