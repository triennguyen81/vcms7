<?php

require_once __DIR__ . DS . 'VSQtscAPI' . PHP_EXT;

require_once __DIR__ . DS . 'VSQtscGroundWaterFactor' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscGroundWaterStatistic' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscGroundWaterFactorStatistic' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscGroundWaterFactorRecord' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscGroundWaterHistory' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscGroundWaterHistoryRecord' . PHP_EXT;

require_once __DIR__ . DS . 'VSQtscAirQualityFactor' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscAirQualityStatistic' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscAirQualityFactorStatistic' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscAirQualityFactorRecord' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscAirQualityHistory' . PHP_EXT;
// require_once __DIR__ . DS . 'VSQtscAirQualityHistoryRecord' . PHP_EXT;

require_once __DIR__ . DS . 'VSQtscSupplyWaterFactor' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscSupplyWaterStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscSupplyWaterFactorStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscSupplyWaterFactorRecord' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscSupplyWaterHistory' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscSupplyWaterHistoryRecord' . PHP_EXT;

require_once __DIR__ . DS . 'VSQtscWasteWaterFactor' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterFactorStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterFactorRecord' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterHistory' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterHistoryRecord' . PHP_EXT;

require_once __DIR__ . DS . 'VSQtscLighteningCabinet' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscLighteningLightPole' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscLighteningHistory' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscLighteningHistoryRecord' . PHP_EXT;

class VSQtscController extends VSEnvironmentAPIController
{
    private $__baseURL  = '';
    private $__apiToken = '';

