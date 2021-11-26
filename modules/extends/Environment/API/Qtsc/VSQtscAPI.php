<?php
/**
 * Class VSQtscAPI
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2
 * @since VCMS 7.0, QtscAPI 1.0
 */

class VSQtscAPI extends VSEnvironmentAPI
{
    const DOWNLOAD_PATH       = VS_CACHE_PATH . 'qtsc' . DS;
    private static $__baseURL = '';
    private static $__token   = '';

    /**
     * Store supply water factors for later use
     * @var array
     */
    private static $__supplyWaters = [];

    /**
     * Store waste water factors for later use
     * @var array
     */
    private static $__wasteWaterFactors = [];

    /**
     * Store lightening cabinits for later use
     * @var array
     */
    private static $__lighteningCabinets = [];

    public static function downloadLighteningReport($filters = [])
    {
        // Convert parameter name
        $filters['starttime'] = $filters['start_time'];
        $filters['endtime']   = $filters['end_time'];
        // Identify request path
        switch ($filters['type']) {
            case 0:
                $requestPath = 'api/lighting/xls/allreport';
                $fileName    = 'lighting';
                break;
            case 1:$requestPath = 'api/lighting/xlsx/dailyreport';
                break;
            default:
                $requestPath = 'api/lighting/xls/report';
                $cabinets = VSQtscAPI::getLighteningCabinets();
                $cabinet = $cabinets[$filters['cabinet']];
                $fileName = 'REPORT'.$filters['report_type'].'_'.$cabinet->getName();
                break;
        }

        // Build the URL
        $url                      = self::$__baseURL . self::makePath($requestPath) . '?' . VSURL::serialize($filters);
        $headers['Authorization'] = 'Token ' . self::$__token;

        $fileName .= '_' . VSDateTime::create()->format('dmY') . '.xls';
        $downloadPath = self::DOWNLOAD_PATH . 'Lightening' . DS;

        VSDir::create($downloadPath);
        // Creating download file if not existed
        if (!VSFile::exists($downloadPath . $fileName)) {
            $response = VSRequest::doGet($url, $headers, [
                'verify'   => false,
                'filename' => $downloadPath . $fileName,
            ]);
        }

        VSFile::download($downloadPath . $fileName);
    }

    public static function getLighteningHistory($filters = [])
    {
        // Initialize statistic object
        $history = VSQtscLighteningHistory::create();
        // Getting list of factors and assign to statistic
        $history->addObjects(self::getLighteningCabinets());

        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('U');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it 7 days
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('P6D'))
                ->setTime(0, 0, 0)->format('U');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (!empty($filters['phone_no'])) {
            $params['phone_no'] = $filters['phone_no'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 8;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }

        if (empty($filters['report_type'])) {
            $params['report_type'] = 'REPORT1';
        } else {
            $params['report_type'] = 'REPORT' . $filters['report_type'];
        }

        $response = self::get('api/lighting/history', $params);
        $data     = VSJson::decode($response);

        switch ($filters['data_type']) {
            case 'json':return $response;
            case 'array':
                // if($filters['sort']) {
                //     krsort($data['results']);
                //     $data['results'] = array_values($data['results']);
                //     // foreach ($data['results'] as $key => $value) {
                //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                //     //         ->format(VSDateTime::DB_DATETIME);
                //     // }
                // }

                return VSJson::decode($response);
        }

        // Statistic paging
        $history->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $history->setTotalRecords($data['count']);

        // Making statistic
        // $factorStatistics = [];
        // foreach($data['statistics'] as $row) {
        //     $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
        //     $statistic->addFactorStatistic($factorStatistic);
        //     // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        // }
        // ddd($params,$data);

        // Making statistic records
        foreach ($data['results'] as $historyRow) {
            if ($params['report_type'] == 'REPORT2') {
                $historyRow['power_comsumption'] = $historyRow['data'];
            }

            $historyRecord = new VSQtscLighteningHistoryRecord($historyRow);
            $historyRecord->addCabinet($history->getObjectById($historyRow['phone_no']));
            // foreach($historyRow['data']['content'] as $factorRecordRow) {
            //     $factorRecord = new VSQtscWasteWaterFactorRecord($factorRecordRow);
            //     $historyRecord->addFactorRecord($factorRecord);
            // }

            $history->addRecord($historyRecord);
        }
// ddd($data['results'],$history);
        return $history;
    }

