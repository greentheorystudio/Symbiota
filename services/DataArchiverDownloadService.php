<?php
include_once(__DIR__ . '/../models/Images.php');
include_once(__DIR__ . '/../models/Media.php');
include_once(__DIR__ . '/../models/OccurrenceCollectingEvents.php');
include_once(__DIR__ . '/../models/OccurrenceDeterminations.php');
include_once(__DIR__ . '/../models/OccurrenceGeneticLinks.php');
include_once(__DIR__ . '/../models/OccurrenceLocations.php');
include_once(__DIR__ . '/../models/OccurrenceMeasurementsOrFacts.php');
include_once(__DIR__ . '/../models/Occurrences.php');
include_once(__DIR__ . '/DarwinCoreFieldDefinitionService.php');
include_once(__DIR__ . '/DbService.php');
include_once(__DIR__ . '/FileSystemService.php');
include_once(__DIR__ . '/SearchService.php');

class DataArchiverDownloadService {

    private ?mysqli $conn;

    public function __construct(){
        $connection = new DbService();
        $this->conn = $connection->getConnection();
    }

    public function __destruct(){
        $this->conn->close();
    }

    public function getCsvDownloadFileHeaders($fieldData): array
    {
        $returnArr = array();
        foreach($fieldData as $field => $data){
            $header = $data['header'] ?: $field;
            $returnArr[] = $header;
        }
        return $returnArr;
    }

    public function getDownloadSqlSelectFields($fieldData, $schema, $alias, $fieldDataOnly = null): string
    {
        $returnStrArr = array();
        if($schema === 'dwc'){
            foreach($fieldData as $data){
                $returnStrArr[] = $data['sql'];
            }
        }
        else{
            $returnStrArr = (new DbService)->getSqlFieldNameArrFromFieldData($fieldData, $alias);
        }
        if(!$fieldDataOnly){
            $returnStrArr[] = 'o.collid';
            $returnStrArr[] = 'o.localitysecurity';
        }
        return count($returnStrArr) > 0 ? implode(', ', $returnStrArr) : '';
    }

    public function getOccurrenceDownloadSqlSelectFields($fieldData, $schema): string
    {
        $returnStrArr = array();
        if($schema === 'dwc'){
            $returnStrArr[] = 'o.occid';
            $returnStrArr[] = 'o.collid';
            $returnStrArr[] = 'o.localitysecurity';
            foreach($fieldData as $data){
                $returnStrArr[] = $data['sql'];
            }
        }
        else{
            $returnStrArr = (new DbService)->getSqlFieldNameArrFromFieldData($fieldData, 'o');
        }
        return count($returnStrArr) > 0 ? implode(', ', $returnStrArr) : '';
    }

    public function initializeCSVDownloadFile($fileHandler, $fieldData, $mofFieldArr = null): void
    {
        $fileHeaderArr = $this->getCsvDownloadFileHeaders($fieldData);
        if($mofFieldArr && count($mofFieldArr) > 0){
            $fileHeaderArr = [...$fileHeaderArr, ...$mofFieldArr];
        }
        FileSystemService::writeRowToCsv($fileHandler, $fileHeaderArr);
    }

