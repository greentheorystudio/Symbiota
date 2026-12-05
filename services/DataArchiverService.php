<?php
include_once(__DIR__ . '/../models/Collections.php');
include_once(__DIR__ . '/../models/Configurations.php');
include_once(__DIR__ . '/../models/Permissions.php');
include_once(__DIR__ . '/DarwinCoreFieldDefinitionService.php');
include_once(__DIR__ . '/DataDownloadService.php');
include_once(__DIR__ . '/DbService.php');
include_once(__DIR__ . '/FileSystemService.php');
include_once(__DIR__ . '/SanitizerService.php');
include_once(__DIR__ . '/SearchService.php');
include_once(__DIR__ . '/UuidService.php');

class DataArchiverService {

    private ?mysqli $conn;

    public function __construct(){
        $connection = new DbService();
        $this->conn = $connection->getConnection();
    }

    public function __destruct(){
        $this->conn->close();
    }

    public function createDataArchive($idArr, $searchTermsArr, $options): string
    {
        $archiveFilePath = '';
        $dataFilepathArr = array(
            'occurrence' => array('filepath' => null, 'fields' => array()),
            'event' => array('filepath' => null, 'fields' => array()),
            'location' => array('filepath' => null, 'fields' => array()),
            'determination' => array('filepath' => null, 'fields' => array()),
            'media' => array('filepath' => null, 'fields' => array()),
            'genetic' => array('filepath' => null, 'fields' => array()),
            'occurrence-mof' => array('filepath' => null, 'fields' => array()),
            'event-mof' => array('filepath' => null, 'fields' => array()),
            'location-mof' => array('filepath' => null, 'fields' => array())
        );
        $targetPath = FileSystemService::getTempDownloadUploadPath();
        $urlPathPrefix = SanitizerService::getFullUrlPathPrefix();
        if($targetPath && (count($idArr['occid']) > 0 || count($idArr['eventid']) > 0 || count($idArr['locationid']) > 0)){
            $collectionData = (new Collections)->getCollectionDataFromCollidArr($idArr['collid']);
            $rareSpCollidAccessArr = (new Permissions)->getUserRareSpCollidAccessArr();
            $archiveGUID = UuidService::getUuidV4();
            $archiveFilename = $options['filename'] . $archiveGUID . '.zip';
            $archiveFilePath = $targetPath . '/' . $archiveFilename;
            $zipArchive = FileSystemService::initializeNewZipArchive();
            if(FileSystemService::createNewZipArchive($zipArchive, $archiveFilePath)){
                if(count($idArr['occid']) > 0){
                    $data = (new DataDownloadService)->writeArchiveOccurrenceFile($targetPath, $collectionData, $urlPathPrefix, $rareSpCollidAccessArr, $idArr['occid'], $options);
                    if($data['filepath']){
                        $dataFilepathArr['occurrence']['filepath'] = $data['filepath'];
                        $dataFilepathArr['occurrence']['fields'] = $data['fields'];
                        FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['occurrence']['filepath']);
                    }
                    if($options['media']){
                        $data = (new DataDownloadService)->writeArchiveMediaFile($targetPath, $idArr['occid'], $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['media']['filepath'] = $data['filepath'];
                            $dataFilepathArr['media']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['media']['filepath'], ('extensions/' . basename($dataFilepathArr['media']['filepath'])));
                        }
                    }
                    if($options['identifications']){
                        $data = (new DataDownloadService)->writeArchiveDeterminationFile($targetPath, $idArr['occid'], $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['determination']['filepath'] = $data['filepath'];
                            $dataFilepathArr['determination']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['determination']['filepath'], ('extensions/' . basename($dataFilepathArr['determination']['filepath'])));
                        }
                    }
                    if($options['genetic']){
                        $data = (new DataDownloadService)->writeArchiveGeneticFile($targetPath, $idArr['occid'], $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['genetic']['filepath'] = $data['filepath'];
                            $dataFilepathArr['genetic']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['genetic']['filepath'], ('extensions/' . basename($dataFilepathArr['genetic']['filepath'])));
                        }
                    }
                    if($options['mof']){
                        $data = (new DataDownloadService)->writeArchiveMofFile('occurrence', $targetPath, $idArr['occid'], $collectionData, $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['occurrence-mof']['filepath'] = $data['filepath'];
                            $dataFilepathArr['occurrence-mof']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['occurrence-mof']['filepath'], ('extensions/' . basename($dataFilepathArr['occurrence-mof']['filepath'])));
                        }
                    }
                }
                if(count($idArr['eventid']) > 0){
                    $data = (new DataDownloadService)->writeArchiveEventsFile($targetPath, $rareSpCollidAccessArr, $idArr['eventid'], $options);
                    if($data['filepath']){
                        $dataFilepathArr['event']['filepath'] = $data['filepath'];
                        $dataFilepathArr['event']['fields'] = $data['fields'];
                        FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['event']['filepath']);
                    }
                    if($options['mof']){
                        $data = (new DataDownloadService)->writeArchiveMofFile('event', $targetPath, $idArr['eventid'], $collectionData, $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['event-mof']['filepath'] = $data['filepath'];
                            $dataFilepathArr['event-mof']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['event-mof']['filepath'], ('extensions/' . basename($dataFilepathArr['event-mof']['filepath'])));
                        }
                    }
                }
                if(count($idArr['locationid']) > 0){
                    $data = (new DataDownloadService)->writeArchiveLocationsFile($targetPath, $rareSpCollidAccessArr, $idArr['locationid'], $options);
                    if($data['filepath']){
                        $dataFilepathArr['location']['filepath'] = $data['filepath'];
                        $dataFilepathArr['location']['fields'] = $data['fields'];
                        FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['location']['filepath']);
                    }
                    if($options['mof']){
                        $data = (new DataDownloadService)->writeArchiveMofFile('location', $targetPath, $idArr['locationid'], $collectionData, $options, $rareSpCollidAccessArr);
                        if($data['filepath']){
                            $dataFilepathArr['location-mof']['filepath'] = $data['filepath'];
                            $dataFilepathArr['location-mof']['fields'] = $data['fields'];
                            FileSystemService::addFileToZipArchive($zipArchive, $dataFilepathArr['location-mof']['filepath'], ('extensions/' . basename($dataFilepathArr['location-mof']['filepath'])));
                        }
                    }
                }
                $metaFilePath = $this->createMetaFile($targetPath, $urlPathPrefix, $dataFilepathArr, $options);
                if($metaFilePath){
                    FileSystemService::addFileToZipArchive($zipArchive, $metaFilePath);
                }
                $metadataFilePath = $this->createMetadataFile($targetPath, $archiveGUID, $searchTermsArr, $collectionData);
                if($metadataFilePath){
                    FileSystemService::addFileToZipArchive($zipArchive, $metadataFilePath);
                }
                FileSystemService::closeZipArchive($zipArchive);
                foreach($dataFilepathArr as $path){
                    if($path['filepath']){
                        FileSystemService::deleteFile($path['filepath']);
                    }
                }
            }
        }
        return $archiveFilePath;
    }

    public function createMetadataFile($targetPath, $archiveGUID, $searchTermsArr, $collectionData): string
    {
        $outputFilename = 'metadata.xml';
        $outputPath = $targetPath . '/' . $outputFilename;
        $newDoc = $this->getMetadataDomDoc($collectionData);
        $newDoc->formatOutput = true;
        FileSystemService::saveDomDocument($newDoc, $outputPath);
        return $outputPath;
    }

    public function createMetaFile($targetPath, $urlPathPrefix, $filepathArr, $options): string
    {
        $outputFilename = 'meta.xml';
        $outputPath = $targetPath . '/' . $outputFilename;
        $newDoc = FileSystemService::initializeNewDomDocument();
        $newDoc->formatOutput = true;
        $rootElem = $newDoc->createElement('archive');
        $rootElem->setAttribute('metadata', 'metadata.xml');
        $rootElem->setAttribute('xmlns', 'http://rs.tdwg.org/dwc/text/');
        $rootElem->setAttribute('metadata', 'metadata.xml');
        $newDoc->appendChild($rootElem);
        if($filepathArr['event']['filepath']){
            $this->setMetaFileCoreData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/Event', 'events.csv', $filepathArr['event']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['location']['filepath']){
            $this->setMetaFileCoreData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/Location', 'locations.csv', $filepathArr['location']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['occurrence']['filepath']){
            $this->setMetaFileCoreData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/Occurrence', 'occurrences.csv', $filepathArr['occurrence']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['genetic']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'http://rs.gbif.org/terms/1.0/DNADerivedData', 'extensions/dnaderiveddata.csv', $filepathArr['genetic']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['determination']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/Identification', 'extensions/identifications.csv', $filepathArr['determination']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['media']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'https://www.dublincore.org/specifications/dublin-core/dcmi-terms', 'extensions/multimedia.csv', $filepathArr['media']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['event-mof']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/MeasurementOrFact', 'extensions/event-measurementorfact.csv', $filepathArr['event-mof']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['location-mof']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/MeasurementOrFact', 'extensions/location-measurementorfact.csv', $filepathArr['location-mof']['fields'], $options, $urlPathPrefix);
        }
        if($filepathArr['occurrence-mof']['filepath']) {
            $this->setMetaFileExtensionData($newDoc, $rootElem, 'http://rs.tdwg.org/dwc/terms/MeasurementOrFact', 'extensions/occurrence-measurementorfact.csv', $filepathArr['occurrence-mof']['fields'], $options, $urlPathPrefix);
        }
        FileSystemService::saveDomDocument($newDoc, $outputPath);
        return $outputPath;
    }

    public function getMetadataArr($collectionData): array
    {
        $emlArr = array();
        $urlPathPrefix = SanitizerService::getFullUrlPathPrefix();
        if(count($collectionData) === 1){
            $collId = key($collectionData);
            $cArr = $collectionData[$collId];
            $emlArr['alternateIdentifier'][] = $urlPathPrefix . '/collections/misc/collprofiles.php?collid=' . $collId;
            $emlArr['title'] = $cArr['collectionname'];
            $emlArr['description'] = $cArr['fulldescription'];
            $emlArr['contact']['individualName'] = $cArr['contact'];
            $emlArr['contact']['organizationName'] = $cArr['collectionname'];
            $emlArr['contact']['electronicMailAddress'] = $cArr['email'];
            $emlArr['contact']['onlineUrl'] = $cArr['homepage'];
            $emlArr['contact']['addr']['deliveryPoint'] = $cArr['address1'] . ($cArr['address2'] ? ', ' . $cArr['address2'] : '');
            $emlArr['contact']['addr']['city'] = $cArr['city'];
            $emlArr['contact']['addr']['administrativeArea'] = $cArr['stateprovince'];
            $emlArr['contact']['addr']['postalCode'] = $cArr['postalcode'];
            $emlArr['contact']['addr']['country'] = $cArr['country'];
            $emlArr['intellectualRights'] = $cArr['rights'];
        }
        else{
            $emlArr['title'] = $GLOBALS['DEFAULT_TITLE'] . ' general data extract';
        }
        if(isset($GLOBALS['USER_DISPLAY_NAME'])){
            $emlArr['associatedParty'][0]['individualName'] = $GLOBALS['USER_DISPLAY_NAME'];
            $emlArr['associatedParty'][0]['role'] = 'CONTENT_PROVIDER';
        }
        if($GLOBALS['PORTAL_GUID']){
            $emlArr['creator'][0]['attr']['id'] = $GLOBALS['PORTAL_GUID'];
        }
        $emlArr['creator'][0]['organizationName'] = $GLOBALS['DEFAULT_TITLE'];
        $emlArr['creator'][0]['electronicMailAddress'] = $GLOBALS['ADMIN_EMAIL'];
        $emlArr['creator'][0]['onlineUrl'] = $urlPathPrefix . '/index.php';
        $emlArr['metadataProvider'][0]['organizationName'] = $GLOBALS['DEFAULT_TITLE'];
        $emlArr['metadataProvider'][0]['electronicMailAddress'] = $GLOBALS['ADMIN_EMAIL'];
        $emlArr['metadataProvider'][0]['onlineUrl'] = $urlPathPrefix . '/index.php';
        $emlArr['pubDate'] = date('Y-m-d');
        $cnt = 1;
        foreach($collectionData as $id => $collArr){
            $emlArr['associatedParty'][$cnt]['organizationName'] = $collArr['collectionname'];
            $emlArr['associatedParty'][$cnt]['individualName'] = $collArr['contact'];
            $emlArr['associatedParty'][$cnt]['positionName'] = 'Collection Manager';
            $emlArr['associatedParty'][$cnt]['role'] = 'CONTENT_PROVIDER';
            $emlArr['associatedParty'][$cnt]['electronicMailAddress'] = $collArr['email'];
            if($collArr['stateprovince']){
                $emlArr['associatedParty'][$cnt]['address']['deliveryPoint'] = $collArr['address1'];
                if($collArr['address2']) {
                    $emlArr['associatedParty'][$cnt]['address']['deliveryPoint'] = $collArr['address2'];
                }
                $emlArr['associatedParty'][$cnt]['address']['city'] = $collArr['city'];
                $emlArr['associatedParty'][$cnt]['address']['administrativeArea'] = $collArr['stateprovince'];
                $emlArr['associatedParty'][$cnt]['address']['postalCode'] = $collArr['postalcode'];
                $emlArr['associatedParty'][$cnt]['address']['country'] = $collArr['country'];
            }
            $emlArr['collMetadata'][$cnt]['attr']['identifier'] = $collArr['collectionguid'];
            $emlArr['collMetadata'][$cnt]['attr']['id'] = $id;
            $emlArr['collMetadata'][$cnt]['alternateIdentifier'] = $urlPathPrefix . '/collections/misc/collprofiles.php?collid=' . $id;
            $emlArr['collMetadata'][$cnt]['parentCollectionIdentifier'] = $collArr['institutioncode'];
            $emlArr['collMetadata'][$cnt]['collectionIdentifier'] = $collArr['collectioncode'];
            $emlArr['collMetadata'][$cnt]['collectionName'] = $collArr['collectionname'];
            if($collArr['icon']){
                if(strncmp($collArr['icon'], '/', 1) === 0){
                    $collArr['icon'] = $urlPathPrefix . $collArr['icon'];
                }
                $emlArr['collMetadata'][$cnt]['resourceLogoUrl'] = $collArr['icon'];
            }
            $emlArr['collMetadata'][$cnt]['onlineUrl'] = $collArr['homepage'];
            $emlArr['collMetadata'][$cnt]['intellectualRights'] = $collArr['rights'];
            if($collArr['rightsholder']) {
                $emlArr['collMetadata'][$cnt]['additionalInfo'] = $collArr['rightsholder'];
            }
            if($collArr['usageterm']) {
                $emlArr['collMetadata'][$cnt]['additionalInfo'] = $collArr['usageterm'];
            }
            $emlArr['collMetadata'][$cnt]['abstract'] = $collArr['fulldescription'];
            $cnt++;
        }
        return $emlArr;
    }

    public function getMetadataDomDoc($collectionData): DOMDocument
    {
        $emlArr = $this->getMetadataArr($collectionData);
        $usageTermArr = Configurations::getRightsTermData($emlArr['collMetadata'][1]['intellectualRights']);
        $newDoc = FileSystemService::initializeNewDomDocument();
        $rootElem = $newDoc->createElement('eml:eml');
        $rootElem->setAttribute('xmlns:eml','https://eml.ecoinformatics.org/eml-2.2.0');
        $rootElem->setAttribute('xmlns:xsi','http://www.w3.org/2001/XMLSchema-instance');
        $rootElem->setAttribute('xsi:schemaLocation','https://eml.ecoinformatics.org/eml-2.2.0');
        $rootElem->setAttribute('packageId', UuidService::getUuidV4());
        $rootElem->setAttribute('system', SanitizerService::getFullUrlPathPrefix());
        $rootElem->setAttribute('scope','system');
        $rootElem->setAttribute('xml:lang','en');
        $newDoc->appendChild($rootElem);
        $datasetElem = $newDoc->createElement('dataset');
        $rootElem->appendChild($datasetElem);
        if(array_key_exists('alternateIdentifier',$emlArr)){
            foreach($emlArr['alternateIdentifier'] as $v){
                $altIdElem = $newDoc->createElement('alternateIdentifier');
                $altIdElem->appendChild($newDoc->createTextNode($v));
                $datasetElem->appendChild($altIdElem);
            }
        }
        if(array_key_exists('title',$emlArr)){
            $titleElem = $newDoc->createElement('title');
            $titleElem->setAttribute('xml:lang','eng');
            $titleElem->appendChild($newDoc->createTextNode($emlArr['title']));
            $datasetElem->appendChild($titleElem);
        }
        if(array_key_exists('creator',$emlArr)){
            $createArr = $emlArr['creator'];
            foreach($createArr as $childArr){
                $creatorElem = $newDoc->createElement('creator');
                if(isset($childArr['attr'])){
                    $attrArr = $childArr['attr'];
                    unset($childArr['attr']);
                    foreach($attrArr as $atKey => $atValue){
                        $creatorElem->setAttribute($atKey, ($atValue ?: ''));
                    }
                }
                foreach($childArr as $k => $v){
                    $newChildElem = $newDoc->createElement($k);
                    $newChildElem->appendChild($newDoc->createTextNode($v));
                    $creatorElem->appendChild($newChildElem);
                }
                $datasetElem->appendChild($creatorElem);
            }
        }
        if(array_key_exists('metadataProvider',$emlArr)){
            $mdArr = $emlArr['metadataProvider'];
            foreach($mdArr as $childArr){
                $mdElem = $newDoc->createElement('metadataProvider');
                foreach($childArr as $k => $v){
                    $newChildElem = $newDoc->createElement($k);
                    $newChildElem->appendChild($newDoc->createTextNode($v));
                    $mdElem->appendChild($newChildElem);
                }
                $datasetElem->appendChild($mdElem);
            }
        }
        if(array_key_exists('pubDate',$emlArr) && $emlArr['pubDate']){
            $pubElem = $newDoc->createElement('pubDate');
            $pubElem->appendChild($newDoc->createTextNode($emlArr['pubDate']));
            $datasetElem->appendChild($pubElem);
        }
        $langStr = 'eng';
        if(array_key_exists('language',$emlArr) && $emlArr) {
            $langStr = $emlArr['language'];
        }
        $langElem = $newDoc->createElement('language');
        $langElem->appendChild($newDoc->createTextNode($langStr));
        $datasetElem->appendChild($langElem);
        if(array_key_exists('description',$emlArr) && $emlArr['description']){
            $abstractElem = $newDoc->createElement('abstract');
            $paraElem = $newDoc->createElement('para');
            $paraElem->appendChild($newDoc->createTextNode($emlArr['description']));
            $abstractElem->appendChild($paraElem);
            $datasetElem->appendChild($abstractElem);
        }
        if(array_key_exists('contact',$emlArr)){
            $contactArr = $emlArr['contact'];
            $contactElem = $newDoc->createElement('contact');
            $addrArr = array();
            if(isset($contactArr['addr'])){
                $addrArr = $contactArr['addr'];
                unset($contactArr['addr']);
            }
            foreach($contactArr as $contactKey => $contactValue){
                $conElem = $newDoc->createElement($contactKey);
                $conElem->appendChild($newDoc->createTextNode(($contactValue ?: '')));
                $contactElem->appendChild($conElem);
            }
            if(isset($contactArr['addr'])){
                $addressElem = $newDoc->createElement('address');
                foreach($addrArr as $aKey => $aVal){
                    $childAddrElem = $newDoc->createElement($aKey);
                    $childAddrElem->appendChild($newDoc->createTextNode($aVal));
                    $addressElem->appendChild($childAddrElem);
                }
                $contactElem->appendChild($addressElem);
            }
            $datasetElem->appendChild($contactElem);
        }
        if(array_key_exists('associatedParty',$emlArr)){
            $associatedPartyArr = $emlArr['associatedParty'];
            foreach($associatedPartyArr as $assocArr){
                $assocElem = $newDoc->createElement('associatedParty');
                $addrArr = array();
                if(isset($assocArr['address'])){
                    $addrArr = $assocArr['address'];
                    unset($assocArr['address']);
                }
                foreach($assocArr as $aKey => $aArr){
                    $childAssocElem = $newDoc->createElement($aKey);
                    $childAssocElem->appendChild($newDoc->createTextNode(($aArr ?: '')));
                    $assocElem->appendChild($childAssocElem);
                }
                if($addrArr){
                    $addrElem = $newDoc->createElement('address');
                    foreach($addrArr as $addrKey => $addrValue){
                        $childAddrElem = $newDoc->createElement($addrKey);
                        $childAddrElem->appendChild($newDoc->createTextNode($addrValue));
                        $addrElem->appendChild($childAddrElem);
                    }
                    $assocElem->appendChild($addrElem);
                }
                $datasetElem->appendChild($assocElem);
            }
        }
        if(array_key_exists('intellectualRights',$emlArr)){
            $rightsElem = $newDoc->createElement('intellectualRights');
            $paraElem = $newDoc->createElement('para');
            $paraElem->appendChild($newDoc->createTextNode('To the extent possible under law, the publisher has waived all rights to these data and has dedicated them to the '));
            $ulinkElem = $newDoc->createElement('ulink');
            $citetitleElem = $newDoc->createElement('citetitle');
            $citetitleElem->appendChild($newDoc->createTextNode(array_key_exists('title', $usageTermArr) ? $usageTermArr['title'] : ''));
            $ulinkElem->appendChild($citetitleElem);
            $ulinkElem->setAttribute('url', (array_key_exists('url', $usageTermArr) ? $usageTermArr['url'] : $emlArr['intellectualRights']));
            $paraElem->appendChild($ulinkElem);
            $paraElem->appendChild($newDoc->createTextNode(array_key_exists('def',$usageTermArr) ? $usageTermArr['def'] : ''));
            $rightsElem->appendChild($paraElem);
            $datasetElem->appendChild($rightsElem);
        }
        $symbElem = $newDoc->createElement('biosurv');
        $dateElem = $newDoc->createElement('dateStamp');
        $dateElem->appendChild($newDoc->createTextNode(date('c')));
        $symbElem->appendChild($dateElem);
        $id = UuidService::getUuidV4();
        $citeElem = $newDoc->createElement('citation');
        $citeElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' - ' . $id));
        $citeElem->setAttribute('identifier', $id);
        $symbElem->appendChild($citeElem);
        $physicalElem = $newDoc->createElement('physical');
        $physicalElem->appendChild($newDoc->createElement('characterEncoding', 'UTF-8'));
        $dfElem = $newDoc->createElement('dataFormat');
        $edfElem = $newDoc->createElement('externallyDefinedFormat');
        $dfElem->appendChild($edfElem);
        $edfElem->appendChild($newDoc->createElement('formatName','Darwin Core Archive'));
        $physicalElem->appendChild($dfElem);
        $symbElem->appendChild($physicalElem);
        if(array_key_exists('collMetadata', $emlArr)){
            foreach($emlArr['collMetadata'] as $collArr){
                $collElem = $newDoc->createElement('collection');
                if(isset($collArr['attr']) && $collArr['attr']){
                    $attrArr = $collArr['attr'];
                    unset($collArr['attr']);
                    foreach($attrArr as $attrKey => $attrValue){
                        $collElem->setAttribute($attrKey, ($attrValue ?: ''));
                    }
                }
                $abstractStr = '';
                if(isset($collArr['abstract']) && $collArr['abstract']){
                    $abstractStr = $collArr['abstract'];
                    unset($collArr['abstract']);
                }
                foreach($collArr as $collKey => $collValue){
                    $collElem2 = $newDoc->createElement($collKey);
                    if($collValue){
                        $collElem2->appendChild($newDoc->createTextNode($collValue));
                    }
                    $collElem->appendChild($collElem2);
                }
                if($abstractStr){
                    $abstractElem = $newDoc->createElement('abstract');
                    $abstractElem2 = $newDoc->createElement('para');
                    $abstractElem2->appendChild($newDoc->createTextNode($abstractStr));
                    $abstractElem->appendChild($abstractElem2);
                    $collElem->appendChild($abstractElem);
                }
                $symbElem->appendChild($collElem);
            }
        }
        $metaElem = $newDoc->createElement('metadata');
        $metaElem->appendChild($symbElem);
        $addMetaElem = $newDoc->createElement('additionalMetadata');
        $addMetaElem->appendChild($metaElem);
        $rootElem->appendChild($addMetaElem);
        return $newDoc;
    }

    public function getMetadataDomDocContent($collid): bool|string
    {
        $collectionData = array();
        $collectionData[$collid] = (new Collections)->getCollectionInfoArr($collid);
        return $this->getMetadataDomDoc($collectionData)->saveXML();
    }

    public function setMetaFileCoreData($xmlDoc, $rootElem, $xmlnsUri, $filename, $fieldData, $options, $urlPathPrefix): void
    {
        $coreElem = $xmlDoc->createElement('core');
        $coreElem->setAttribute('encoding', 'UTF-8');
        $coreElem->setAttribute('fieldsTerminatedBy', ',');
        $coreElem->setAttribute('linesTerminatedBy', '\n');
        $coreElem->setAttribute('fieldsEnclosedBy', '"');
        $coreElem->setAttribute('ignoreHeaderLines', '1');
        $coreElem->setAttribute('rowType', $xmlnsUri);
        $filesElem = $xmlDoc->createElement('files');
        $filesElem->appendChild($xmlDoc->createElement('location', $filename));
        $coreElem->appendChild($filesElem);
        if($options['schema'] === 'dwc'){
            $idElem = $xmlDoc->createElement('id');
            $idElem->setAttribute('index', '0');
            $coreElem->appendChild($idElem);
        }
        $datumElem = $xmlDoc->createElement('field');
        $datumElem->setAttribute('default', 'WGS84');
        $datumElem->setAttribute('term', 'https://dwc.tdwg.org/terms/#dwc:geodeticDatum');
        $coreElem->appendChild($datumElem);
        $fieldCnt = 0;
        foreach($fieldData as $data) {
            if($options['schema'] === 'dwc'){
                $uri = strncmp($data['definition'], '/', 1) === 0 ? ($urlPathPrefix . $data['definition']) : $data['definition'];
            }
            else{
                $uri = $urlPathPrefix . '/datatermindex.php?domain=' . $data['domain'] . '--' . $data['key'];
            }
            $fieldElem = $xmlDoc->createElement('field');
            $fieldElem->setAttribute('index', $fieldCnt);
            $fieldElem->setAttribute('term', $uri);
            $coreElem->appendChild($fieldElem);
            $fieldCnt++;
        }
        $rootElem->appendChild($coreElem);
    }

    public function setMetaFileExtensionData($xmlDoc, $rootElem, $xmlnsUri, $filename, $fieldData, $options, $urlPathPrefix): void
    {
        $extElem = $xmlDoc->createElement('extension');
        $extElem->setAttribute('encoding', 'UTF-8');
        $extElem->setAttribute('fieldsTerminatedBy', ',');
        $extElem->setAttribute('linesTerminatedBy', '\n');
        $extElem->setAttribute('fieldsEnclosedBy', '"');
        $extElem->setAttribute('ignoreHeaderLines', '1');
        $extElem->setAttribute('rowType', $xmlnsUri);
        $filesElem1 = $xmlDoc->createElement('files');
        $filesElem1->appendChild($xmlDoc->createElement('location', $filename));
        $extElem->appendChild($filesElem1);
        if($options['schema'] === 'dwc'){
            $coreIdElem = $xmlDoc->createElement('coreid');
            $coreIdElem->setAttribute('index', '0');
            $extElem->appendChild($coreIdElem);
        }
        $fieldCnt = 0;
        foreach($fieldData as $data) {
            if($options['schema'] === 'dwc'){
                $uri = strncmp($data['definition'], '/', 1) === 0 ? ($urlPathPrefix . $data['definition']) : $data['definition'];
            }
            else{
                $uri = $urlPathPrefix . '/datatermindex.php?domain=' . $data['domain'] . '--' . $data['key'];
            }
            $fieldElem = $xmlDoc->createElement('field');
            $fieldElem->setAttribute('index', $fieldCnt);
            $fieldElem->setAttribute('term', $uri);
            $extElem->appendChild($fieldElem);
            $fieldCnt++;
        }
        $rootElem->appendChild($extElem);
    }
}
