<?php

require_once __DIR__ . DS . 'VSQtscAPI' . PHP_EXT;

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

    public function wasteWaterTest()
    {
        // $filters = $this->request->get();
        // // Making start time default 7 days
        // if (empty($filters['start_time'])) {
        //     $filters['start_time'] = VSDateTime::create()
        //         ->sub(new DateInterval('P7D'))->format('U');
        // }
        //
        // $history = VSQtscAPI::getWasteWaterHistory($filters);
        $result['data'] = VSQtscAPI::getCurrentWasteWaterStats();
        ddd($result);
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
        $this->view->addNav($this->lang->t('environment_wastewater_history_nav_qtsc', 'Lịch sử'), 'environment/history');

        $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['start_time'])) {
            $startTime             = VSDateTime::create()->sub(new DateInterval('P7D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('U', $filters['start_time']);
        }

        if (empty($filters['end_time'])) {
            $endTime             = VSDateTime::create();
            $filters['end_time'] = $endTime->format('U');
        } else {
            $endTime = VSDateTime::createFromFormat('U', $filters['end_time']);
        }

        //
        // $filters['limit'] = 5;
        // $factorFilters = [
        //     'start_time' => $filters['start_time'],
        //     'limit' => -1
        // ];
        $factors = VSQtscAPI::getWasteWaterFactors(true);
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
        $this->view->render('Environment/wastewater.history', [
            'factors'   => $factors,
            'startTime' => $startTime,
            'endTime'   => $endTime,
        ]);
    }

    public function wasteWaterNotification()
    {
        $this->view->addNav($this->lang->t('environment_wastewater_notification_nav_qtsc', 'Thông báo'), 'environment/notification');

        $filters          = $this->request->get();
        $filters['limit'] = 10;

        if(empty($filters['from'])) {
            $filters['from'] = VSDateTime::create()->sub(new DateInterval('P6D'))
                ->format(VSDateTime::DB_DATE);
        }

        if (!empty($filters['from'])) {
            $filters['start_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['from'] . ' 00:00:00'
            )->format('U');
        }

        if (!empty($filters['to'])) {
            $filters['end_time'] = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, $filters['to'] . ' 24:00:00'
            )->format('U');
        }

        $statistic = VSQtscAPI::getWasteWaterStatistic($filters);
        // ddd($statistic);
        $this->view->render('Environment/wastewater.notification', [
            // 'factors' => $factors,
            'statistic' => $statistic,
            'filters' => $filters
        ]);
    }

    public function postWasteWaterHistory()
    {
        $filters = $this->request->post();

        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P7D'))->format('U');
        }

        $data = VSQtscAPI::getWasteWaterHistory($filters);

        VSJson::response($data);
    }

    public function postWasteWaterCurrent()
    {
        VSJson::process(function () {
            $result['data'] = VSQtscAPI::getCurrentWasteWaterStats();

            return $result;
        });
    }

    public function wasteWaterIndex()
    {
        $this->view->addNav($this->lang->t('environment_wastewater_nav_qtsc', 'Thông số'), 'environment/wastewater');

        $factors = VSQtscAPI::getWasteWaterFactors(true);

        $this->view->render('Environment/wastewater.index', [
            'factors' => $factors,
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
