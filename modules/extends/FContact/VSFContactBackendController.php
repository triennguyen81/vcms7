<?php
/**
 * Class VSFContactBackendController
 */

class VSFContactBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this, 'VSFContactModel');
    }

    public function index() {
        $outputData = array(
             'items'        => $this->model->getAll(),
        );
        $this->view->make($outputData);
    }
    public function view() {
  
        $id = $this->request->vs(2);

        try {
            $data       = $this->model->getItem($id);
            
            $this->view->render('fcontact/index', array(
                'data'       => $data,
                'items'      => $this->model->getAll(),  
                'view'       => true,      
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('fcontact');
        }
    }
}
