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
        /*global $vsSettingModel;
    $vsSettingModel->set('MAX_UPLOAD_IMG', 10);
    s($vsSettingModel->get('MAX_UPLOAD_IMG'));*/
    }
}
