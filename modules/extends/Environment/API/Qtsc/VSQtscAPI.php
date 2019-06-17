<?php
class VSQtscAPI extends VSEnvironmentAPI
{
    const DOWNLOAD_PATH       = VS_CACHE_PATH . 'qtsc' . DS;
    private static $__baseURL = '';
    private static $__token   = '';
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

        $response = self::get('api/wastewater/stistics', $params);
        $data     = VSJson::decode($response);
        // ddd($data);
        // Statistic paging
        $statistic->setPaging(VSPaging::buildNumber(
            intval($data['next']) - 1, $data['total_pages']
        ));
        $statistic->setTotalRecords($data['count']);

        // Making statistic
        $factorStatistics = [];
        foreach ($data['statistics'] as $row) {
            $factorStatistic = new VSQtscWasteWaterFactorStatistic($row);
            $statistic->addObjectStatistic($factorStatistic);
            // $factorStatistics[$factorStatistic->getId()] = $factorStatistic;
        }

        // Making statistic records
        foreach ($data['results'] as $row) {
            $row['CnlNum']       = $row['cnlnum'];
            $row['TextWithUnit'] = $row['textwithunit'];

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
            $params['endtime'] = $currentTime->format('U');
        } else {
            $params['endtime'] = $filters['end_time'];
        }

        // If there is no start time, make it one hours
        if (empty($filters['start_time'])) {
            $params['starttime'] = $currentTime->sub(new DateInterval('PT1H'))->format('U');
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

        $response = self::get('api/wastewater/history', $params);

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

        // ddd($data);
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

    public static function getCurrentWasteWaterStats()
    {
        $responseData = VSJson::decode(self::get('api/wastewater/history'));
        $data         = VSArray::first($responseData['results']);

        return $data;
    }

    public static function getWasteWaterFactorById($id = 0)
    {
        $factors = self::getWasteWaterFactors();

        return $factors[$id];
    }

    public static function getWasteWaterFactors($sortById = false)
    {
        if (!empty(self::$__wasteWaterFactors)) {
            return self::$__wasteWaterFactors;
        }

        $response = self::get('api/wastewater/factor');

        $data = VSJson::decode($response);

        $factors = [];
        foreach ($data as $row) {
            $factor                    = new VSQtscWasteWaterFactor($row);
            $factors[$factor->getId()] = $factor;
        }

        if ($sortById) {
            ksort($factors);
        }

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
        self::$__baseURL = self::makePath(VSSetting::s('environment_waste_water_api_url', ''));
        // Checking if base URL is empty
        if (empty(self::$__baseURL)) {
            throw new VSException(__METHOD__ . ' - API URL is empty');
        }

        // Checking token
        self::$__token = VSSetting::s('environment_waste_water_api_token', '');
        if (empty(self::$__token)) {
            self::getToken();
            // Update new setting
            $setting     = VSSetting::getInstance();
            $settingItem = $setting->getByKey('environment_waste_water_api_token');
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
        // if($path != 'api/wastewater/factor') var_dump($response->body);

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
