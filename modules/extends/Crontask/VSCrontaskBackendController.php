<?php
/**
 * Class VSCrontaskBackendController
 * @category Module
 * @package Crontask
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
 class VSCrontaskBackendController extends VSControllerBackend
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

         $this->model      = VSModel::getInstance()->load($this);
     }

     public function edit() {
         $crontask = $this->_checkRequestId();
         $crontasks = $this->model->getAll();

         $this->view->render('Crontask/index', array(
             'crontask' => $crontask,
             'crontasks' => $crontasks
         ));
     }

     public function postSave() {
         $crontask = $this->_checkRequestId();

         $data   = $this->validate->run($this->request->post(), array(
             'name'         => 'required',
             'path' => 'required'
         ));

         if ($data === false) {
             $errors = $this->validate->getErrors($this);
         }

         if (empty($errors)) {
             try {
                 if($crontask === false) {
                     $this->model->add($data);
                     $msg = $this->lang->t('crontask_add_success', "Thêm tác vụ định kỳ thành công!");
                 }
                 else {
                     $this->model->edit($crontask->getId(), $data);
                     $msg = $this->lang->t('crontask_edit_success', "Chỉnh sửa tác vụ thành công!");
                 }

                 VSAlert::setSuccess($msg);
                 VSRedirect::to('crontask');
             } catch (VSException $e) {
                 $errors[] = $e->message();
             }
         }

         if (!empty($errors)) {
             VSAlert::setError($errors);
             VSRedirect::to(VSRequest::referrer());
         }
     }

     public function index() {
         $crontasks = $this->model->getAll();

         $this->view->make(array(
             'crontasks' => $crontasks
         ));
     }
}