    public function lighteningDownload() {
        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['start_time'])) {
            $startTime             = VSDateTime::create()->sub(new DateInterval('P7D'));
            $filters['start_time'] = $startTime->format('U');
        }

        if (empty($filters['end_time'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        }

        if (empty($filters['cabinet'])) {
            $cabinets = VSQtscAPI::getLighteningCabinets();
            $cabinet = VSArray::first($cabinets);
            $filters['cabinet'] = $cabinet->getId();
        }

        if (empty($filters['report_type'])) {
            $filters['report_type'] = 2;
        }

        VSQtscAPI::downloadLighteningReport($filters);
    }

    public function lighteningHistory()
    {
        $this->view->addNav($this->lang->t('environment_lightening_history_nav_qtsc', 'Lịch sử'), 'environment/lightening/history');

        $filters = $this->request->get();

        $cabinets = VSQtscAPI::getLighteningCabinets();
        // ddd($cabinets);
        if (empty($filters['cabinet'])
            || !isset($cabinets[$filters['cabinet']])) {
            $cabinet = VSArray::first($cabinets);
            $filters['cabinet'] = $cabinet->getId();
        } else {
            $cabinet = $cabinets[$filters['cabinet']];
        }

        try {
            if (empty($filters['from'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P7D'))->setTime(0, 0, 0)->format('U');
            } else {
                $filters['start_time'] = VSDateTime::createFromFormat(
                    'Y-m-d H:i:s', $filters['from'] . ' 00:00:00'
                )->format('U');
            }
        } catch(InvalidArgumentException  $e) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P7D'))->setTime(0, 0, 0)->format('U');
        }

        try {
            if (!empty($filters['to'])) {
                $filters['end_time'] = VSDateTime::createFromFormat(
                    'Y-m-d H:i:s', $filters['to'] . ' 23:59:59'
                )->format('U');
            }
        } catch(InvalidArgumentException $e) {}


        if (empty($filters['cabinet'])) {
            $filters['phone_no'] = VSArray::first($cabinets)->getPhoneNumber();
        } else {
            $filters['phone_no'] = $filters['cabinet'];
        }

        if (empty($filters['report_type'])) {
            $filters['report_type'] = 2;
        }

        $filters['limit'] = -1;

        $history = VSQtscAPI::getLighteningHistory($filters);

        $filters['limit'] = 10;
        $cabinetHistory   = VSQtscAPI::getLighteningHistory($filters);
        // ddd($cabinetHistory);

        $this->view->render('Environment/lightening.history', [
            'history'        => $history,
            'cabinet'        => $cabinet,
            'cabinetHistory' => $cabinetHistory,
            'filters'        => $filters,
        ]);
    }

    public function lighteningIndex()
    {
        $this->view->addNav($this->lang->t('environment_lightening_index_nav_qtsc', 'Thông số'), 'environment/lightening');

        $history = VSQtscAPI::getLighteningHistory([
            'start_time'  => VSDateTime::create()->sub(new DateInterval('P29D'))
                ->setTime(0, 0, 0)->format('U'),
            'report_type' => '2',
        ]);

        // $cabinets = VSQtscAPI::getLighteningCabinets(true);
        // ddd($history);
// ddd(VSArray::first($history->getCabinets())->getPhase1()->getStatusAtIndex(0));
        $this->view->render('Environment/lightening.index', [
            'history' => $history,
        ]);
    }

    // public function wasteWaterTest()
    // {
    //     // $filters = $this->request->get();
    //     // // Making start time default 7 days
    //     // if (empty($filters['start_time'])) {
    //     //     $filters['start_time'] = VSDateTime::create()
    //     //         ->sub(new DateInterval('P7D'))->format('U');
    //     // }
    //     //
    //     // $history = VSQtscAPI::getWasteWaterHistory($filters);
    //     $result['data'] = VSQtscAPI::getCurrentWasteWaterStats();
    //     ddd($result);
    // }
    // public function supplyWaterCurrent()
    // {
    //     VSJson::process(function () {
    //         $result['data'] = VSQtscAPI::getCurrentSupplyWaterStats();
    //         // krsort($result['data']);
    //         // !ddd($result['data']);

    //         return $result;
    //     });
    // }
    
    public function groundWaterStatistic() {
        VSJson::process(function() {
            $filters = $this->request->get();

            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P6D'))->format('Y-m-d');
            }

            $filters['data_type'] = 'array';
            $result = VSQtscAPI::getGroundWaterStatistic($filters);
            $result['status'] = true;
            // !ddd($result);
            return $result;
        });
    }

    public function postGroundWaterStatistic() {
        VSJson::process(function() {
            $filters = $this->request->post();

            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P6D'))->format('Y-m-d');
            }

            $filters['data_type'] = 'array';
            $result = VSQtscAPI::getGroundWaterStatistic($filters);
            $result['status'] = true;
            // !ddd($result);
            return $result;
        });
    }

    public function groundWaterHistory() {
        $this->view->addNav($this->lang->t('environment_groundwater_history_nav_qtsc', 'Lịch sử'), 'environment/groundwater/history');

        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['from'])) {
            $startTime             = VSDateTime::create();//->sub(new DateInterval('P1D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('Y-m-d', $filters['from']);
        }

        if (empty($filters['to'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        } else {
            $endTime = VSDateTime::createFromFormat('Y-m-d', $filters['to']);
        }

        //
        // $filters['limit'] = 5;
        // $factorFilters = [
        //     'start_time' => $filters['start_time'],
        //     'limit' => -1
        // ];
        $factors = VSQtscAPI::getGroundWaterFactors(true);
        // if (!empty($filters['factor']) && !isset($factors[$filters['factor']])) {
        //     $factorFilters['factor'] = $filters['factor'];
        // } else {
        //     $factorFilters['factor'] = VSArray::first($factors)->getId();
        // }
        // ddd($factorFilters);
        // Get factor history
        // $factorHistory = VSQtscAPI::getWasteWaterHistory($factorFilters);
        // ddd($factorHistory);
        // $history = VSQtscAPI::getWasteWaterHistory($filters);
        // ddd($factors);
        // ddd($startTime, $endTime);
        $this->view->render('Environment/groundwater.history', [
            'factors'   => $factors,
            'startTime' => $startTime,
            'endTime'   => $endTime,
        ]);
    }

    public function postGroundWaterHistory() {
        $filters = $this->request->post();

        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P1D'))->format('Y-m-d');
        }

        $filters['data_type'] = 'array';
        $data = VSQtscAPI::getGroundWaterHistory($filters);
        $data['status'] = true;

        VSJson::response($data);
    }

    public function groundWaterCurrent() {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentGroundWaterStats();
            // krsort($result['data']);
            // !ddd($result['data']);

            return $result;
        });
    }

    public function postGroundWaterCurrent()
    {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentGroundWaterStats();
            // krsort($result['data']);
            // !ddd($result['data']);

            return $result;
        });
    }

    public function groundWaterIndex()
    {
        $this->view->addNav($this->lang->t('environment_groundwater_nav_qtsc', 'Thông số'), 'environment/groundwater');

        $factors = VSQtscAPI::getGroundWaterFactors(true);
        // ddd($factors);

        // Get data for notifcation table
        // $filters = [
        //     'start_time' => VSDateTime::create()->sub(new DateInterval('P1D'))->format('Y-m-d'),
        //     'end_time' => VSDateTime::create()->format('Y-m-d'),
        //     'limit' => 5,
        //     'page' => 1,
        //     'factor' => -1
        // ];
        
        // $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($notifcations);

        $this->view->render('Environment/groundwater.index', [
            'factors' => $factors,
            // 'statistic' => $statistic
        ]);
    }

    public function airQualityHistory() {
        $this->view->addNav($this->lang->t('environment_airquality_history_nav_qtsc', 'Lịch sử'), 'environment/airquality/history');

        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['from'])) {
            $startTime             = VSDateTime::create();//->sub(new DateInterval('P1D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('Y-m-d', $filters['from']);
        }

        if (empty($filters['to'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        } else {
            $endTime = VSDateTime::createFromFormat('Y-m-d', $filters['to']);
        }

        //
        // $filters['limit'] = 5;
        // $factorFilters = [
        //     'start_time' => $filters['start_time'],
        //     'limit' => -1
        // ];
        $factors = VSQtscAPI::getAirQualityFactors(true);
        // if (!empty($filters['factor']) && !isset($factors[$filters['factor']])) {
        //     $factorFilters['factor'] = $filters['factor'];
        // } else {
        //     $factorFilters['factor'] = VSArray::first($factors)->getId();
        // }
        // ddd($factorFilters);
        // Get factor history
        // $factorHistory = VSQtscAPI::getWasteWaterHistory($factorFilters);
        // ddd($factorHistory);
        // $history = VSQtscAPI::getWasteWaterHistory($filters);
        // ddd($factors);
        // ddd($startTime, $endTime);
        $this->view->render('Environment/airquality.history', [
            'factors'   => $factors,
            'startTime' => $startTime,
            'endTime'   => $endTime,
        ]);
    }

    public function postAirQualityStatistic() {
        VSJson::process(function() {
            $filters = $this->request->post();

            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P1D'))->format('Y-m-d');
            }

            $filters['data_type'] = 'array';
            $result = VSQtscAPI::getAirQualityStatistic($filters);
            $result['status'] = true;
            // !ddd($result);
            return $result;
        });
    }

    public function postAirQualityHistory() {
        $filters = $this->request->post();

        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P1D'))->format('Y-m-d');
        }

        $filters['data_type'] = 'array';
        $data = VSQtscAPI::getAirQualityHistory($filters);
        $data['status'] = true;

        VSJson::response($data);
    }

    // public function airQualityCurrent() {
    //     VSJson::process(function () {
    //         $result['data'] = VSQtscAPI::getCurrentAirQualityStats();
    //         // krsort($result['data']);
    //         // !ddd($result['data']);

    //         return $result;
    //     });
    // }

    public function postAirQualityCurrent()
    {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentAirQualityStats();
            // krsort($result['data']);
            // !ddd($result['data']);

            return $result;
        });
    }

    public function airQualityIndex() {
        $this->view->addNav($this->lang->t('environment_airquality_nav_qtsc', 'Thông số'), 'environment/airquality');

        $factors = VSQtscAPI::getAirQualityFactors(true);
        // ddd($factors);

        // Get data for notifcation table
        // $filters = [
        //     'start_time' => VSDateTime::create()->sub(new DateInterval('P1D'))->format('Y-m-d'),
        //     'end_time' => VSDateTime::create()->format('Y-m-d'),
        //     'limit' => 5,
        //     'page' => 1,
        //     'factor' => -1
        // ];
        
        // $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($notifcations);

        $this->view->render('Environment/airquality.index', [
            'factors' => $factors,
            // 'statistic' => $statistic
        ]);
    }

    public function supplyWaterNotification()
    {
        $this->view->addNav($this->lang->t('environment_supplywater_notification_nav_qtsc', 'Thông báo'), 'environment/supplywater/notification');

        $filters          = $this->request->get();
        $filters['limit'] = 10;

        if(empty($filters['from'])) {
            $filters['from'] = VSDateTime::create()->sub(new DateInterval('P1D'))
                ->format(VSDateTime::DB_DATE);
        }

        if (!empty($filters['from'])) {
            $filters['start_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['from'] . ' 00:00:00'
            )->format('Y-m-d');
        }

        if (!empty($filters['to'])) {
            $filters['end_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['to'] . ' 24:00:00'
            )->format('Y-m-d');
        }

        $statistic = VSQtscAPI::getSupplyWaterStatistic($filters);
        // ddd($statistic);
        $this->view->render('Environment/supplywater.notification', [
            // 'factors' => $factors,
            'statistic' => $statistic,
            'filters' => $filters
        ]);
    }

    public function supplyWaterHistory() {
        $this->view->addNav($this->lang->t('environment_supplywater_history_nav_qtsc', 'Lịch sử'), 'environment/supplywater/history');

        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['from'])) {
            $startTime             = VSDateTime::create();//->sub(new DateInterval('P1D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('Y-m-d', $filters['from']);
        }

        if (empty($filters['to'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        } else {
            $endTime = VSDateTime::createFromFormat('Y-m-d', $filters['to']);
        }

        //
        // $filters['limit'] = 5;
        // $factorFilters = [
        //     'start_time' => $filters['start_time'],
        //     'limit' => -1
        // ];
        $factors = VSQtscAPI::getSupplyWaterFactors(true);
        // if (!empty($filters['factor']) && !isset($factors[$filters['factor']])) {
        //     $factorFilters['factor'] = $filters['factor'];
        // } else {
        //     $factorFilters['factor'] = VSArray::first($factors)->getId();
        // }
        // ddd($factorFilters);
        // Get factor history
        // $factorHistory = VSQtscAPI::getWasteWaterHistory($factorFilters);
        // ddd($factorHistory);
        // $history = VSQtscAPI::getWasteWaterHistory($filters);
        // ddd($factors);
        // ddd($startTime, $endTime);
        $this->view->render('Environment/supplywater.history', [
            'factors'   => $factors,
            'startTime' => $startTime,
            'endTime'   => $endTime,
        ]);
    }
    
    public function postSupplyWaterStatistic() {
        VSJson::process(function() {
            $filters = $this->request->post();

            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P1D'))->format('Y-m-d');
            }

            $filters['data_type'] = 'array';
            $result = VSQtscAPI::getSupplyWaterStatistic($filters);
            $result['status'] = true;
            // !ddd($result);
            return $result;
        });
    }

    // public function SupplyWaterHistoryTest() {
    //     $filters = $this->request->get();

    //     // Making start time default 7 days
    //     if (empty($filters['start_time'])) {
    //         $filters['start_time'] = VSDateTime::create()
    //             ->sub(new DateInterval('P1D'))->format('Y-m-d');
    //     }

    //     $filters['data_type'] = 'array';
    //     $data = VSQtscAPI::getSupplyWaterHistory($filters);
    //     $data['status'] = true;

    //     VSJson::response($data);
    // }

    public function postSupplyWaterHistory()
    {
        $filters = $this->request->post();

        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P1D'))->format('Y-m-d');
        }

        $filters['data_type'] = 'array';
        $data = VSQtscAPI::getSupplyWaterHistory($filters);
        $data['status'] = true;

        VSJson::response($data);
    }

    public function postSupplyWaterCurrent()
    {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentSupplyWaterStats();
            // krsort($result['data']);
            // !ddd($result['data']);

            return $result;
        });
    }

    public function supplyWaterIndex() {
        $this->view->addNav($this->lang->t('environment_supplywater_nav_qtsc', 'Thông số'), 'environment/supplywater');

        $factors = VSQtscAPI::getSupplyWaterFactors(true);
        // ddd($factors);

        // Get data for notifcation table
        // $filters = [
        //     'start_time' => VSDateTime::create()->sub(new DateInterval('P1D'))->format('Y-m-d'),
        //     'end_time' => VSDateTime::create()->format('Y-m-d'),
        //     'limit' => 5,
        //     'page' => 1,
        //     'factor' => -1
        // ];
        
        // $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($notifcations);

        $this->view->render('Environment/supplywater.index', [
            'factors' => $factors,
            // 'statistic' => $statistic
        ]);
    }

    public function wasteWaterDownload() {
        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['start_time'])) {
            $startTime             = VSDateTime::create()->sub(new DateInterval('P7D'));
            $filters['start_time'] = $startTime->format('U');
        }

        if (empty($filters['end_time'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        }

        VSQtscAPI::downloadWasteWaterHistory($filters);
    }

    public function wasteWaterHistory()
    {
        $this->view->addNav($this->lang->t('environment_wastewater_history_nav_qtsc', 'Lịch sử'), 'environment/wastewater/history');

        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['from'])) {
            $startTime             = VSDateTime::create()->sub(new DateInterval('P1D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('Y-m-d', $filters['from']);
        }

        if (empty($filters['to'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        } else {
            $endTime = VSDateTime::createFromFormat('Y-m-d', $filters['to']);
        }

        //
        // $filters['limit'] = 5;
        // $factorFilters = [
        //     'start_time' => $filters['start_time'],
        //     'limit' => -1
        // ];
        // ddd($filters);
        $factors = VSQtscAPI::getWasteWaterFactors(true);
        if (!empty($filters['factor']) && isset($factors[$filters['factor']])) {
            $factorFilterId = $filters['factor'];
        } else {
            $factorFilterId = VSArray::first($factors)->getId();
        }
        
        // ddd($factorFilterId, $filters);
        // Get factor history
        // $factorHistory = VSQtscAPI::getWasteWaterHistory($factorFilters);
        // ddd($factorHistory);
        // $history = VSQtscAPI::getWasteWaterHistory($filters);
        // ddd($factors);
        // ddd($startTime, $endTime);
        $this->view->render('Environment/wastewater.history', [
            'factors'   => $factors,
            'startTime' => $startTime,
            'endTime'   => $endTime,
            'factorFilterId' => $factorFilterId
        ]);
    }

    public function wasteWaterNotification()
    {
        $this->view->addNav($this->lang->t('environment_wastewater_notification_nav_qtsc', 'Thông báo'), 'environment/notification');

        $filters          = $this->request->get();
        $filters['limit'] = 10;

        if(empty($filters['from'])) {
            $filters['from'] = VSDateTime::create()->sub(new DateInterval('P1D'))
                ->format(VSDateTime::DB_DATE);
        }

        if (!empty($filters['from'])) {
            $filters['start_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['from'] . ' 00:00:00'
            )->format('Y-m-d');
        }

        if (!empty($filters['to'])) {
            $filters['end_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['to'] . ' 24:00:00'
            )->format('Y-m-d');
        }

        $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($statistic);
        $this->view->render('Environment/wastewater.notification', [
            // 'factors' => $factors,
            'statistic' => $statistic,
            'filters' => $filters
        ]);
    }

    // // Just for testing
    // public function wastewaterhistorytest() {
    //     $filters = $this->request->get();

    //     if (empty($filters['start_time'])) {
    //         $filters['start_time'] = VSDateTime::create()
    //             ->sub(new DateInterval('P1D'))->format('Y-m-d');
    //     }

    //     $data = VSQtscAPI::getWasteWaterHistory($filters);
    //     ddd($data);
    // }
    
    public function wasteWaterStatistic() {
        VSJson::process(function() {
            $filters = $this->request->get();
            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P1D'))->format('Y-m-d');
            }

            $result = VSQtscAPI::getWasteWaterStatistic($filters);ddd($result);
            $result['status'] = true;

            return $result;
        });
    }

    public function postWasteWaterStatistic() {
        VSJson::process(function() {
            $filters = $this->request->post();

            // Making start time default 7 days
            if (empty($filters['start_time'])) {
                $filters['start_time'] = VSDateTime::create()
                    ->sub(new DateInterval('P1D'))->format('Y-m-d');
            }

            $filters['data_type'] = 'array';
            $result = VSQtscAPI::getWasteWaterStatistic($filters);
            $result['status'] = true;
            // !ddd($result);
            return $result;
        });
    }

    public function postWasteWaterHistory()
    {
        $filters = $this->request->post();

        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P1D'))->format('Y-m-d');
        }

        $filters['data_type'] = 'array';
        $data = VSQtscAPI::getWasteWaterHistory($filters);
        $data['status'] = true;

        VSJson::response($data);
    }

    // Just for testing
    // public function wasteWaterCurrent() {
    //     $result = VSQtscAPI::getCurrentWasteWaterStats();
    //     ddd($result);

    // }

    public function postWasteWaterCurrent()
    {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentWasteWaterStats();
            // krsort($result['data']);
            // !ddd($result['data']);

            return $result;
        });
    }

    public function wasteWaterIndex()
    {
        $this->view->addNav($this->lang->t('environment_wastewater_nav_qtsc', 'Thông số'), 'environment/wastewater');

        $factors = VSQtscAPI::getWasteWaterFactors(true);
        // ddd($factors);

        // Get data for notifcation table
        // $filters = [
        //     'start_time' => VSDateTime::create()->sub(new DateInterval('P1D'))->format('Y-m-d'),
        //     'end_time' => VSDateTime::create()->format('Y-m-d'),
        //     'limit' => 5,
        //     'page' => 1,
        //     'factor' => -1
        // ];
        
        // $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($notifcations);

        $this->view->render('Environment/wastewater.index', [
            'factors' => $factors,
            // 'statistic' => $statistic
        ]);
    }

    public function index() {
        $history = VSQtscAPI::getLighteningHistory([
            'start_time'  => VSDateTime::create()->sub(new DateInterval('P29D'))
                ->setTime(0, 0, 0)->format('U'),
            'report_type' => '2',
        ]);

        $factors = VSQtscAPI::getWasteWaterFactors(true);

        $this->view->render('Environment/index', [
            'history' => $history,
            'factors' => $factors
        ]);
    }

    public function __construct($mainController = null)
    {
        parent::__construct($mainController);

        VSQtscAPI::init();
    }
}