    public function setMediaFileOutputData($row, $urlPathPrefix, $options): array
    {
        if(array_key_exists('identifier', $row) && $row['identifier'] && strncmp($row['identifier'], '/', 1) === 0) {
            $row['identifier'] = $urlPathPrefix . $row['identifier'];
        }
        if(strncmp($row['accessuri'], '/', 1) === 0) {
            $row['accessuri'] = $urlPathPrefix . $row['accessuri'];
        }
        if(array_key_exists('thumbnailaccessuri', $row) && $row['thumbnailaccessuri'] && strncmp($row['thumbnailaccessuri'], '/', 1) === 0) {
            $row['thumbnailaccessuri'] = $urlPathPrefix . $row['thumbnailaccessuri'];
        }
        if(array_key_exists('originalaccessuri', $row) && $row['originalaccessuri'] && strncmp($row['originalaccessuri'], '/', 1) === 0) {
            $row['originalaccessuri'] = $urlPathPrefix . $row['originalaccessuri'];
        }
        if(array_key_exists('goodqualityaccessuri', $row) && $row['goodqualityaccessuri'] && strncmp($row['goodqualityaccessuri'], '/', 1) === 0) {
            $row['goodqualityaccessuri'] = $urlPathPrefix . $row['goodqualityaccessuri'];
        }
        if($options['schema'] !== 'backup'){
            if($row['rights'] && strncasecmp($row['rights'], 'https://creativecommons.org', 27) === 0){
                $row['webstatement'] = $row['rights'];
                $row['rights'] = '';
                if(!$row['usageterms']){
                    if($row['webstatement'] === 'https://creativecommons.org/publicdomain/zero/1.0/'){
                        $row['usageterms'] = 'CC0 1.0 (Public-domain)';
                    }
                    elseif($row['webstatement'] === 'https://creativecommons.org/licenses/by/3.0/'){
                        $row['usageterms'] = 'CC BY (Attribution)';
                    }
                    elseif($row['webstatement'] === 'https://creativecommons.org/licenses/by-sa/3.0/'){
                        $row['usageterms'] = 'CC BY-SA (Attribution-ShareAlike)';
                    }
                    elseif($row['webstatement'] === 'https://creativecommons.org/licenses/by-nc/3.0/'){
                        $row['usageterms'] = 'CC BY-NC (Attribution-Non-Commercial)';
                    }
                    elseif($row['webstatement'] === 'https://creativecommons.org/licenses/by-nc-sa/3.0/'){
                        $row['usageterms'] = 'CC BY-NC-SA (Attribution-NonCommercial-ShareAlike)';
                    }
                }
            }
            if(!$row['usageterms']) {
                $row['usageterms'] = 'CC BY-NC-SA (Attribution-NonCommercial-ShareAlike)';
            }
        }
        $row['associatedspecimenreference'] = ((array_key_exists('occid', $row) && $row['occid']) ? ($urlPathPrefix . '/collections/individual/index.php?occid=' . $row['occid']) : '');
        if(!$row['format']){
            if(stripos($row['accessuri'], '.jpg') !== false || stripos($row['accessuri'], '.jpeg') !== false){
                $row['format'] = 'image/jpeg';
            }
            elseif(stripos($row['accessuri'], '.png') !== false){
                $row['format'] = 'image/png';
            }
            elseif(stripos($row['accessuri'], '.zc') !== false){
                $row['format'] = 'application/zc';
            }
            elseif(stripos($row['accessuri'], '.mp4') !== false){
                $row['format'] = 'video/mp4';
            }
            elseif(stripos($row['accessuri'], '.webm') !== false){
                $row['format'] = 'video/webm';
            }
            elseif(stripos($row['accessuri'], '.ogg') !== false){
                $row['format'] = 'video/ogg';
            }
            elseif(stripos($row['accessuri'], '.wav') !== false){
                $row['format'] = 'audio/wav';
            }
            elseif(stripos($row['accessuri'], '.mp3') !== false){
                $row['format'] = 'audio/mpeg';
            }
            else{
                $row['format'] = '';
            }
        }
        if(!$row['type']){
            if($row['format'] === 'image/jpeg' || $row['format'] === 'image/png'){
                $row['type'] = 'StillImage';
            }
            elseif($row['format'] === 'application/zc'){
                $row['type'] = 'Zipkey';
            }
            elseif($row['format'] === 'video/mp4' || $row['format'] === 'video/webm' || $row['format'] === 'video/ogg'){
                $row['type'] = 'MovingImage';
            }
            elseif($row['format'] === 'audio/wav' || $row['format'] === 'audio/mpeg'){
                $row['type'] = 'Sound';
            }
            else{
                $row['type'] = '';
            }
        }
        $row['metadatalanguage'] = 'en';
        return $row;
    }

