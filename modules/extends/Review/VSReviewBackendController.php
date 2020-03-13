<?php
/**
 * Class VSReviewBackendController
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Review 1.0
 */

 class VSReviewBackendController extends VSControllerBackend
 {
     private static $__instance = null;
     public $model;

     /**
      * GetInstance
      * @return $__instance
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

         $this->model = VSModel::load($this);
     }
     public function index()
     {
        $items = $this->model->getAll();
        ddd($items);
        $this->view->render('Review/index', array(
            'items'          => $items,           
        ));
     }
 }
