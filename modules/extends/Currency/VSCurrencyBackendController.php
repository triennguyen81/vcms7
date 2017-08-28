<?php
/**
 * Class VSCurrencyBackendController
 * @category Module
 * @package Currency
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Currency 1.0
 */

class VSCurrencyBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this);
    }

    /**
     * Save process.
     */
    public function postSave() {
        $currency = $this->_checkRequestId();

        $data = $this->request->post();

        $currencytData = $this->validate->run($data, array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                // Begining transaction
                $this->model->start();
                if(false === $currency) {
                    $currencyId = $this->model->add($data);
                    $msg = $this->lang->t('currency_add_success', 'Thêm loại tiền tệ mới thành công!');
                }
                else {
                    $this->model->edit($currency->getId(), $data);
                    $msg = sprintf(
                        $this->lang->t('currency_edit_success', "Chỉnh tiện tệ %s (#%d) thành công!"),
                        $currency->getTitle(), $currency->getId()
                    );
                }
                // Commit transaction
                $this->model->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('currency');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('currency/index', array(
                'currency'      => $this->model->parseInput($data, $currency)
            ));
        }
    }

    /**
     * Set a currency is default one.
     */
    public function postSetDefault() {
        VSJson::process(function() {
            $currencyId = $this->request->post('currency_id');
            $this->model->setDefault($currencyId);
        });
    }

    public function index() {
        $currencies = $this->model->getAll();

        $this->view->make(array(
            'currencies' => $currencies
        ));
    }
}
