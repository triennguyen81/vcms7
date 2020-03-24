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
        foreach($items as $key => $value){
            $object=$this->model->loadObjects($value->getObjectType(),$value->getObjectId());
            $review[$key]['item']=$value;
            $review[$key]['object']=$object;
        }
        //ddd($review);
        //ddd($review);
        $this->view->render('Review/index', array(
            'reviews'          => $review,           
        ));
     }
     public function detail()
     {
        $id = $this->request->vs(2);
        $item = $this->model->getItem($id);
        $items = $this->model->getAll();
        foreach($items as $key => $value){
            $object=$this->model->loadObjects($value->getObjectType(),$value->getObjectId());
            $review[$key]['item']=$value;
            $review[$key]['object']=$object;
        }
        $this->view->render('Review/index', array(
            'item'          => $item,
            'view'          => true, 
            'reviews'          => $review,   
        ));
     }
 }
