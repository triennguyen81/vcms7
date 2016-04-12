<?php
/**
 * Class VSContactBackendController
 */

class VSContactBackendController extends VSControllerBackend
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

        $moduleUrl = VSRequest::vs(1) ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', "Quản lý thông tin liên hệ"), $moduleUrl);
    }

    public function view()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            $this->view->render('fcontact/index', array(
                'data'  => $data,
                'items' => $this->model->getAll(),
                'view'  => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('fcontact');
        }
    }
}
