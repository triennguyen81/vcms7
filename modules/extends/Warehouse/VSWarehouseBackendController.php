<?php
/**
 * Class VSWarehouseBackendController
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'Type'.DS.'VSLoader'.PHP_EXT;

class VSWarehouseBackendController extends VSControllerBackend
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

    public function index() {
        $poss = $this->model->getAll();
        $this->view->make(array(
            'poss' => $poss
        ));
    }

    private function __getGroups()
    {
        $groups = array();

        $modelPermission = VSModel::getInstance()->load('Permission');
        $modelGroup      = VSModel::getInstance()->load($modelPermission, 'Group');
        $groups          = $modelGroup->getAll(true);

        return $groups;
    }

    public function create(){
        $groups = $this->__getGroups();
        // $lastDayOfMonth = VSDateTime::lastDayOfMonth();

        $this->view->render('Pos/form', array(
            'groups' => $groups,
            'lastDayOfMonth' => $lastDayOfMonth
        ));
    }

    public function postSave(){
        $pos = $this->_checkRequestId();

        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'name' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $pos) {
                    $posId = $this->model->add($data);
                    $msg = $this->lang->t('pos_add_success', "Thêm cửa hàng mới thành công!");
                }
                else {
                    $this->model->edit($pos->getId(), $data);
                    $msg = sprintf(
                        $this->lang->t('pos_edit_success', "Chỉnh sửa cửa hàng %s (#%d) thành công!"),
                        $pos->getName(), $pos->getId()
                    );
                }

                $this->setMessage($msg);
                VSRedirect::to('pos');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $groups = $this->__getGroups();
            $this->setErrors($errors);
            $this->view->render('pos/form', array(
                'pos'      => $this->model->parseEntity($data),
                'groups'     => $groups
            ));
        }
    }
}