    public static function getLighteningCabinets($sortById = false)
    {
        if (!empty(self::$__lighteningCabinets)) {
            return self::$__lighteningCabinets;
        }

        $response = self::get('api/lighting/cabinet/');

        $data = VSJson::decode($response);

        $cabinets = [];
        foreach ($data as $row) {
            $cabinet                     = new VSQtscLighteningCabinet($row);
            $cabinets[$cabinet->getId()] = $cabinet;

            foreach ($row['lightpoles'] as $rowLightPole) {
                $lightPole = new VSQtscLighteningLightPole($rowLightPole);
                $cabinet->addLightPole($lightPole);
            }
        }

        if ($sortById) {
            ksort($cabinets);
        }

        return $cabinets;
    }

    public static function getGroundWaterStatistic($filters = []) {
        // Initialize statistic object
        $statistic = VSQtscGroundWaterStatistic::create();
        // Getting list of factors and assign to statistic
        $statistic->addObjects(self::getGroundWaterFactors(true));
        // Getting data
        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it 7 days
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('P6D'))
                ->setTime(0, 0, 0)->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }
        
        // ddd($filters);
        if(!empty($filters['statistics_only'])) {
            $params['statistics_only'] = true;
        }

        $response = self::get('api/groundwater/statistic/flow/', $params);
        // ddd($response,$params);

        if(!empty($filters['data_type'])) {
            switch ($filters['data_type']) {
                case 'json': return $response;
                case 'array':
                    // if($filters['sort']) {
                    //     krsort($data['results']);
                    //     $data['results'] = array_values($data['results']);
                    //     // foreach ($data['results'] as $key => $value) {
                    //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                    //     //         ->format(VSDateTime::DB_DATETIME);
                    //     // }
                    // }
    
                    return VSJson::decode($response);
            }
        }

        $data     = VSJson::decode($response);
        // ddd($data);
        // Statistic paging
        $currentPage = intval($data['next']) - 1;
        $statistic->setPaging(VSPaging::buildNumber(
            $currentPage, $data['total_pages']
        )->setHasBuilt()->setCurrentPage($currentPage));
        $statistic->setTotalRecords($data['count']);
        // ddd($data,$statistic);

        // Making statistic
        $factorStatistics = [];
        foreach ($data['statistics'] as $row) {
            $factorStatistic = new VSQtscGroundWaterFactorStatistic($row);
            $statistic->addObjectStatistic($factorStatistic);
            // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        }

        // Making statistic records
        foreach ($data['results'] as $row) {
            // No need with new api
            // $row['CnlNum']       = $row['cnlnum'];
            // $row['TextWithUnit'] = $row['textwithunit'];

            $factorRecord = new VSQtscGroundWaterFactorRecord($row);
            $statistic->addObjectRecord($factorRecord);
        }

        return $statistic;
    }

    public static function getAirQualityStatistic($filters = []) {
        // Initialize statistic object
        $statistic = VSQtscSupplyWaterStatistic::create();
        // Getting list of factors and assign to statistic
        $statistic->addObjects(self::getSupplyWaterFactors(true));
        // Getting data
        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it 7 days
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('P6D'))
                ->setTime(0, 0, 0)->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }
        
        $response = self::get('api/aqi/statistic/all/', $params);
        // ddd($response,$params);

        if(!empty($filters['data_type'])) {
            switch ($filters['data_type']) {
                case 'json': return $response;
                case 'array':
                    // if($filters['sort']) {
                    //     krsort($data['results']);
                    //     $data['results'] = array_values($data['results']);
                    //     // foreach ($data['results'] as $key => $value) {
                    //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                    //     //         ->format(VSDateTime::DB_DATETIME);
                    //     // }
                    // }
    
                    return VSJson::decode($response);
            }
        }

        $data     = VSJson::decode($response);
        // ddd($data);
        // Statistic paging
        $currentPage = intval($data['next']) - 1;
        $statistic->setPaging(VSPaging::buildNumber(
            $currentPage, $data['total_pages']
        )->setHasBuilt()->setCurrentPage($currentPage));
        $statistic->setTotalRecords($data['count']);
        // ddd($data,$statistic);

        // Making statistic
        $factorStatistics = [];
        foreach ($data['statistics'] as $row) {
            $factorStatistic = new VSQtscAirQualityFactorStatistic($row);
            $statistic->addObjectStatistic($factorStatistic);
            // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        }

        // Making statistic records
        foreach ($data['results'] as $row) {
            // No need with new api
            // $row['CnlNum']       = $row['cnlnum'];
            // $row['TextWithUnit'] = $row['textwithunit'];

            $factorRecord = new VSQtscAirQualityFactorRecord($row);
            $statistic->addObjectRecord($factorRecord);
        }

        return $statistic;
    }

    public static function getSupplyWaterStatistic($filters = []) {
        // Initialize statistic object
        $statistic = VSQtscSupplyWaterStatistic::create();
        // Getting list of factors and assign to statistic
        $statistic->addObjects(self::getSupplyWaterFactors(true));
        // Getting data
        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it 7 days
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('P6D'))
                ->setTime(0, 0, 0)->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }
        
        $response = self::get('api/supplywater/statistic/all/', $params);
        // ddd($response,$params);

        if(!empty($filters['data_type'])) {
            switch ($filters['data_type']) {
                case 'json': return $response;
                case 'array':
                    // if($filters['sort']) {
                    //     krsort($data['results']);
                    //     $data['results'] = array_values($data['results']);
                    //     // foreach ($data['results'] as $key => $value) {
                    //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                    //     //         ->format(VSDateTime::DB_DATETIME);
                    //     // }
                    // }
    
                    return VSJson::decode($response);
            }
        }

        $data     = VSJson::decode($response);
        // ddd($data);
        // Statistic paging
        $currentPage = intval($data['next']) - 1;
        $statistic->setPaging(VSPaging::buildNumber(
            $currentPage, $data['total_pages']
        )->setHasBuilt()->setCurrentPage($currentPage));
        $statistic->setTotalRecords($data['count']);
        // ddd($data,$statistic);

        // Making statistic
        $factorStatistics = [];
        foreach ($data['statistics'] as $row) {
            $factorStatistic = new VSQtscSupplyWaterFactorStatistic($row);
            $statistic->addObjectStatistic($factorStatistic);
            // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        }

        // Making statistic records
        foreach ($data['results'] as $row) {
            // No need with new api
            // $row['CnlNum']       = $row['cnlnum'];
            // $row['TextWithUnit'] = $row['textwithunit'];

            $factorRecord = new VSQtscSupplyWaterFactorRecord($row);
            $statistic->addObjectRecord($factorRecord);
        }

        return $statistic;
    }

    public static function getWasteWaterStatistic($filters = [])
    {
        // Initialize statistic object
        $statistic = VSQtscWasteWaterStatistic::create();
        // Getting list of factors and assign to statistic
        $statistic->addObjects(self::getWasteWaterFactors(true));
        // Getting data
        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it 7 days
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('P6D'))
                ->setTime(0, 0, 0)->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }
        
        $response = self::get('api/wastewater/statistic/all/', $params);
        // ddd($response,$params);

        if(!empty($filters['data_type'])) {
            switch ($filters['data_type']) {
                case 'json': return $response;
                case 'array':
                    // if($filters['sort']) {
                    //     krsort($data['results']);
                    //     $data['results'] = array_values($data['results']);
                    //     // foreach ($data['results'] as $key => $value) {
                    //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                    //     //         ->format(VSDateTime::DB_DATETIME);
                    //     // }
                    // }
    
                    return VSJson::decode($response);
            }
        }

        $data     = VSJson::decode($response);
        // ddd($data);
        // Statistic paging
        $currentPage = intval($data['next']) - 1;
        $statistic->setPaging(VSPaging::buildNumber(
            $currentPage, $data['total_pages']
        )->setHasBuilt()->setCurrentPage($currentPage));
        $statistic->setTotalRecords($data['count']);
        // ddd($data,$statistic);

        // Making statistic
        $factorStatistics = [];
        foreach ($data['statistics'] as $row) {
            $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
            $statistic->addObjectStatistic($factorStatistic);
            // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        }

        // Making statistic records
        foreach ($data['results'] as $row) {
            // No need with new api
            // $row['CnlNum']       = $row['cnlnum'];
            // $row['TextWithUnit'] = $row['textwithunit'];

            $factorRecord = new VSQtscWasteWaterFactorRecord($row);
            $statistic->addObjectRecord($factorRecord);
        }

        return $statistic;
    }

    public static function downloadWasteWaterHistory($filters = [])
    {
        // Convert parameter name
        $filters['starttime'] = $filters['start_time'];
        $filters['endtime']   = $filters['end_time'];
        // Build the URL
        $url = self::$__baseURL . self::makePath('api/wastewater/xls/report') . '?' . VSURL::serialize($filters);
        // Setting headers
        $headers['Authorization'] = 'Token ' . self::$__token;

        // Create file name and download to temporary folder
        if ($filters['report'] == 0) {
            $fileName = 'Bao_cao_quan_tri_ww_';
        } else {
            $fileName = 'Bao_cao_nha_nuoc_ww_';
        }

        $fileName .= VSDateTime::create()->format('dmY') . '.xls';
        $downloadPath = self::DOWNLOAD_PATH . 'WasteWater' . DS;

        VSDir::create($downloadPath);
        // Creating download file if not existed
        if (!VSFile::exists($downloadPath . $fileName)) {
            $response = VSRequest::doGet($url, $headers, [
                'verify'   => false,
                'filename' => $downloadPath . $fileName,
            ]);
        }

        VSFile::download($downloadPath . $fileName);
    }

    public static function getGroundWaterHistory($filters = []) {
        // Initialize statistic object
        $history = VSQtscGroundWaterHistory::create();
        // Getting list of factors and assign to statistic
        $history->addObjects(self::getGroundWaterFactors(true));

        $params = [];
        // $params['option'] = 0;
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it one hours
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('PT1H'))->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }

        $params['option'] = 0;
        if(!empty($filters['well'])) $params['option'] = 1;
        

        $response = self::get('api/groundwater/history/', $params);
        
        switch ($filters['data_type']) {
            case 'json': return $response;
            case 'array':
                // if($filters['sort']) {
                //     krsort($data['results']);
                //     $data['results'] = array_values($data['results']);
                //     // foreach ($data['results'] as $key => $value) {
                //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                //     //         ->format(VSDateTime::DB_DATETIME);
                //     // }
                // }

                return VSJson::decode($response);
        }

        // ddd($response);
        // Statistic paging
        $history->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $history->setTotalRecords($data['count']);

        // Making statistic
        // $factorStatistics = [];
        // foreach($data['statistics'] as $row) {
        //     $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
        //     $statistic->addFactorStatistic($factorStatistic);
        //     // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        // }

        // Making statistic records
        foreach ($data['results'] as $historyRow) {
            $historyRecord = new VSQtscGroundWaterHistoryRecord($historyRow);

            foreach ($historyRow['data']['content'] as $factorRecordRow) {
                $factorRecord = new VSQtscGroundWaterFactorRecord($factorRecordRow);
                $historyRecord->addObject($factorRecord);
            }

            $history->addRecord($historyRecord);
        }

        return $history;
    }

    public static function getAirQualityHistory($filters = []) {
        // Initialize statistic object
        $history = VSQtscAirQualityHistory::create();
        // Getting list of factors and assign to statistic
        $history->addObjects(self::getAirQualityFactors(true));

        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it one hours
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('PT1H'))->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }

        $response = self::get('api/aqi/history/', $params);
        
        switch ($filters['data_type']) {
            case 'json': return $response;
            case 'array':
                // if($filters['sort']) {
                //     krsort($data['results']);
                //     $data['results'] = array_values($data['results']);
                //     // foreach ($data['results'] as $key => $value) {
                //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                //     //         ->format(VSDateTime::DB_DATETIME);
                //     // }
                // }

                return VSJson::decode($response);
        }

        // ddd($response);
        // Statistic paging
        $history->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $history->setTotalRecords($data['count']);

        // Making statistic
        // $factorStatistics = [];
        // foreach($data['statistics'] as $row) {
        //     $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
        //     $statistic->addFactorStatistic($factorStatistic);
        //     // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        // }

        // Making statistic records
        foreach ($data['results'] as $historyRow) {
            $historyRecord = new VSQtscAirQualityHistoryRecord($historyRow);

            foreach ($historyRow['data']['content'] as $factorRecordRow) {
                $factorRecord = new VSQtscAirQualityFactorRecord($factorRecordRow);
                $historyRecord->addObject($factorRecord);
            }

            $history->addRecord($historyRecord);
        }

        return $history;
    }

    public static function getSupplyWaterHistory($filters = [])
    {
        // Initialize statistic object
        $history = VSQtscSupplyWaterHistory::create();
        // Getting list of factors and assign to statistic
        $history->addObjects(self::getSupplyWaterFactors(true));

        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it one hours
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('PT1H'))->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }

        $response = self::get('api/supplywater/history/all', $params);
        
        switch ($filters['data_type']) {
            case 'json': return $response;
            case 'array':
                // if($filters['sort']) {
                //     krsort($data['results']);
                //     $data['results'] = array_values($data['results']);
                //     // foreach ($data['results'] as $key => $value) {
                //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                //     //         ->format(VSDateTime::DB_DATETIME);
                //     // }
                // }

                return VSJson::decode($response);
        }

        // ddd($response);
        // Statistic paging
        $history->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $history->setTotalRecords($data['count']);

        // Making statistic
        // $factorStatistics = [];
        // foreach($data['statistics'] as $row) {
        //     $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
        //     $statistic->addFactorStatistic($factorStatistic);
        //     // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        // }

        // Making statistic records
        foreach ($data['results'] as $historyRow) {
            $historyRecord = new VSQtscSupplyWaterHistoryRecord($historyRow);

            foreach ($historyRow['data']['content'] as $factorRecordRow) {
                $factorRecord = new VSQtscSupplyWaterFactorRecord($factorRecordRow);
                $historyRecord->addObject($factorRecord);
            }

            $history->addRecord($historyRecord);
        }

        return $history;
    }

    public static function getWasteWaterHistory($filters = [])
    {
        // Initialize statistic object
        $history = VSQtscWasteWaterHistory::create();
        // Getting list of factors and assign to statistic
        $history->addObjects(self::getWasteWaterFactors(true));

        $params = [];
        // ddd(VSDateTime::createFromFormat('U', 1526058000));
        // ddd(VSDateTime::createFromFormat('U', 1528650000));

        // $currentTime = VSDateTime::createFromFormat('U', 1528650000);
        $currentTime = VSDateTime::create();
        // If there is no end time, make it current
        if (empty($filters['end_time'])) {
            $params['endtime'] = $currentTime->format('Y-m-d');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it one hours
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('PT1H'))->format('Y-m-d');
        } else {
            $params['starttime'] = $filters['start_time'];
        }

        if (empty($filters['limit'])) {
            $params['limit'] = 24;
        } else {
            $params['limit'] = $filters['limit'];
        }

        if (empty($filters['factor'])) {
            $params['factor'] = -1;
        } else {
            $params['factor'] = $filters['factor'];
        }

        if (!empty($filters['page'])) {
            $params['page'] = intval($filters['page']);
        }
        // !ddd($params);
        $response = self::get('api/wastewater/history/all', $params);
        
        switch ($filters['data_type']) {
            case 'json': return $response;
            case 'array':
                // if($filters['sort']) {
                //     krsort($data['results']);
                //     $data['results'] = array_values($data['results']);
                //     // foreach ($data['results'] as $key => $value) {
                //     //     $data['results'][$key]['time'] = VSDateTime::createFromFormat('U', $value['event_timestamp'])
                //     //         ->format(VSDateTime::DB_DATETIME);
                //     // }
                // }

                return VSJson::decode($response);
        }

        // ddd($response);
        // Statistic paging
        $history->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $history->setTotalRecords($data['count']);

        // Making statistic
        // $factorStatistics = [];
        // foreach($data['statistics'] as $row) {
        //     $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
        //     $statistic->addFactorStatistic($factorStatistic);
        //     // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        // }

        // Making statistic records
        foreach ($data['results'] as $historyRow) {
            $historyRecord = new VSQtscWasteWaterHistoryRecord($historyRow);

            foreach ($historyRow['data']['content'] as $factorRecordRow) {
                $factorRecord = new VSQtscWasteWaterFactorRecord($factorRecordRow);
                $historyRecord->addObject($factorRecord);
            }

            $history->addRecord($historyRecord);
        }

        return $history;
    }

    public static function getCurrentGroundWaterStats($well = 0) {
        $factors = self::getGroundWaterFactors();
        $time = VSDateTime::create();
        $responseData = VSJson::decode(self::get('api/groundwater/history/', [
            'endtime' => $time->format('Y-m-d'),
            'starttime' => $time->sub(new DateInterval('P1D'))->format('Y-m-d'),
            'page' => 1,
            'limit' => count($factors),
            'option'=> $well
        ]));
        // !ddd($responseData);
        $data         = [];
        foreach($responseData['results'] as $row) {
            $data[$row['cnlnum']-1] = $row;
        }

        ksort($data);
        // ddd($responseData, $data);

        return $data;
    }

    public static function getCurrentAirQualityStats()
    {
        $responseData = VSJson::decode(self::get('api/aqi/history/'));
        $data = [];
        foreach($responseData['results'] as $row) {
            $data[$row['cnlnum']] = $row;
        }
        
        ksort($data);
        // $data         = $responseData['results'];
        // ddd($responseData, $data);
        return $data;
    }

    public static function getCurrentSupplyWaterStats()
    {
        $responseData = VSJson::decode(self::get('api/supplywater/history/all'));
        $data         = $responseData['results'];
        // ddd($responseData, $data);
        return $data;
    }

    public static function getCurrentWasteWaterStats()
    {
        $responseData = VSJson::decode(self::get('api/wastewater/history/all'));
        $data         = $responseData['results'];
        // ddd($responseData, $data);
        return $data;
    }

    public static function getSupplyWaterFactorById($id = 0)
    {
        $factors = self::getSupplyWaterFactors();

        return $factors[$id];
    }

    public static function getWasteWaterFactorById($id = 0)
    {
        $factors = self::getWasteWaterFactors();

        return $factors[$id];
    }

    public static function getSupplyWaterFactors($sortById = false)
    {
        if (!empty(self::$__supplyWaterFactors)) {
            return self::$__supplyWaterFactors;
        }

        $response = self::get('api/supplywater/factor');

        $data = VSJson::decode($response);
        // ddd($data);
        $factors = [];
        foreach ($data as $row) {
            $factor                    = new VSQtscSupplyWaterFactor($row);
            $factors[$factor->getId()] = $factor;
        }

        if ($sortById) {
            ksort($factors);
        }
        // ddd($factors);
        return $factors;
    }

    public static function getGroundWaterFactors($sortById = false)
    {
        if (!empty(self::$__groundWaterFactors)) {
            return self::$__groundWaterFactors;
        }

        $response = self::get('api/groundwater/factors/7k/');

        $data = VSJson::decode($response);
        // ddd($data);
        $factors = [];
        $ignoreFactors = [1];
        foreach ($data as $row) {
            $row['is_ignore'] = in_array($row['id'],$ignoreFactors)?true:false;
            
            $factor                    = new VSQtscGroundWaterFactor($row);
            $factors[$factor->getId()] = $factor;
        }

        if ($sortById) {
            ksort($factors);
        }
        // ddd($factors);
        return $factors;
    }
    
    public static function getAirQualityFactors($sortById = false)
    {
        if (!empty(self::$__airQualityFactors)) {
            return self::$__airQualityFactors;
        }

        $response = self::get('api/aqi/factors');

        $data = VSJson::decode($response);
        // ddd($data);
        $factors = [];
        foreach ($data as $row) {
            $factor                    = new VSQtscAirQualityFactor($row);
            $factors[$factor->getId()] = $factor;
        }

        if ($sortById) {
            ksort($factors);
        }
        // ddd($factors);
        return $factors;
    }

    public static function getWasteWaterFactors($sortById = false)
    {
        if (!empty(self::$__wasteWaterFactors)) {
            return self::$__wasteWaterFactors;
        }

        $response = self::get('api/wastewater/factor');

        $data = VSJson::decode($response);
        // ddd($data);
        $factors = [];
        $ignoreFactors = [5];
        foreach ($data as $row) {
            // ddd($row);
            $row['is_ignore'] = in_array($row['id'],$ignoreFactors)?true:false;

            $factor                    = new VSQtscWasteWaterFactor($row);
            $factors[$factor->getId()] = $factor;
        }

        if ($sortById) {
            ksort($factors);
        }
        // ddd($factors);
        return $factors;
    }

    /**
     * Just make sure path will have slash at the end.
     * @param  string $path
     * @return string
     */
    public static function makePath($path = '')
    {
        return trim($path, '/') . '/';
    }

    public static function init()
    {
        self::$__baseURL = self::makePath(VSSetting::s('environment_api_url', ''));
        // Checking if base URL is empty
        if (empty(self::$__baseURL)) {
            throw new VSException(__METHOD__ . ' - API URL is empty');
        }

        // Checking token
        self::$__token = VSSetting::s('environment_api_token', '');
        if (empty(self::$__token)) {
            self::getToken();
            // Update new setting
            $setting     = VSSetting::getInstance();
            $settingItem = $setting->getByKey('environment_api_token');
            $setting->edit($settingItem->getId(), array(
                'value' => self::$__token,
            ));
        }
    }

    public static function get($path = '', $params = [], $headers = [])
    {
        $url = self::$__baseURL . self::makePath($path) . '?' . VSURL::serialize($params);
        // if($path != 'api/wastewater/factor') ddd($url,$headers);

        $headers['Authorization'] = 'Token ' . self::$__token;
        $response                 = VSRequest::doGet($url, $headers, [
            'verify' => false,
        ]);
        
        // For debuging
        // if($path != 'api/groundwater/factors/7k/')
        // !ddd($params, $response, $url);
        // ddd($response,$url);

        if ($response->status_code != 200) {
            $data = VSJson::decode($response->body);
            throw new VSException($data['non_field_errors'][0]);
        }

        return $response->body;
    }

    public static function post($path = '', $params = [], $headers = [])
    {
        $url      = self::$__baseURL . self::makePath($path);
        $response = VSRequest::doPost($params, $url, $headers, [
            'verify' => false,
        ]);

        if ($response->status_code != 200) {
            $data = VSJson::decode($response->body);
            throw new VSException($data['non_field_errors'][0]);
        }

        $data = VSJson::decode($response->body);
        return $data;
    }

    public static function getToken()
    {
        $data = self::post('api-token-auth', [
            'username' => VSSetting::s('environment_waste_water_api_username', 'qtsc_api'),
            'password' => VSSetting::s('environment_waste_water_api_password', 'password'),
        ]);

        self::$__token = $data['token'];

        return self::$__token;
    }
}
