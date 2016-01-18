<?php
/**
 * Class VSSettingBackendController
 */

class VSSettingBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this, 'VSSettingModel', 'init');
    }

    public function index()
    {
        $data = $this->model->get(array('settings_id', 'settings_key', 'settings_value', 'settings_description'));
        // ddd($data);
        $this->view->make();
    }
}
