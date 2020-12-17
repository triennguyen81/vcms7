<?php
/**
 * Class VSStockBackendController
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Stock 1.0
 */

class VSStockBackendController extends VSControllerERP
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

    /**
     * Import financial report of specified stock code
     *
     * @return void
     */
    public function importAccountingReport() {
        $inputCode = $this->request->vs(2);
        $modelCode = VSModel::load($this->model, 'Code');

        try {
            $code = $modelCode->getByCode($inputCode);
            ddd($code);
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
                    $this->lang->t('stock_code_import_success', 'Cập nhật <b>%d</d> mã chứng khoán thành công!'),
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
