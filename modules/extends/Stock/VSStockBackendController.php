<?php
/**
 * Class VSStockBackendController
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSStockBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->model             = VSModel::load($this);
    }

    public function crawlGeneralInfo() {
        $inputCodeId = $this->request->vs(2);

        try {
            $code = $this->__getCrawlingCode($inputCodeId, null);
            $info = VSStock::crawlStockGeneralInfo($code);
            // ddd(number_format($info->getCurrentPrice()), number_format($info->getCurrentStock()));
            $modelCode = VSModel::load($this->model, 'Code');

            $modelReport = VSModel::load($this->model, 'AnnualReport');
            $report = $modelReport->getYearByCode($code, 2019);
            $code->setReport($report)->setCurrentPrice($info->getCurrentPrice())
                ->setCurrentStock($info->getCurrentStock());
            // ddd($code->getCode(),$code->calculateEPS(),$code->calculatePE());
            $modelCode->edit($code->getId(), [
                'current_price' => $info->getCurrentPrice(),
                'current_stock' => $info->getCurrentStock(),
                'eps' => $code->calculateEPS(),
                'pe' => $code->calculatePE()
            ]);

            VSAlert::setSuccess(VSString::format(
                'Hệ thống đã cập nhật giá <b>%s</b> và <b>%s</b> KLCP lưu hành cho mã <b>%s</b>.',
                number_format($info->getCurrentPrice()), number_format($info->getCurrentStock()), $code->getCode()
            ));

            $nextCode = $modelCode->getNextIdByFormat($code->getId(), null, true);
            if(null === $nextCode) {
                VSAlert::setSuccess('Hệ thống đã hoàn tất quét toàn bộ giá và KLCP lưu hành cho các mã.');

                VSRedirect::to('stock/ratios');
            }

            VSAlert::setInfo(VSString::format(
                'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>',
                $nextCode->getCode()
            ));

            $toLocation = 'crawlgeneralinfo/'.$nextCode->getId();
            $year = null;

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/ratios');
        }
    }

    public function rebuildRatioIndex() {
        $inputCodeId = $this->request->vs(2);

        try {
            $code = $this->__getCrawlingCode($inputCodeId, null);
            $modelReport = VSModel::load($this->model,'AnnualReport');
            $reports = $modelReport->getAll(['code_id' => $code->getId()]);
            $modelRatio = VSModel::load($this->model,'AnnualRatio');
            $modelRatio->build($reports);
            
            VSAlert::setSuccess(VSString::format(
                'Mã <b>%s</b> đã được cập nhật thành công.',
                $code->getCode()
            ));

            $modelCode = VSModel::load($this->model,'Code');
            $nextCode = $modelCode->getNextIdByFormat($code->getId(), null);
            if(null === $nextCode) {
                VSAlert::setInfo(
                    $this->lang->t('stock_build_ratio_over', 'Hiện tại không có mã để xử lý tiếp. Có thể toàn bộ mã đã được cập nhật.')
                );

                VSRedirect::to('stock/ratios');
            }

            VSAlert::setInfo(VSString::format(
                $this->lang->t('stock_build_ratio_info', 'Mã <b>%s</b> sẽ được xử lý kế tiếp. Vui lòng chờ giây lát.'),
                $nextCode->getCode()
            ));

            $this->view->render('Stock/ratios.build',[
                'code' => $nextCode
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/ratios');
        }
    }

    public function postSaveRatios() {
        try {
            $data = $this->request->post();
            // ddd($data);
            // Sorting data
            foreach($data as $key => $formulaData) {
                if(VSString::has($formulaData['operator'],'<')) rsort($formulaData['values']);
                else sort($formulaData['values']);

                sort($formulaData['points']);
                $data[$key] = $formulaData;
                // ddd($data);
            }
            
            $path = VS_ROOT_PATH.DS.'customdata'.DS.'Stock'.DS.'Config'.DS.'ratios.json';
            VSJson::encodeFile($path, $data);

            VSAlert::setSuccess('Lưu công thức thành công!');
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('stock/ratios');
    }

    public function postCodeRatio() {
        VSRedirect::to(
            'stock/ratios&code='.$this->request->post('code').'&year='.$this->request->post('year')
        );
    }

    public function ratios() {
        $inputYear = empty($this->request->get('year'))?2019:$this->request->get('year');
        $inputCode = empty($this->request->get('code'))?'VNM':$this->request->get('code');

        try {
            $modelCode = VSModel::load($this->model, 'Code');
            $code = $modelCode->getByCode($inputCode);

            $modelReport = VSModel::load($this->model, 'AnnualReport');
            $report = $modelReport->getYearByCode($code, $inputYear);
            if(null === $report) {
                throw new VSException(VSString::format(
                    'Không tìm thấy báo cáo cho năm <b>%d</b> của mã chứng khoán <b>%s</b>.',
                    $inputYear, $code->getCode()
                ));
            }
            
            $previousReports = $modelReport->getPreviousByRangeOfYear($code, $inputYear-1, 3);
            // ddd($previousReports);
            $report->setPreviousReports($previousReports);

            $topCodes = $modelCode->getByTopPoint($inputYear);
            $modelCashflow = VSModel::load($this->model, 'CashflowAnnualReport');
            $cashflowReport = $modelCashflow->loadByReport($report);

            // ddd($report, number_format($report->getAccountsPayable()));
            // ddd($report->displayByKey('gross_profit'));
            $path = VS_ROOT_PATH.DS.'customdata'.DS.'Stock'.DS.'Config'.DS.'ratios.json';
            $config = VSJson::decodeFile($path);
            $report->setConfig($config);
            // ddd($report->calculatePointByKey('gross_profit'));
            // ddd($config);
            // Crawl volume
            $info = VSStock::crawlStockGeneralInfo($code);
            // ddd($info);
            $code->setReport($report)->setCurrentPrice($info->getCurrentPrice())->setCurrentStock($info->getCurrentStock());
            // ddd($eps,$pe);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('Stock/ratios', [
            'year' => $inputYear,
            'code' => $code,
            'report' => $report,
            'ratios' => VSStock::getRatioFields(),
            'config' => $config,
            'topCodes' => $topCodes
        ]);
    }

    public function importBankReport() {
        $inputId = $this->request->vs(2);
        $inputYear = intval($this->request->get('year'));
        

        $crawlFromYear = 2004;
        $maxCrawlYear = VSDateTime::create()->format('Y') - 1;
        
        try {
            $code = $this->__getCrawlingCode($inputId, VSStockFinancialReportingFormat::BANK);

            // If code is bank, just ignore and crawl next code
            if(!$code->isBank()) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_notbank_warning', 'Mã <b>%s</b> không thuộc dạng báo cáo lĩnh vực ngân hàng. Hệ thống sẽ bỏ qua việc quét mã này.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code, 'importbankreport', VSStockFinancialReportingFormat::BANK);
            }

            $year = empty($inputYear)?$crawlFromYear:$inputYear;

            if($year > $maxCrawlYear) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_complete', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo cho mã <b>%s</b>.'),
                    $code->getCode()
                ));

                VSRedirect::to('stock/allcodes');
            }

            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/BSheet/'.$year.'/0/0/0/ket-qua-hoat-dong-kinh-doanh-cong-ty-co-phan-tap-doan-hoa-phat.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                $this->__crawlNextCode($code, 'importbankreport', VSStockFinancialReportingFormat::BANK);
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            $fields = VSStock::getBankFinancialReportFields();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                $class = trim($row->getAttribute('class'));
                if($field == 'asset_st_investment_held'
                && $class != 'r_item_a') {
                    $data[$field] = '';
                    continue;
                }
                
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }
            // Working here
            ddd($data);
            if(!empty($data) && !empty($data['total_resource'])) {
                $modelStockReport = VSModel::load($this->model,'StockAnnualReport');

                $data['code_id'] = $code->getId();
                $data['year'] = $year;

                if($report = $modelStockReport->getByYear($code->getId(), $year)) {
                    $modelStockReport->edit($report->getId(), $data);
                }
                else {
                    $modelStockReport->add($data);
                }
                
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_success', 'BCTC năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                    $year, $code->getCode()
                ));
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importaccountingreport/';
            if($year < $maxCrawlYear) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho năm %d</b>'),
                    $year+1
                ));

                $toLocation .= $code->getId();
            }
            else {
                $modelCode = VSModel::load($this->model, 'Code');
                $nextCode = $modelCode->getNextId($code->getId());
                if(null === $nextCode) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.'),
                        $code->getCode()
                    ));
    
                    VSRedirect::to('stock/allcodes');
                }

                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info_next', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>'),
                    $nextCode->getCode()
                ));

                $toLocation .= $nextCode->getId();
                $year = $crawlFromYear;
            }

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    public function importCashflowQuarterReport() {
        // Need testing
        $inputId = $this->request->vs(2);
        
        try {
            $modelReport = VSModel::load($this->model, 'QuarterReport');
            
            if(empty($inputId))  {
                $report = VSArray::first($modelReport->getAll(['limit' => 1]));
                if(null === $report) {
                    VSAlert::setInfo('Không có báo cáo nào để quét. Bạn cần quét báo cáo kế toán trước khi thực hiện công cụ quét này.');
                    VSRedirect::to('stock/allcodes');
                }
            }
            else $report = $modelReport->getItem($inputId);

            $year = $report->getYear();
            $modelCode = VSModel::load($this->model, 'Code');
            $code = $modelCode->getItem($report->getCodeId());
            
            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/CashFlow/'.$year.'/4/0/0/0/luu-chuyen-tien-te-gian-tiep-tap-doan-vingroup-cong-ty-co-phan.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_report_data_empty', 'Mã <b>%s</b> không có dữ liệu.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code,'importcashflowquarterreport');
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            $fields = VSStock::getCashFlowReportFields();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[1][$field] = VSString::replace($row->getChildren()[3]->innerHTml(), ',');
                $data[2][$field] = VSString::replace($row->getChildren()[5]->innerHTml(), ',');
                $data[3][$field] = VSString::replace($row->getChildren()[7]->innerHTml(), ',');
                $data[4][$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }

            if(!empty($data)) {
                $modelStockReport = VSModel::load($this->model,'CashflowQuarterReport');

                foreach($data as $quarter => $dataQuarter) {
                    if(empty($dataQuarter['end_cash_equivalent'])) {
                        VSAlert::setWarning(VSString::format(
                            $this->lang->t('stock_crawl_quarter_report_empty', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu!'),
                            $quarter, $year, $code->getCode()
                        ));
                        continue;
                    }

                    $dataQuarter['code_id'] = $code->getId();
                    $dataQuarter['year'] = $year;
                    $dataQuarter['quarter'] = $quarter;

                    if($cashflowReport = $modelStockReport->getByQuarter($code->getId(), $year, $quarter)) {
                        $modelStockReport->edit($cashflowReport->getId(), $dataQuarter);
                    }
                    else {
                        $modelStockReport->add($dataQuarter);
                    }

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_quarter_report_success', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                        $quarter, $year, $code->getCode()
                    ));
                }
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importcashflowquarterreport/';
            $nextReport = $modelReport->getNextYearOfReport($report);
            
            if(null === $nextReport) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.')
                ));

                VSRedirect::to('stock/allcodes');
            }

            $nextCode = $modelCode->getItem($nextReport->getCodeId());
            VSAlert::setInfo(VSString::format(
                $this->lang->t('stock_crawl_cashflow_report_next', 'Vui lòng chờ giây lát! Hệ thống sẽ tiếp tục quét cho năm <b>%d</b> mã <b>%s</b>'),
                $year, $nextCode->getCode()
            ));

            $toLocation .= $nextReport->getId();
            $year = null;

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    public function __crawlNextReport($report, $location = 'importcashflowreport') {
        $modelReport = VSModel::load($this->model, 'AnnualReport');
        
        $nextReport = $modelReport->getNextId($report->getId());
        if(null === $nextReport) {
            VSAlert::setInfo(
                $this->lang->t('stock_crawl_report_over', 'Hiện tại không có báo cáo để quét tiếp. Có thể toàn bộ mã đã được cập nhật.')
            );

            VSRedirect::to('stock/allcodes');
        }

        $modelCode = VSModel::load($this->model, 'Code');
        $code = $modelCode->getItem($nextReport->getId());
        VSAlert::setInfo(VSString::format(
            $this->lang->t('stock_crawl_next_report_info', 'Báo cáo cho năm <b>%s</b> của mã <b>%s</b> sẽ được xử lý kế tiếp.'),
            $nextReport->getYear(), $nextCode->getCode()
        ));

        VSRedirect::to('stock/'.$location.'/'.$nextReport->getId().'&refresh='.VSRequest::get('refresh'));
    }

    public function importCashflowReport() {
        $inputId = $this->request->vs(2);

        try {
            $modelReport = VSModel::load($this->model, 'AnnualReport');
            
            if(empty($inputId))  {
                $report = VSArray::first($modelReport->getAll(['limit' => 1]));
                if(null === $report) {
                    VSAlert::setInfo('Không có báo cáo nào để quét. Bạn cần quét báo cáo kế toán trước khi thực hiện công cụ quét này.');
                    VSRedirect::to('stock/allcodes');
                }
            }
            else $report = $modelReport->getItem($inputId);

            $modelCode = VSModel::load($this->model, 'Code');
            $code = $modelCode->getItem($report->getCodeId());

            // $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/CashFlow/'.$report->getYear().'/0/0/0/0/luu-chuyen-tien-te-gian-tiep-tap-doan-vingroup-cong-ty-co-phan.chn';
            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/CashFlow/2020/0/0/0/0/luu-chuyen-tien-te-gian-tiep-tap-doan-vingroup-cong-ty-co-phan.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_report_data_empty', 'Mã <b>%s</b> không có dữ liệu.'),
                    $code->getCode()
                ));

                $this->__crawlNextReport($report);
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            $fields = VSStock::getCashFlowReportFields();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }

            if(!empty($data) && !empty($data['end_cash_equivalent'])) {
                $modelCashFlowReport = VSModel::load($this->model,'CashflowAnnualReport');

                $data['code_id'] = $code->getId();
                $data['year'] = $report->getYear();

                if($cashflowReport = $modelCashFlowReport->getByYear($code->getId(), $report->getYear())) {
                    $modelCashFlowReport->edit($cashflowReport->getId(), $data);
                }
                else {
                    $modelCashFlowReport->add($data);
                }
                
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_success', 'BCTC năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                    $report->getYear(), $code->getCode()
                ));
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $report->getYear(), $code->getCode()
                ));
            }

            $toLocation = 'importcashflowreport/';
            
            $nextReport = $modelReport->getNextId($report->getId());
            if(null === $nextReport) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.')
                ));

                VSRedirect::to('stock/allcodes');
            }

            $nextCode = $modelCode->getItem($nextReport->getCodeId());
            VSAlert::setInfo(VSString::format(
                $this->lang->t('stock_crawl_cashflow_report_next', 'Vui lòng chờ giây lát! Hệ thống sẽ tiếp tục quét cho năm <b>%d</b> mã <b>%s</b>'),
                $report->getYear(), $nextCode->getCode()
            ));

            $toLocation .= $nextReport->getId();
            $year = null;

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    public function importBusinessQuarterReport() {
        $inputId = $this->request->vs(2);
        $inputYear = intval($this->request->get('year'));
        

        $crawlFromYear = 2004;
        $maxCrawlYear = 2019;
        
        try {
            $code = $this->__getCrawlingCode($inputId);

            // If code is bank, just ignore and crawl next code
            if(!$code->isNormal()) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_abnormal_warning', 'Mã <b>%s</b> thuộc dạng báo cáo lĩnh vực tài chính & ngân hàng. Hệ thống sẽ bỏ qua việc quét mã này.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code,'importbusinessquarterreport');
            }

            $modelQuarterReport = VSModel::load($this->model, 'QuarterReport');
            if(empty($inputYear)) {
                // Get the first year
                $firstYear = $modelQuarterReport->getFirstYear($code);
                
                if(null === $firstYear) $year = $crawlFromYear;
                else $year = $firstYear->getYear();
            }
            else {
                $year = $inputYear;
            }

            if($year > $maxCrawlYear) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_business_complete', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo cho mã <b>%s</b>.'),
                    $code->getCode()
                ));

                VSRedirect::to('stock/allcodes');
            }

            // Check if code has report of input year
            if(!$modelQuarterReport->hasYear($code, $year)) {
                $nextYearReport = $modelQuarterReport->getNextYear($code, $year);
                if(null === $nextYearReport) {
                    $this->__crawlNextCode($code,'importbusinessquarterreport');
                }
                
                $year = $nextYearReport->getYear();
            }

            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/IncSta/'.$year.'/4/1/0/bao-cao-tai-chinh-cong-ty-co-phan-tap-doan-hoa-phat.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_report_data_empty', 'Mã <b>%s</b> không có dữ liệu.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code,'importbusinessquarterreport');
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            if($year <= 2014) $fields = VSStock::getBusinessReportFields();
            else $fields = VSStock::getBusinessReportFieldsAfter2014();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[1][$field] = VSString::replace($row->getChildren()[3]->innerHTml(), ',');
                $data[2][$field] = VSString::replace($row->getChildren()[5]->innerHTml(), ',');
                $data[3][$field] = VSString::replace($row->getChildren()[7]->innerHTml(), ',');
                $data[4][$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }
            
            if(!empty($data)) {
                $modelStockReport = VSModel::load($this->model,'QuarterReport');
                foreach($data as $quarter => $dataQuarter) {
                    if(empty($dataQuarter['income_sale_revenue'])) {
                        VSAlert::setWarning(VSString::format(
                            $this->lang->t('stock_crawl_quarter_report_empty', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu!'),
                            $quarter, $year, $code->getCode()
                        ));
                        continue;
                    }

                    $dataQuarter['code_id'] = $code->getId();
                    $dataQuarter['year'] = $year;
                    $dataQuarter['quarter'] = $quarter;

                    if($report = $modelStockReport->getByQuarter($code->getId(), $year, $quarter)) {
                        $modelStockReport->edit($report->getId(), $dataQuarter);
                    }
                    else {
                        $modelStockReport->add($dataQuarter);
                    }

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_quarter_report_success', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                        $quarter, $year, $code->getCode()
                    ));
                }
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importbusinessquarterreport/';
            if($year < $maxCrawlYear) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho năm %d</b>'),
                    $year+1
                ));

                $toLocation .= $code->getId();
            }
            else {
                $modelCode = VSModel::load($this->model, 'Code');
                $nextCode = $modelCode->getNextId($code->getId());
                if(null === $nextCode) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.'),
                        $code->getCode()
                    ));
    
                    VSRedirect::to('stock/allcodes');
                }

                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info_next', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>'),
                    $nextCode->getCode()
                ));

                $toLocation .= $nextCode->getId();
                $year = null;
            }

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    /**
     * Get stock code to crawl. If code id is empy, get the first one by specified format.
     *
     * @param integer $codeId
     * @param integer $format - Specified format to determined the first code.
     * @return VSStockCodeEntity
     */
    private function __getCrawlingCode($codeId = null, $format = VSStockFinancialReportingFormat::NORMAL, $isTest = false) {
        $modelCode = VSModel::load($this->model, 'Code');
        if(empty($codeId)) {
            return $modelCode->getFirstByFormat($format, $isTest);
        }

        return $code = $modelCode->getItem($codeId);
    }

    private function __crawlNextCode(VSStockCodeEntity $code, $location = 'importaccountingreport', $format = VSStockFinancialReportingFormat::NORMAL, $isTest = false) {
        $modelCode = VSModel::load($this->model,'Code');
        
        $nextCode = $modelCode->getNextIdByFormat($code->getId(), $format, $isTest);
        if(null === $nextCode) {
            VSAlert::setInfo(
                $this->lang->t('stock_crawl_over', 'Hiện tại không có mã để quét tiếp. Có thể toàn bộ mã đã được cập nhật.')
            );

            VSRedirect::to('stock/allcodes');
        }

        VSAlert::setInfo(VSString::format(
            $this->lang->t('stock_crawl_isbank_info', 'Mã <b>%s</b> sẽ được xử lý kế tiếp.'),
            $nextCode->getCode()
        ));

        VSRedirect::to('stock/'.$location.'/'.$nextCode->getId().'&refresh='.VSRequest::get('refresh'));
    }

    /**
     * Import financial report of specified stock code
     *
     * @return void
     */
    public function importAccountingQuarterReport() {
        $inputId = $this->request->vs(2);
        $inputYear = intval($this->request->get('year'));
        

        $crawlFromYear = 2004;
        $maxCrawlYear = 2019; //VSDateTime::create()->format('Y') - 1;
        
        try {
            $code = $this->__getCrawlingCode($inputId);

            // If code is bank, just ignore and crawl next code
            if(!$code->isNormal()) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_abnormal_warning', 'Mã <b>%s</b> thuộc dạng báo cáo lĩnh vực tài chính & ngân hàng. Hệ thống sẽ bỏ qua việc quét mã này.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code, 'importaccountingquarterreport');
            }

            if(empty($inputYear)) {
                // Get the first year
                $modelAnnualReport = VSModel::load($this->model, 'AnnualReport');
                $firstYear = $modelAnnualReport->getFirstYear($code);
                
                if(null === $firstYear) $year = $crawlFromYear;
                else $year = $firstYear->getYear();
            }
            else {
                $year = $inputYear;
            }
            
            if($year > $maxCrawlYear) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_complete', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo cho mã <b>%s</b>.'),
                    $code->getCode()
                ));

                VSRedirect::to('stock/allcodes');
            }

            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/BSheet/'.$year.'/4/1/0/bao-cao-tai-chinh-cong-ty-co-phan-sua-viet-nam.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);

            // ddd($rawData, $url);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                $this->__crawlNextCode($code, 'importaccountingquarterreport');
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            if($year <= 2014) $fields = VSStock::getFinancialReportFields();
            else $fields = VSStock::getFinancialReportFieldsAfter2014();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                $class = trim($row->getAttribute('class'));
                if($field == 'asset_st_investment_held'
                && $class != 'r_item_a') {
                    $data[$field] = '';
                    continue;
                }
                
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[1][$field] = VSString::replace($row->getChildren()[3]->innerHTml(), ',');
                $data[2][$field] = VSString::replace($row->getChildren()[5]->innerHTml(), ',');
                $data[3][$field] = VSString::replace($row->getChildren()[7]->innerHTml(), ',');
                $data[4][$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }
            
            if(!empty($data)) {
                $modelStockReport = VSModel::load($this->model,'QuarterReport');

                foreach($data as $quarter => $dataQuarter) {
                    if(empty($dataQuarter['total_resource']) && empty($dataQuarter['asset_st'])) {
                        VSAlert::setWarning(VSString::format(
                            $this->lang->t('stock_crawl_quarter_report_empty', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu!'),
                            $quarter, $year, $code->getCode()
                        ));
                        continue;
                    }

                    $dataQuarter['code_id'] = $code->getId();
                    $dataQuarter['year'] = $year;
                    $dataQuarter['quarter'] = $quarter;

                    if($report = $modelStockReport->getByQuarter($code->getId(), $year, $quarter)) {
                        $modelStockReport->edit($report->getId(), $dataQuarter);
                    }
                    else {
                        $modelStockReport->add($dataQuarter);
                    }

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_quarter_report_success', 'BCTC Quý <b>%d</b> năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                        $quarter, $year, $code->getCode()
                    ));
                }
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importaccountingquarterreport/';
            if($year < $maxCrawlYear) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho năm %d</b>'),
                    $year+1
                ));

                $toLocation .= $code->getId();
            }
            else {
                $modelCode = VSModel::load($this->model, 'Code');
                $nextCode = $modelCode->getNextId($code->getId());
                if(null === $nextCode) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.'),
                        $code->getCode()
                    ));
    
                    VSRedirect::to('stock/allcodes');
                }

                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info_next', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>'),
                    $nextCode->getCode()
                ));

                $toLocation .= $nextCode->getId();
                $year = null;
            }

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    /**
     * This function need to check year that's have no accounting report
     *
     * @return void
     */
    public function importBusinessReport() {
        $inputId = $this->request->vs(2);
        $inputYear = intval($this->request->get('year'));
        $inputForceYear = intval($this->request->get('forceyear'));

        $crawlFromYear = 2020;
        $maxCrawlYear = VSDateTime::create()->format('Y') - 1;
        
        try {
            $code = $this->__getCrawlingCode($inputId,null,true);

            // If code is bank, just ignore and crawl next code
            if(!$code->isNormal()) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_abnormal_warning', 'Mã <b>%s</b> thuộc dạng báo cáo lĩnh vực tài chính & ngân hàng. Hệ thống sẽ bỏ qua việc quét mã này.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code,'importbusinessreport',null,true);
            }

            if(!empty($inputForceYear)) {
                $year = $inputForceYear;
            }
            else {
                if(empty($inputYear)) {
                    // Get the first year
                    $modelAnnualReport = VSModel::load($this->model, 'AnnualReport');
                    $firstYear = $modelAnnualReport->getFirstYear($code);
                    
                    if(null === $firstYear) $year = $crawlFromYear;
                    else $year = $firstYear->getYear();
                }
                else {
                    $year = $inputYear;
                }
            }

            if($year > $maxCrawlYear) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_business_complete', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo cho mã <b>%s</b>.'),
                    $code->getCode()
                ));

                VSRedirect::to('stock/allcodes');
            }

            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/IncSta/'.$year.'/0/0/0/bao-cao-tai-chinh-cong-ty-co-phan-tap-doan-hoa-phat.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_report_data_empty', 'Mã <b>%s</b> không có dữ liệu.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code,'importbusinessreport',null,true);
            }


            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            if($year <= 2014) $fields = VSStock::getBusinessReportFields();
            else $fields = VSStock::getBusinessReportFieldsAfter2014();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }
            
            if(!empty($data)) {
                $modelStockReport = VSModel::load($this->model,'StockAnnualReport');

                $data['code_id'] = $code->getId();
                $data['year'] = $year;

                if($report = $modelStockReport->getByYear($code->getId(), $year)) {
                    $modelStockReport->edit($report->getId(), $data);
                }
                else {
                    $modelStockReport->add($data);
                }
                
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_success', 'BCTC năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                    $year, $code->getCode()
                ));
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importbusinessreport/';
            if($year < $maxCrawlYear && empty($inputForceYear)) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho năm %d</b>'),
                    $year+1
                ));

                $toLocation .= $code->getId();
            }
            else {
                $modelCode = VSModel::load($this->model, 'Code');
                $nextCode = $modelCode->getNextIdByFormat($code->getId(),null,true);
                if(null === $nextCode) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.'),
                        $code->getCode()
                    ));
    
                    VSRedirect::to('stock/allcodes');
                }

                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info_next', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>'),
                    $nextCode->getCode()
                ));
                
                $toLocation .= $nextCode->getId();
                $year = null;
            }

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    /**
     * Import financial report of specified stock code
     *
     * @return void
     */
    public function importAccountingReport() {
        $inputId = $this->request->vs(2);
        $inputYear = intval($this->request->get('year'));
        

        $crawlFromYear = 2020;
        $maxCrawlYear = 2020;
        
        try {
            $code = $this->__getCrawlingCode($inputId);

            // If code is bank, just ignore and crawl next code
            if(!$code->isNormal()) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_abnormal_warning', 'Mã <b>%s</b> thuộc dạng báo cáo lĩnh vực tài chính & ngân hàng. Hệ thống sẽ bỏ qua việc quét mã này.'),
                    $code->getCode()
                ));

                $this->__crawlNextCode($code);
            }

            $year = empty($inputYear)?$crawlFromYear:$inputYear;

            if($year > $maxCrawlYear) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_complete', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo cho mã <b>%s</b>.'),
                    $code->getCode()
                ));

                VSRedirect::to('stock/allcodes');
            }

            $url = 'https://s.cafef.vn/bao-cao-tai-chinh/'.$code->getCode().'/BSheet/'.$year.'/0/0/0/ket-qua-hoat-dong-kinh-doanh-cong-ty-co-phan-tap-doan-hoa-phat.chn';
            $rawData = VSRequest::doGet($url);
            $domHTML = VSHTML::domLoad($rawData->body);
            $nodeTableContent = $domHTML->getElementById('tableContent');
            if(null === $nodeTableContent) {
                $this->__crawlNextCode($code);
            }

            // ddd($year,str_replace(',','', $nodeTableContent->getChildren()[3]->getChildren()[9]->innerHTml()));
            // ddd(VSStock::getFinancialReportFields());
            if($year <= 2014) $fields = VSStock::getFinancialReportFields();
            else $fields = VSStock::getFinancialReportFieldsAfter2014();

            $data = [];
            $count = 1;
            $rows = $nodeTableContent->getChildren();
            foreach($fields as $field) {
                if(!isset($rows[$count])) break;
                
                $row = $rows[$count];
                if(null === $row) break;
                
                $count += 2;
                $class = trim($row->getAttribute('class'));
                if($field == 'asset_st_investment_held'
                && $class != 'r_item_a') {
                    $data[$field] = '';
                    continue;
                }
                
                // $data[$field] = $row->getChildren()[9]->innerHTml();
                $data[$field] = VSString::replace($row->getChildren()[9]->innerHTml(), ',');
            }
            // ddd($data, $year);
            if(!empty($data) && (!empty($data['total_resource']) || !empty($data['asset_st']))) {
                $modelStockReport = VSModel::load($this->model,'StockAnnualReport');

                $data['code_id'] = $code->getId();
                $data['year'] = $year;

                if($report = $modelStockReport->getByYear($code->getId(), $year)) {
                    $modelStockReport->edit($report->getId(), $data);
                }
                else {
                    $modelStockReport->add($data);
                }
                
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_success', 'BCTC năm <b>%d</b> cho mã <b>%s</b> đã được cập nhật thành công!'),
                    $year, $code->getCode()
                ));
            }
            else {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_empty', 'BCTC năm <b>%d</b> cho mã <b>%s</b> không có dữ liệu.'),
                    $year, $code->getCode()
                ));
            }

            $toLocation = 'importaccountingreport/';
            if($year < $maxCrawlYear) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho năm %d</b>'),
                    $year+1
                ));

                $toLocation .= $code->getId();
            }
            else {
                $modelCode = VSModel::load($this->model, 'Code');
                $nextCode = $modelCode->getNextIdByFormat($code->getId());
                if(null === $nextCode) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('stock_crawl_annual_complete_all', 'Hệ thống đã hoàn thành quét toàn bộ báo cáo tất cả các mã.'),
                        $code->getCode()
                    ));
    
                    VSRedirect::to('stock/allcodes');
                }

                VSAlert::setInfo(VSString::format(
                    $this->lang->t('stock_crawl_annual_report_info_next', 'Vui lòng chờ giây lát! Hệ thống sẽ <b>tiếp tục quét cho mã %s</b>'),
                    $nextCode->getCode()
                ));

                $toLocation .= $nextCode->getId();
                $year = null;
            }

            $this->view->render('Stock/crawl', [
                'toLocation' => $toLocation,
                'year' => $year
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('stock/allcodes');
        }
    }

    /**
     * Listing all stock codes
     *
     * @return void
     */
    public function allCodes() {
        $modelCode = VSModel::load($this->model, 'Code');
        $stockCodes = $modelCode->getAll();

        $this->view->render('Stock/code.list', [
            'stockCodes' => $stockCodes
        ]);
    }

    /**
     * Import all stock codes of Vietnam exchanges
     *
     * @return void
     */
    public function importCode() {
        $url = 'https://iboard.ssi.com.vn/dchart/api/1.1/defaultAllStocks';
		$rawData = VSRequest::doGet($url);
		$data = VSJson::decode($rawData->body)['data'];
        
        $exchanges = $this->model->getAll();
        $newExchanges = [];
        foreach($exchanges as $exchange) {
            $newExchanges[$exchange->getCode()] = $exchange;
        }

        if(!empty($data)) {
            $count = 0;
            $modelCode = VSModel::load($this->model, 'Code');
            foreach($data as $row) {
                // Ignore stock code have length > 3
                if(VSString::length($row['code']) > 3) continue;
                // Identify exchange
                $exchange =  $newExchanges[$row['exchange']];
                if(null === $exchange) continue;
                
                $dataCode = $row;
                $dataCode['exchange_id'] = $exchange->getId();
                $dataCode['stock_no'] = $row['stockNo'];
                $dataCode['client_name'] = $row['clientName'];
                $dataCode['client_name_en'] = $row['clientNameEn'];
                
                
                
                $modelCode->add($dataCode);
                $count++;
            }

            if($count > 0) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('stock_code_import_success', 'Cập nhật <b>%d</b> mã chứng khoán thành công!'),
                    $count
                ));
            }
            else {
                VSAlert::setWarning(
                    $this->lang->t('stock_code_import_warning', 'Không có mã chứng nào được cập nhật!')
                );
            }
        }

		VSRedirect::to('stock/allcodes');
    }

    public function postSave() {
        $exchange = $this->_checkRequestId();
        
        $data = $this->validate->run($this->request->post(), [
            'code' => 'required',
        ]);

        $errors = [];
        if (false === $data) {
            $errors = $this->validate->getErrors($this);
        } else {
            try {
                if (null === $exchange) {
                    $this->model->add($data);
                    $msg = $this->lang->t('stock_exchange_add_success', 'Thêm sàn mới thành công');
                } else {
                    $this->model->edit($exchange->getId(), $data);
                    $msg = VSString::format($this->lang->t('stock_exchange_edit_success', 'Sàn %s (#%d) được cập nhật thành công'),
                        $exchange->getCode(), $exchange->getId());
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('stock');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $exchanges = $this->model->getAll();
            $exchange  = $this->model->parseInput($this->request->post());

            $this->view->render('Stock/index', [
                'exchange' => $exchange,
                'echanges'     => $exchanges
            ]);
        }
    }

    public function index()
    {
        $exchanges = $this->model->getAll();
        
        $this->view->make([
            'exchanges' => $exchanges
        ]);
    }

    public function edit()
    {
        $item = $this->_checkRequestId();
        $exchanges = $this->model->getAll();
        $this->view->render('Stock/index',[
            'exchanges' => $exchanges,
            'exchange' => $item
        ]);
    }

    public function postSearchCode()
    {
        $action = $this->request->vs(2);
        if (empty($action)) {
            $action = 'searchcode';
        }

        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/' . $action . '&' . $paramsString);
    }

    public function searchCode()
    {
        $filters = $this->request->get();
        $modelCode = VSModel::load($this->model, 'Code');
        $results = $modelCode->getAll($filters);
        $this->view->render('Stock/code.list',['stockCodes' => $results]);
    }
    
}
