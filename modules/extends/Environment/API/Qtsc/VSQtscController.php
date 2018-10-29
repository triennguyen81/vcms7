<?php

require_once __DIR__ . DS . 'VSQtscAPI' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterFactor' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterFactorStatistic' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterFactorRecord' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterHistory' . PHP_EXT;
require_once __DIR__ . DS . 'VSQtscWasteWaterHistoryRecord' . PHP_EXT;

class VSQtscController extends VSEnvironmentAPIController
{
    private $__baseURL  = '';
    private $__apiToken = '';

    public function wasteWaterTest()
    {
        $filters = $this->request->get();
        // Making start time default 7 days
        if (empty($filters['start_time'])) {
            $filters['start_time'] = VSDateTime::create()
                ->sub(new DateInterval('P7D'))->format('U');
        }

        $history = VSQtscAPI::getWasteWaterHistory($filters);
        ddd($history);
    }

    public function wasteWaterHistory()
    {
        // $filters       = $this->request->get();
        // Making default time range 7 days
        if (empty($filters['start_time'])) {
            $startTime = VSDateTime::create()->sub(new DateInterval('P7D'));
            $filters['start_time'] = $startTime->format('U');
        } else {
            $startTime = VSDateTime::createFromFormat('U', $filters['start_time']);
        }

        if (empty($filters['end_time'])) {
            $endTime  = VSDateTime::create();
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
        // ddd($history);
        // ddd($startTime, $endTime);
        $this->view->render('Environment/wastewater.history', [
            'factors' => $factors,
            'startTime' => $startTime,
            'endTime' => $endTime
        ]);
    }

    public function wasteWaterAnnouncement()
    {
        $filters          = $this->request->get();
        $filters['limit'] = 10;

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

        $this->view->render('Environment/wastewater.announcement', [
            // 'factors' => $factors,
            'statistic' => $statistic,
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
        $factors = VSQtscAPI::getWasteWaterFactors(true);

        $this->view->render('Environment/wastewater.index', [
            'factors' => $factors,
        ]);
    }

    public function __construct($mainController = null)
    {
        parent::__construct($mainController);

        VSQtscAPI::init();
    }
}
