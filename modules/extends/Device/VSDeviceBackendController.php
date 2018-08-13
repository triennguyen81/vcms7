<?php
/**
 * Class VSDeviceBackendController
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 */

class VSDeviceBackendController extends VSControllerBackend
{
    private static $__instance = null;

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
        $this->model = VSModel::getInstance()->load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý thông tin đăng ký thiết bị'), $link);
    }

    public function index()
    {
        // Get all items for index listing
        $items = $this->model->getAll();

        $this->view->make(array(
            'items' => $items,
        ));
    }

}
