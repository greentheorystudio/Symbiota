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

    public function createCollectionMetadataFiles($zipArchive, $targetPath, $archiveGUID, $options, $collectionData, $urlPathPrefix): array
    {
        foreach($collectionData as $collid => $collArr){
            $filename = $options['schema'] === 'dwc' ? $collArr['collectionguid'] : $collid;
            $directoryName = $options['schema'] === 'dwc' ? 'datasets' : 'collections';
            $outputFilename = $filename . '.xml';
            $outputPath = $targetPath . '/' . $outputFilename;
            $archivePath = $directoryName . '/' . basename($outputPath);
            $newDoc = $this->getCollectionMetadataXml($collectionData, $urlPathPrefix, $archiveGUID);
            $newDoc->formatOutput = true;
            FileSystemService::saveDomDocument($newDoc, $outputPath);
            FileSystemService::addFileToZipArchive($zipArchive, $outputPath, $archivePath);
            $collectionData[$collid]['xml-filepath'] = $outputPath;
            $collectionData[$collid]['xml-archivepath'] = $archivePath;
        }
        return $collectionData;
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
                $collectionData = $this->createCollectionMetadataFiles($zipArchive, $targetPath, $archiveGUID, $options, $collectionData, $urlPathPrefix);
                $metadataFilePath = $this->createMetadataFile($targetPath, $archiveGUID, $options, $searchTermsArr, $collectionData);
                if($metadataFilePath){
                    FileSystemService::addFileToZipArchive($zipArchive, $metadataFilePath);
                }
                FileSystemService::closeZipArchive($zipArchive);
                foreach($dataFilepathArr as $path){
                    if($path['filepath']){
                        FileSystemService::deleteFile($path['filepath']);
                    }
                }
                foreach($collectionData as $collArr){
                    if(array_key_exists('xml-filepath', $collArr) && $collArr['xml-filepath']){
                        FileSystemService::deleteFile($collArr['xml-filepath']);
                    }
                }
            }
        }
        return $archiveFilePath;
    }

    public function createMetadataFile($targetPath, $archiveGUID, $options, $searchTermsArr, $collectionData): string
    {
        $outputFilename = 'metadata.xml';
        $outputPath = $targetPath . '/' . $outputFilename;
        $newDoc = FileSystemService::initializeNewDomDocument();
        $newDoc->formatOutput = true;
        $rootElem = $newDoc->createElement('eml:eml');
        $rootElem->setAttribute('xmlns:eml','https://eml.ecoinformatics.org/eml-2.2.0');
        $rootElem->setAttribute('xmlns:xsi','http://www.w3.org/2001/XMLSchema-instance');
        $rootElem->setAttribute('xsi:schemaLocation','https://eml.ecoinformatics.org/eml-2.2.0 https://rs.gbif.org/schema/eml-gbif-profile/1.3/eml.xsd');
        $rootElem->setAttribute('packageId', $archiveGUID);
        $rootElem->setAttribute('system', SanitizerService::getFullUrlPathPrefix());
        $rootElem->setAttribute('scope','system');
        $rootElem->setAttribute('xml:lang','en');
        $newDoc->appendChild($rootElem);
        $datasetElem = $newDoc->createElement('dataset');
        $rootElem->appendChild($datasetElem);
        $titleElem = $newDoc->createElement('title');
        $titleElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' Data Download ' . $archiveGUID));
        $datasetElem->appendChild($titleElem);
        $creatorElem = $newDoc->createElement('creator');
        $creatorIndNameElem = $newDoc->createElement('individualName');
        $creatorSurNameElem = $newDoc->createElement('surName');
        $creatorSurNameElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' Download Service'));
        $creatorIndNameElem->appendChild($creatorSurNameElem);
        $creatorElem->appendChild($creatorIndNameElem);
        $creatorEmailElem = $newDoc->createElement('electronicMailAddress');
        $creatorEmailElem->appendChild($newDoc->createTextNode($GLOBALS['ADMIN_EMAIL']));
        $creatorElem->appendChild($creatorEmailElem);
        $datasetElem->appendChild($creatorElem);
        $metaElem = $newDoc->createElement('metadataProvider');
        $metaIndNameElem = $newDoc->createElement('individualName');
        $metaSurNameElem = $newDoc->createElement('surName');
        $metaSurNameElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' Download Service'));
        $metaIndNameElem->appendChild($metaSurNameElem);
        $metaElem->appendChild($metaIndNameElem);
        $metaEmailElem = $newDoc->createElement('electronicMailAddress');
        $metaEmailElem->appendChild($newDoc->createTextNode($GLOBALS['ADMIN_EMAIL']));
        $metaElem->appendChild($metaEmailElem);
        $datasetElem->appendChild($metaElem);
        $pubElem = $newDoc->createElement('pubDate');
        $pubElem->appendChild($newDoc->createTextNode(date('Y-m-d')));
        $datasetElem->appendChild($pubElem);
        $langStr = 'eng';
        $langElem = $newDoc->createElement('language');
        $langElem->appendChild($newDoc->createTextNode($langStr));
        $datasetElem->appendChild($langElem);
        $abstractElem = $newDoc->createElement('abstract');
        $abstractElem->appendChild($newDoc->createElement('br'));
        if((int)$searchTermsArr['collid'] > 0){
            if((new SearchService)->getCollectionDataDownloadSearch($searchTermsArr)){
                $abstractElem->appendChild($newDoc->createTextNode('The entire data download for ' . $collectionData[$searchTermsArr['collid']]['collectionname']));
            }
            else{
                $abstractElem->appendChild($newDoc->createTextNode('A subset of the data for ' . $collectionData[$searchTermsArr['collid']]['collectionname'] . ' matching the query:'));
                $abstractElem->appendChild($newDoc->createElement('br'));
                $abstractElem->appendChild($newDoc->createTextNode(json_encode($searchTermsArr, JSON_PRETTY_PRINT)));
            }
        }
        else{
            $abstractElem->appendChild($newDoc->createTextNode('A dataset containing all data available in the ' . $GLOBALS['DEFAULT_TITLE'] . ' portal matching the query:'));
            $abstractElem->appendChild($newDoc->createElement('br'));
            $abstractElem->appendChild($newDoc->createTextNode(json_encode($searchTermsArr, JSON_PRETTY_PRINT)));
        }
        $abstractElem->appendChild($newDoc->createElement('br'));
        $datasetElem->appendChild($abstractElem);
        $contactElem = $newDoc->createElement('contact');
        $contactIndNameElem = $newDoc->createElement('individualName');
        $contactSurNameElem = $newDoc->createElement('surName');
        $contactSurNameElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' Download Service'));
        $contactIndNameElem->appendChild($contactSurNameElem);
        $contactElem->appendChild($contactIndNameElem);
        $contactEmailElem = $newDoc->createElement('electronicMailAddress');
        $contactEmailElem->appendChild($newDoc->createTextNode($GLOBALS['ADMIN_EMAIL']));
        $contactElem->appendChild($contactEmailElem);
        $datasetElem->appendChild($contactElem);
        $addMetaElem = $newDoc->createElement('additionalMetadata');
        $includedCollElem = $newDoc->createElement(($options['schema'] === 'dwc' ? 'constituentDatasets' : 'constituentCollections'));
        foreach($collectionData as $collid => $collArr){
            $constituentElem = $newDoc->createElement(($options['schema'] === 'dwc' ? 'constituentDataset' : 'constituentCollection'));
            $constituentElem->setAttribute(($options['schema'] === 'dwc' ? 'datasetid' : 'collid'), ($options['schema'] === 'dwc' ? $collArr['collectionguid'] : $collid));
            $constituentNameElem = $newDoc->createElement('name');
            $constituentNameElem->appendChild($newDoc->createTextNode($collArr['collectionname']));
            $constituentElem->appendChild($constituentNameElem);
            $constituentMetaElem = $newDoc->createElement('metadataFile');
            $constituentMetaLocElem = $newDoc->createElement('location');
            $constituentMetaLocElem->appendChild($newDoc->createTextNode($collArr['xml-archivepath']));
            $constituentMetaElem->appendChild($constituentMetaLocElem);
            $constituentElem->appendChild($constituentMetaElem);
            $includedCollElem->appendChild($constituentElem);
        }
        $addMetaElem->appendChild($includedCollElem);
        $rootElem->appendChild($addMetaElem);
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

    public function getCollectionMetadataContent($collid): bool|string
    {
        $collectionData = (new Collections)->getCollectionInfoArr($collid);
        $urlPathPrefix = SanitizerService::getFullUrlPathPrefix();
        return $this->getCollectionMetadataXml($collectionData, $urlPathPrefix)->saveXML();
    }

    public function getCollectionMetadataXml($collectionData, $urlPathPrefix, $uuid = null): DOMDocument
    {
        $documentUuid = $uuid ?: UuidService::getUuidV4();
        $emlArr = $this->getFormattedCollectionMetadataArr($collectionData);
        $usageTermArr = Configurations::getRightsTermData($emlArr['intellectualRights']);
        $newDoc = FileSystemService::initializeNewDomDocument();
        $rootElem = $newDoc->createElement('eml:eml');
        $rootElem->setAttribute('xmlns:eml','https://eml.ecoinformatics.org/eml-2.2.0');
        $rootElem->setAttribute('xmlns:xsi','http://www.w3.org/2001/XMLSchema-instance');
        $rootElem->setAttribute('xsi:schemaLocation','https://eml.ecoinformatics.org/eml-2.2.0 https://rs.gbif.org/schema/eml-gbif-profile/1.3/eml.xsd');
        $rootElem->setAttribute('packageId', $documentUuid);
        $rootElem->setAttribute('system', SanitizerService::getFullUrlPathPrefix());
        $rootElem->setAttribute('scope','system');
        $rootElem->setAttribute('xml:lang','en');
        $newDoc->appendChild($rootElem);
        $datasetElem = $newDoc->createElement('dataset');
        $rootElem->appendChild($datasetElem);
        if(array_key_exists('alternateIdentifier', $emlArr)){
            $altIdElem = $newDoc->createElement('alternateIdentifier');
            $altIdElem->appendChild($newDoc->createTextNode($emlArr['alternateIdentifier']));
            $datasetElem->appendChild($altIdElem);
        }
        if(array_key_exists('title',$emlArr)){
            $titleElem = $newDoc->createElement('title');
            $titleElem->appendChild($newDoc->createTextNode($emlArr['title']));
            $datasetElem->appendChild($titleElem);
        }
        $creatorElem = $newDoc->createElement('creator');
        $creatorElem->setAttribute('id', $GLOBALS['PORTAL_GUID']);
        $creatorOrgNameElem = $newDoc->createElement('organizationName');
        $creatorOrgNameElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE']));
        $creatorElem->appendChild($creatorOrgNameElem);
        $creatorEmailElem = $newDoc->createElement('electronicMailAddress');
        $creatorEmailElem->appendChild($newDoc->createTextNode($GLOBALS['ADMIN_EMAIL']));
        $creatorElem->appendChild($creatorEmailElem);
        $creatorUrlElem = $newDoc->createElement('onlineUrl');
        $creatorUrlElem->appendChild($newDoc->createTextNode($urlPathPrefix . '/index.php'));
        $creatorElem->appendChild($creatorUrlElem);
        $datasetElem->appendChild($creatorElem);
        $metadataProviderElem = $newDoc->createElement('metadataProvider');
        $metadataProviderOrgNameElem = $newDoc->createElement('organizationName');
        $metadataProviderOrgNameElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE']));
        $metadataProviderElem->appendChild($metadataProviderOrgNameElem);
        $metadataProviderEmailElem = $newDoc->createElement('electronicMailAddress');
        $metadataProviderEmailElem->appendChild($newDoc->createTextNode($GLOBALS['ADMIN_EMAIL']));
        $metadataProviderElem->appendChild($metadataProviderEmailElem);
        $metadataProviderUrlElem = $newDoc->createElement('onlineUrl');
        $metadataProviderUrlElem->appendChild($newDoc->createTextNode($urlPathPrefix . '/index.php'));
        $metadataProviderElem->appendChild($metadataProviderUrlElem);
        $datasetElem->appendChild($metadataProviderElem);
        $pubElem = $newDoc->createElement('pubDate');
        $pubElem->appendChild($newDoc->createTextNode(date('Y-m-d')));
        $datasetElem->appendChild($pubElem);
        $langStr = 'eng';
        if(array_key_exists('language', $emlArr) && $emlArr['language']) {
            $langStr = $emlArr['language'];
        }
        $langElem = $newDoc->createElement('language');
        $langElem->appendChild($newDoc->createTextNode($langStr));
        $datasetElem->appendChild($langElem);
        if(array_key_exists('description', $emlArr) && $emlArr['description']){
            $abstractElem = $newDoc->createElement('abstract');
            $paraElem = $newDoc->createElement('para');
            $paraElem->appendChild($newDoc->createTextNode($emlArr['description']));
            $abstractElem->appendChild($paraElem);
            $datasetElem->appendChild($abstractElem);
        }
        if(array_key_exists('contact', $emlArr)){
            $contactElem = $newDoc->createElement('contact');
            foreach($emlArr['contact'] as $contactKey => $contactValue){
                if($contactKey !== 'addr'){
                    $conElem = $newDoc->createElement($contactKey);
                    $conElem->appendChild($newDoc->createTextNode(($contactValue ?: '')));
                    $contactElem->appendChild($conElem);
                }
            }
            if(isset($emlArr['contact']['addr'])){
                $addressElem = $newDoc->createElement('address');
                foreach($emlArr['contact']['addr'] as $aKey => $aVal){
                    $childAddrElem = $newDoc->createElement($aKey);
                    $childAddrElem->appendChild($newDoc->createTextNode($aVal));
                    $addressElem->appendChild($childAddrElem);
                }
                $contactElem->appendChild($addressElem);
            }
            $datasetElem->appendChild($contactElem);
        }
        if(array_key_exists('associatedParty', $emlArr)){
            $assocElem = $newDoc->createElement('associatedParty');
            foreach($emlArr['associatedParty'] as $assocKey => $assocValue){
                if($assocKey !== 'address'){
                    $assocSubElem = $newDoc->createElement($assocKey);
                    $assocSubElem->appendChild($newDoc->createTextNode(($assocValue ?: '')));
                    $assocElem->appendChild($assocSubElem);
                }
            }
            if(isset($emlArr['associatedParty']['address'])){
                $addressElem = $newDoc->createElement('address');
                foreach($emlArr['associatedParty']['address'] as $aKey => $aVal){
                    $childAddrElem = $newDoc->createElement($aKey);
                    $childAddrElem->appendChild($newDoc->createTextNode($aVal));
                    $addressElem->appendChild($childAddrElem);
                }
                $assocElem->appendChild($addressElem);
            }
            $datasetElem->appendChild($assocElem);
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
        $providerElem = $newDoc->createElement('provider');
        $dateElem = $newDoc->createElement('dateStamp');
        $dateElem->appendChild($newDoc->createTextNode(date('c')));
        $providerElem->appendChild($dateElem);
        $citeElem = $newDoc->createElement('citation');
        $citeElem->appendChild($newDoc->createTextNode($GLOBALS['DEFAULT_TITLE'] . ' Data Download ' . $documentUuid));
        $citeElem->setAttribute('identifier', $documentUuid);
        $providerElem->appendChild($citeElem);
        $physicalElem = $newDoc->createElement('physical');
        $physicalElem->appendChild($newDoc->createElement('characterEncoding', 'UTF-8'));
        $dfElem = $newDoc->createElement('dataFormat');
        $edfElem = $newDoc->createElement('externallyDefinedFormat');
        $dfElem->appendChild($edfElem);
        $edfElem->appendChild($newDoc->createElement('formatName','web service'));
        $physicalElem->appendChild($dfElem);
        $providerElem->appendChild($physicalElem);
        if(array_key_exists('collMetadata', $emlArr)){
            $abstractStr = '';
            if(isset($emlArr['collMetadata']['abstract']) && $emlArr['collMetadata']['abstract']){
                $abstractStr = $emlArr['collMetadata']['abstract'];
                unset($emlArr['collMetadata']['abstract']);
            }
            foreach($emlArr['collMetadata'] as $metaKey => $metaValue){
                if($metaKey !== 'attr'){
                    $metaElem = $newDoc->createElement($metaKey);
                    $metaElem->appendChild($newDoc->createTextNode(($metaValue ?: '')));
                    $providerElem->appendChild($metaElem);
                }
            }
            if($abstractStr){
                $abstractElem = $newDoc->createElement('abstract');
                $abstractElem2 = $newDoc->createElement('para');
                $abstractElem2->appendChild($newDoc->createTextNode($abstractStr));
                $abstractElem->appendChild($abstractElem2);
                $providerElem->appendChild($abstractElem);
            }
        }
        $metaElem = $newDoc->createElement('metadata');
        $metaElem->appendChild($providerElem);
        $addMetaElem = $newDoc->createElement('additionalMetadata');
        $addMetaElem->appendChild($metaElem);
        $rootElem->appendChild($addMetaElem);
        return $newDoc;
    }

    public function getFormattedCollectionMetadataArr($collectionData): array
    {
        $emlArr = array();
        $urlPathPrefix = SanitizerService::getFullUrlPathPrefix();
        $emlArr['alternateIdentifier'] = $urlPathPrefix . '/collections/misc/collprofiles.php?collid=' . $collectionData['collid'];
        $emlArr['title'] = $collectionData['collectionname'];
        $emlArr['description'] = $collectionData['fulldescription'];
        $emlArr['contact']['individualName'] = $collectionData['contact'];
        $emlArr['contact']['organizationName'] = $collectionData['collectionname'];
        $emlArr['contact']['electronicMailAddress'] = $collectionData['email'];
        $emlArr['contact']['onlineUrl'] = $collectionData['homepage'];
        $emlArr['contact']['addr']['deliveryPoint'] = $collectionData['address1'] . ($collectionData['address2'] ? ', ' . $collectionData['address2'] : '');
        $emlArr['contact']['addr']['city'] = $collectionData['city'];
        $emlArr['contact']['addr']['administrativeArea'] = $collectionData['stateprovince'];
        $emlArr['contact']['addr']['postalCode'] = $collectionData['postalcode'];
        $emlArr['contact']['addr']['country'] = $collectionData['country'];
        $emlArr['intellectualRights'] = $collectionData['rights'];
        $emlArr['associatedParty']['organizationName'] = $collectionData['collectionname'];
        $emlArr['associatedParty']['individualName'] = $collectionData['contact'];
        $emlArr['associatedParty']['positionName'] = 'Collection Manager';
        $emlArr['associatedParty']['role'] = 'CONTENT_PROVIDER';
        $emlArr['associatedParty']['electronicMailAddress'] = $collectionData['email'];
        if($collectionData['stateprovince']){
            $emlArr['associatedParty']['address']['deliveryPoint'] = $collectionData['address1'];
            if($collectionData['address2']) {
                $emlArr['associatedParty']['address']['deliveryPoint'] = $collectionData['address2'];
            }
            $emlArr['associatedParty']['address']['city'] = $collectionData['city'];
            $emlArr['associatedParty']['address']['administrativeArea'] = $collectionData['stateprovince'];
            $emlArr['associatedParty']['address']['postalCode'] = $collectionData['postalcode'];
            $emlArr['associatedParty']['address']['country'] = $collectionData['country'];
        }
        $emlArr['collMetadata']['attr']['identifier'] = $collectionData['collectionguid'];
        $emlArr['collMetadata']['attr']['id'] = $collectionData['collid'];
        $emlArr['collMetadata']['alternateIdentifier'] = $urlPathPrefix . '/collections/misc/collprofiles.php?collid=' . $collectionData['collid'];
        $emlArr['collMetadata']['parentCollectionIdentifier'] = $collectionData['institutioncode'];
        $emlArr['collMetadata']['collectionIdentifier'] = $collectionData['collectioncode'];
        $emlArr['collMetadata']['collectionName'] = $collectionData['collectionname'];
        if($collectionData['icon']){
            if(strncmp($collectionData['icon'], '/', 1) === 0){
                $collectionData['icon'] = $urlPathPrefix . $collectionData['icon'];
            }
            $emlArr['collMetadata']['resourceLogoUrl'] = $collectionData['icon'];
        }
        $emlArr['collMetadata']['onlineUrl'] = $collectionData['homepage'];
        $emlArr['collMetadata']['intellectualRights'] = $collectionData['rights'];
        if($collectionData['rightsholder']) {
            $emlArr['collMetadata']['additionalInfo'] = $collectionData['rightsholder'];
        }
        if($collectionData['usageterm']) {
            $emlArr['collMetadata']['additionalInfo'] = $collectionData['usageterm'];
        }
        $emlArr['collMetadata']['abstract'] = $collectionData['fulldescription'];
        return $emlArr;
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