    public function setOccurrenceDwcData($occurrenceData, $collectionData, $upperTaxonomyData, $urlPathPrefix): array
    {
        if($urlPathPrefix) {
            $occurrenceData['t_references'] = $urlPathPrefix . '/collections/individual/index.php?occid=' . $occurrenceData['occid'];
        }
        $managementType = $collectionData[$occurrenceData['collid']]['managementtype'];
        if($managementType === 'Live Data' && array_key_exists('collectionid', $occurrenceData) && !$occurrenceData['collectionid']) {
            $occurrenceData['collectionid'] = $collectionData[$occurrenceData['collid']]['collectionguid'];
        }
        if($upperTaxonomyData){
            $lcSciName = $occurrenceData['scientificname'] ? strtolower($occurrenceData['scientificname']) : '';
            $famStr = isset($occurrenceData['family']) ? strtolower($occurrenceData['family']) : '';
            $ordStr = isset($upperTaxonomyData[$famStr]['o']) ? strtolower($upperTaxonomyData[$famStr]['o']) : '';
            if(!$ordStr){
                $ordStr = $lcSciName;
            }
            $claStr = isset($upperTaxonomyData[$ordStr]['c']) ? strtolower($upperTaxonomyData[$ordStr]['c']) : '';
            if(!$claStr){
                $claStr = isset($upperTaxonomyData[$lcSciName]['c']) ? strtolower($upperTaxonomyData[$lcSciName]['c']) : '';
            }
            $phyStr = isset($upperTaxonomyData[$claStr]['p']) ? strtolower($upperTaxonomyData[$claStr]['p']) : '';
            if(!$phyStr){
                $phyStr = isset($upperTaxonomyData[$lcSciName]['p']) ? strtolower($upperTaxonomyData[$lcSciName]['p']) : '';
            }
            if($famStr && isset($upperTaxonomyData[$famStr]['o'])){
                $occurrenceData['t_order'] = $upperTaxonomyData[$famStr]['o'];
            }
            elseif($ordStr && $claStr){
                $occurrenceData['t_order'] = $occurrenceData['scientificname'];
            }
            if($ordStr && isset($upperTaxonomyData[$ordStr]['c'])){
                $occurrenceData['t_class'] = $upperTaxonomyData[$ordStr]['c'];
            }
            if($claStr && isset($upperTaxonomyData[$claStr]['p'])){
                $occurrenceData['t_phylum'] = $upperTaxonomyData[$claStr]['p'];
            }
            if($phyStr && isset($upperTaxonomyData[$phyStr]['k'])){
                $occurrenceData['t_kingdom'] = $upperTaxonomyData[$phyStr]['k'];
            }
        }
        return $occurrenceData;
    }

    public function setOccurrenceFileOutputData($fields, $row, $schema, $fieldData, $mofFieldArr = null, $mofData = null): array
    {
        $returnArr = array();
        foreach($fields as $val){
            $name = $val->name;
            if($schema === 'dwc'){
                if($name !== 'occid' && $name !== 'collid' && $name !== 'localitysecurity'){
                    $fieldName = $name;
                    if(str_contains($fieldName, 't_')){
                        $fieldName = str_replace('t_', '', $fieldName);
                    }
                    $header = $fieldData[$fieldName]['header'] ?: $fieldName;
                    $returnArr[$header] = $row[$name];
                }
            }
            else{
                $header = $fieldData[$name]['header'] ?: $name;
                $returnArr[$header] = $row[$name];
            }
        }
        if($mofFieldArr && $mofData && count($mofFieldArr) > 0){
            $occid = $schema === 'dwc' ? $row['providermanagedid'] : $row['occid'];
            foreach($mofFieldArr as $field){
                $value = '';
                if(array_key_exists($occid, $mofData['occurrence']) && array_key_exists($field, $mofData['occurrence'][$occid])){
                    $value = $mofData['occurrence'][$occid][$field];
                }
                elseif((int)$row['eventid'] > 0 && array_key_exists($row['eventid'], $mofData['event']) && array_key_exists($field, $mofData['event'][$row['eventid']])){
                    $value = $mofData['event'][$row['eventid']][$field];
                }
                elseif((int)$row['locationid'] > 0 && array_key_exists($row['locationid'], $mofData['location']) && array_key_exists($field, $mofData['location'][$row['locationid']])){
                    $value = $mofData['location'][$row['locationid']][$field];
                }
                $returnArr[$field] = $value;
            }
        }
        return $returnArr;
    }

    public function writeArchiveDeterminationFile($targetPath, $occidArr, $options, $rareSpCollidAccessArr): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = 'identifications.csv';
        $dataIncluded = false;
        if($targetPath && count($occidArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getDeterminationArr() : (new OccurrenceDeterminations)->getDeterminationFields();
            $sqlFrom = (new SearchService)->setFromSql($options['schema']);
            $sqlSelectFields = $this->getDownloadSqlSelectFields($fieldData, $options['schema'], 'd');
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchOccidArr = array_splice($occidArr, 0, 50000);
                if(count($batchOccidArr) > 0){
                    $sqlWhereCriteria = (new SearchService)->prepareOccurrenceWhereSql(['occidArr' => $batchOccidArr]);
                    $sqlWhere = (new SearchService)->setWhereSql($sqlWhereCriteria, $options['schema']);
                    $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ' ' . $sqlFrom . ' LEFT JOIN omoccurdeterminations AS d ON o.occid = d.occid ' . $sqlWhere . ' AND d.occid IS NOT NULL ORDER BY o.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                unset($row['localitysecurity'], $row['collid']);
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                                $dataIncluded = true;
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($occidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }

    public function writeArchiveEventsFile($targetPath, $rareSpCollidAccessArr, $eventidArr, $options): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = 'events.csv';
        $dataIncluded = false;
        if($targetPath && count($eventidArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getEventArr() : (new OccurrenceCollectingEvents)->getCollectingEventFields();
            $sqlSelectFields = $this->getDownloadSqlSelectFields($fieldData, $options['schema'], 'e', true);
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchEventidArr = array_splice($eventidArr, 0, 50000);
                if(count($batchEventidArr) > 0){
                    $sql = 'SELECT DISTINCT ' . $sqlSelectFields;
                    if($options['schema'] === 'dwc'){
                        $sql .= ', e.collid, e.localitysecurity ';
                    }
                    else{
                        $sql .= ' ';
                    }
                    $sql .= 'FROM omoccurcollectingevents AS e LEFT JOIN omoccurlocations AS l ON e.locationid = l.locationid ';
                    $sql .= 'WHERE e.eventid IN(' . implode(',', $batchEventidArr) . ') ORDER BY e.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                if($options['schema'] === 'dwc'){
                                    unset($row['localitysecurity'], $row['collid']);
                                }
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                                $dataIncluded = true;
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($eventidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }

    public function writeArchiveGeneticFile($targetPath, $occidArr, $options, $rareSpCollidAccessArr): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = 'dnaderiveddata.csv';
        $dataIncluded = false;
        if($targetPath && count($occidArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getGeneticArr() : (new OccurrenceGeneticLinks)->getGeneticFields();
            $sqlFrom = (new SearchService)->setFromSql($options['schema']);
            $sqlSelectFields = $this->getDownloadSqlSelectFields($fieldData, $options['schema'], 'g');
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchOccidArr = array_splice($occidArr, 0, 50000);
                if(count($batchOccidArr) > 0){
                    $sqlWhereCriteria = (new SearchService)->prepareOccurrenceWhereSql(['occidArr' => $batchOccidArr]);
                    $sqlWhere = (new SearchService)->setWhereSql($sqlWhereCriteria, $options['schema']);
                    $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ' ' . $sqlFrom . ' LEFT JOIN omoccurgenetic AS g ON o.occid = g.occid ' . $sqlWhere . ' AND g.occid IS NOT NULL ORDER BY o.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                unset($row['localitysecurity'], $row['collid']);
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                                $dataIncluded = true;
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($occidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }

    public function writeArchiveLocationsFile($targetPath, $rareSpCollidAccessArr, $locationidArr, $options): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = 'locations.csv';
        $dataIncluded = false;
        if($targetPath && count($locationidArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getLocationArr() : (new OccurrenceLocations)->getLocationFields();
            $sqlSelectFields = $this->getDownloadSqlSelectFields($fieldData, $options['schema'], 'l', true);
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchLocationidArr = array_splice($locationidArr, 0, 50000);
                if(count($batchLocationidArr) > 0){
                    $sql = 'SELECT DISTINCT ' . $sqlSelectFields;
                    if($options['schema'] === 'dwc'){
                        $sql .= ', l.collid, l.localitysecurity ';
                    }
                    else{
                        $sql .= ' ';
                    }
                    $sql .= 'FROM omoccurlocations AS l ';
                    $sql .= 'WHERE l.locationid IN(' . implode(',', $batchLocationidArr) . ') ORDER BY l.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                if($options['schema'] === 'dwc'){
                                    unset($row['localitysecurity'], $row['collid']);
                                }
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                                $dataIncluded = true;
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($locationidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }

    public function writeArchiveMediaFile($targetPath, $occidArr, $options, $rareSpCollidAccessArr): array
    {
        $outputFile = '';
        $mediaFieldData = array();
        $outputFilename = 'multimedia.csv';
        $dataIncluded = false;
        if($targetPath && count($occidArr) > 0){
            if($options['schema'] === 'dwc'){
                $imageFieldData = DarwinCoreFieldDefinitionService::getImageArr();
                $imageSqlSelectFields = $this->getDownloadSqlSelectFields($imageFieldData, $options['schema'], 'i');
            }
            else{
                $imageSqlSelectFields = (new Images)->getImageDownloadSqlFields();
            }
            $imageSqlFrom = (new SearchService)->setFromSql('image');
            $mediaFieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getMediaArr() : (new Media)->getMediaFields();
            $mediaSqlFrom = (new SearchService)->setFromSql('media');
            $mediaSqlSelectFields = $this->getDownloadSqlSelectFields($mediaFieldData, $options['schema'], 'm');
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $urlPathPrefix = SanitizerService::getFullUrlPathPrefix();
            $this->initializeCSVDownloadFile($fileHandler, $mediaFieldData);
            do {
                $batchOccidArr = array_splice($occidArr, 0, 50000);
                if(count($batchOccidArr) > 0){
                    $sqlWhereCriteria = (new SearchService)->prepareOccurrenceWhereSql(['occidArr' => $batchOccidArr]);
                    $sqlWhere = (new SearchService)->setWhereSql($sqlWhereCriteria, $options['schema']);
                    $sql = 'SELECT DISTINCT ' . $imageSqlSelectFields . ' ' . $imageSqlFrom . ' ' . $sqlWhere . ' ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                $dataIncluded = true;
                                $row = $this->setMediaFileOutputData($row, $urlPathPrefix, $options);
                                unset($row['collid'], $row['localitysecurity']);
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                            }
                        }
                        $result->free();
                    }
                    $sql = 'SELECT DISTINCT ' . $mediaSqlSelectFields . ' ' . $mediaSqlFrom . ' ' . $sqlWhere . ' ORDER BY c.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                $dataIncluded = true;
                                $row = $this->setMediaFileOutputData($row, $urlPathPrefix, $options);
                                unset($row['collid'], $row['localitysecurity']);
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($occidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $mediaFieldData);
    }

    public function writeArchiveMofFile($core, $targetPath, $idArr, $collectionData, $options, $rareSpCollidAccessArr): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = $core . '-measurementorfact.csv';
        $dataIncluded = false;
        if($core && $targetPath && count($idArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getMeasurementOrFactArr($core) : (new OccurrenceMeasurementsOrFacts)->getMofFields($core);
            $sqlSelectFields = $this->getDownloadSqlSelectFields($fieldData, $options['schema'], 'm', true);
            if($options['schema'] !== 'dwc'){
                $sqlSelectFields = str_replace('m.measurementunit', '"" AS measurementunit', $sqlSelectFields);
            }
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchIdArr = array_splice($idArr, 0, 50000);
                if(count($batchIdArr) > 0){
                    $sql = '';
                    if($core === 'occurrence'){
                        $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ', o.collid, o.localitysecurity ';
                        $sql .= 'FROM ommofextension AS m LEFT JOIN omoccurrences AS o ON m.occid = o.occid ';
                        $sql .= 'WHERE m.occid IN(' . implode(',', $batchIdArr) . ') ORDER BY o.collid ';
                    }
                    elseif($core === 'event'){
                        $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ', e.collid, e.localitysecurity ';
                        $sql .= 'FROM ommofextension AS m LEFT JOIN omoccurcollectingevents AS e ON m.eventid = e.eventid ';
                        $sql .= 'WHERE m.eventid IN(' . implode(',', $batchIdArr) . ') ORDER BY e.collid ';
                    }
                    elseif($core === 'location'){
                        $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ', l.collid, l.localitysecurity ';
                        $sql .= 'FROM ommofextension AS m LEFT JOIN omoccurlocations AS l ON m.locationid = l.locationid ';
                        $sql .= 'WHERE m.locationid IN(' . implode(',', $batchIdArr) . ') ORDER BY l.collid ';
                    }
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity){
                                $mofFieldData = array();
                                $collConfigData = (array_key_exists('configuredData', $collectionData[$row['collid']]) && $collectionData[$row['collid']]['configuredData']) ? $collectionData[$row['collid']]['configuredData'] : array();
                                $mofField = $options['schema'] === 'dwc' ? $row['measurementtype'] : $row['field'];
                                if($collConfigData){
                                    if($core === 'occurrence'){
                                        if(array_key_exists('occurrenceMofExtension', $collConfigData) && array_key_exists($mofField, $collConfigData['occurrenceMofExtension']['dataFields'])){
                                            $mofFieldData = $collConfigData['occurrenceMofExtension']['dataFields'][$mofField];
                                        }
                                    }
                                    elseif($core === 'event'){
                                        if(array_key_exists('eventMofExtension', $collConfigData) && array_key_exists($mofField, $collConfigData['eventMofExtension']['dataFields'])){
                                            $mofFieldData = $collConfigData['eventMofExtension']['dataFields'][$mofField];
                                        }
                                    }
                                    elseif($core === 'location'){
                                        if(array_key_exists('locationMofExtension', $collConfigData) && array_key_exists($mofField, $collConfigData['locationMofExtension']['dataFields'])){
                                            $mofFieldData = $collConfigData['locationMofExtension']['dataFields'][$mofField];
                                        }
                                    }
                                }
                                $row['measurementunit'] = (array_key_exists('measurementUnit', $mofFieldData) && $mofFieldData['measurementUnit']) ? $mofFieldData['measurementUnit'] : null;
                                unset($row['localitysecurity'], $row['collid']);
                                if($mofFieldData){
                                    FileSystemService::writeRowToCsv($fileHandler, $row);
                                    $dataIncluded = true;
                                }
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($idArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }

    public function writeArchiveOccurrenceFile($targetPath, $collectionData, $urlPathPrefix, $rareSpCollidAccessArr, $occidArr, $options): array
    {
        $outputFile = '';
        $fieldData = array();
        $outputFilename = 'occurrences.csv';
        $dataIncluded = false;
        $upperTaxonomyData = array();
        if($targetPath && count($occidArr) > 0){
            $fieldData = $options['schema'] === 'dwc' ? DarwinCoreFieldDefinitionService::getOccurrenceArr() : (new Occurrences)->getOccurrenceFields();
            $sqlFrom = (new SearchService)->setFromSql($options['schema']);
            $sqlSelectFields = $this->getOccurrenceDownloadSqlSelectFields($fieldData, $options['schema']);
            $outputFile = $targetPath . '/' . $outputFilename;
            $fileHandler = FileSystemService::openFileHandler($outputFile);
            $this->initializeCSVDownloadFile($fileHandler, $fieldData);
            do {
                $batchOccidArr = array_splice($occidArr, 0, 50000);
                if(count($batchOccidArr) > 0){
                    $sqlWhereCriteria = (new SearchService)->prepareOccurrenceWhereSql(['occidArr' => $batchOccidArr]);
                    $sqlWhere = (new SearchService)->setWhereSql($sqlWhereCriteria, $options['schema']);
                    $sql = 'SELECT DISTINCT ' . $sqlSelectFields . ' ' . $sqlFrom . ' ' . $sqlWhere . ' ORDER BY c.collid ';
                    if($result = $this->conn->query($sql,MYSQLI_USE_RESULT)){
                        $fields = mysqli_fetch_fields($result);
                        while($row = $result->fetch_assoc()){
                            $rareSpReader = false;
                            $localitySecurity = (int)$row['localitysecurity'] === 1;
                            if($localitySecurity){
                                $rareSpReader = in_array((int)$row['collid'], $rareSpCollidAccessArr, true);
                            }
                            if(($localitySecurity && $rareSpReader) || !$localitySecurity || !$options['spatial']){
                                $dataIncluded = true;
                                if($localitySecurity && !$rareSpReader){
                                    $row = (new Occurrences)->clearSensitiveOccurrenceData($row);
                                }
                                if($options['schema'] === 'dwc'){
                                    $row = $this->setOccurrenceDwcData($row, $collectionData, $upperTaxonomyData, $urlPathPrefix);
                                    unset($row['occid'], $row['collid'], $row['localitysecurity']);
                                }
                                $row = $this->setOccurrenceFileOutputData($fields, $row, $options['schema'], $fieldData);
                                FileSystemService::writeRowToCsv($fileHandler, $row);
                            }
                        }
                        $result->free();
                    }
                }
            }
            while(count($occidArr) > 0);
            FileSystemService::closeFileHandler($fileHandler);
            if(!$dataIncluded){
                FileSystemService::deleteFile($outputFile);
                $outputFile = null;
            }
        }
        return array('filepath' => $outputFile, 'fields' => $fieldData);
    }
}
