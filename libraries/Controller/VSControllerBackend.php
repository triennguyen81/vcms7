<<<<<<< HEAD
<?php
/**
 * Class VSControllerBackend
 */

class VSControllerBackend extends VSController
{
    private static $__instance = null;
    public $admin;
    public $helper;

    /**
     * GetInstance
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
        $this->admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        $this->lang  = VSLanguageBackend::getInstance();

        $this->view = VSView::getInstance($this);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
        $this->view->addGlobal('ADMIN_THEME_URL', BASE_URL . 'themes/admin/');
        // Public theme url
        $publicTheme    = $this->setting->s('global_public_theme', 'public');
        $publicThemeUrl = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);

        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());
        $this->view->addGlobal('ADMIN', $this->admin);

        if (VSModule::checkInstall('Helper')) {
            $this->helper = VSModel::getInstance()->load('VSHelperModel');
            $this->view->addGlobal('HELPER', $this->helper);
        }

        // Load admin menu
        if (VSModule::checkInstall('Adminmenu')) {
            $adminMenus = VSModel::getInstance()->load('Adminmenu')->getAll(true, true);
            $this->view->addGlobal('MENU', $adminMenus);
        }
    }

    public function delete()
    {
        $itemId      = $this->request->vs(2);
        $callerClass = get_class($this);
        $moduleName  = strtolower(VSModule::parse($callerClass));

        try {
            $item  = $this->model->getItem($itemId);
            $title = $this->lang->t('global_object', "Đối tượng");
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $this->model->remove($itemId);
            $msg = sprintf($this->lang->t($moduleName . '_delete_success', "%s (#%d) đã được xoá thành công"),
                $title, $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to($moduleName);
    }

    public function postMultiUpdate($urlSuffix = '', $model = '')
    {
        $postData = $this->request->post();

        if (empty($model) || !($model instanceof VSModel)) {
            $model = $this->model;
        }

        if (isset($postData['action_multi_change_order'])) {
            if (isset($postData['hdId']) && !empty($postData['hdId'])) {
                foreach ($postData['hdId'] as $k => $v) {
                    $model->updateOrder(intval($v), intval($postData['chkOrder'][$k]));
                }

                $this->setMessage($this->lang->t('global_multi_change_order_success', "Cập nhập thứ tự thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_change_order_empty', "Không có đối tượng nào được chọn để cập nhật thứ tự."));
            }
        }

        if (isset($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                foreach ($postData['chkId'] as $k => $v) {
                    $model->delete($v);
                }

                $this->setMessage($this->lang->t('global_multi_delete_success', "Xóa các đối tượng đã chọn thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_delete_empty', "Không có đối tượng nào được chọn để xóa."));
            }
        }

        VSRedirect::to(VSRequest::vs(0) . $urlSuffix);
    }

    public function disable()
    {
        $this->__setStatus();
    }

    public function enable()
    {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0)
    {
        $itemId = $this->request->get('item_id');

        try {
            $this->model->setStatus($itemId, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function index()
    {
        $callerClass = get_class($this);
        $moduleName  = VSModule::parse($callerClass);

        $items = $this->model->getAll();
        $this->view->render($moduleName . "/index", array('items' => $items));
    }

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $this->model->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function doSlug()
    {
        $slug = $this->request->get('slug');

        $newSlug = VSPath::getInstance()->doSlug($slug);

        echo $newSlug;
        exit;
    }
}
=======
<?php
/**
 * Class VSControllerBackend
 */

class VSControllerBackend extends VSController
{
    private static $__instance = null;
    public $admin;
    public $helper;

    /**
     * GetInstance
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
        $this->admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        $this->lang  = VSLanguageBackend::getInstance();

        $this->view = VSView::getInstance($this);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
        $this->view->addGlobal('ADMIN_THEME_URL', BASE_URL . 'themes/admin/');
        // Public theme url
        $publicTheme    = $this->setting->s('global_public_theme', 'public');
        $publicThemeUrl = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);

        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());
        $this->view->addGlobal('ADMIN', $this->admin);

        if (VSModule::checkInstall('Helper')) {
            $this->helper = VSModel::getInstance()->load('VSHelperModel');
            $this->view->addGlobal('HELPER', $this->helper);
        }

        // Load admin menu
        if (VSModule::checkInstall('Adminmenu')) {
            $adminMenus = VSModel::getInstance()->load('Adminmenu')->getAll(true, true);
            $this->view->addGlobal('MENU', $adminMenus);
        }
    }

    public function delete()
    {
        $itemId      = $this->request->vs(2);
        $callerClass = get_class($this);
        $moduleName  = strtolower(VSModule::parse($callerClass));

        try {
            $item  = $this->model->getItem($itemId);
            $title = $this->lang->t('global_object', "Đối tượng");
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $this->model->remove($itemId);
            $msg = sprintf($this->lang->t($moduleName . '_delete_success', "%s (#%d) đã được xoá thành công"),
                $title, $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to($moduleName);
    }

    public function postMultiUpdate($urlSuffix = '', $model = '')
    {
        $postData = $this->request->post();

        if (empty($model) || !($model instanceof VSModel)) {
            $model = $this->model;
        }

        if (isset($postData['action_multi_change_order'])) {
            if (isset($postData['hdId']) && !empty($postData['hdId'])) {
                foreach ($postData['hdId'] as $k => $v) {
                    $model->updateOrder(intval($v), intval($postData['chkOrder'][$k]));
                }

                $this->setMessage($this->lang->t('global_multi_change_order_success', "Cập nhập thứ tự thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_change_order_empty', "Không có đối tượng nào được chọn để cập nhật thứ tự."));
            }
        }

        if (isset($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                foreach ($postData['chkId'] as $k => $v) {
                    $model->delete($v);
                }

                $this->setMessage($this->lang->t('global_multi_delete_success', "Xóa các đối tượng đã chọn thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_delete_empty', "Không có đối tượng nào được chọn để xóa."));
            }
        }

        VSRedirect::to(VSRequest::vs(0) . $urlSuffix);
    }

    public function disable()
    {
        $this->__setStatus();
    }

    public function enable()
    {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0)
    {
        $itemId = $this->request->get('item_id');

        try {
            $this->model->setStatus($itemId, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function index()
    {
        $callerClass = get_class($this);
        $moduleName  = VSModule::parse($callerClass);

        $items = $this->model->getAll();
        $this->view->render($moduleName . "/index", array('items' => $items));
    }

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $this->model->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function doSlug()
    {
        $slug = $this->request->get('slug');

        $newSlug = VSPath::getInstance()->doSlug($slug);

        echo $newSlug;
        exit;
    }

    public function __call($method, $args)
    {
        return $this->processCall($method, $args);
    }

    public function processCall($method, $args)
    {
        if (!method_exists($this, $method)) {
            echo $this->lang->t('admin_page_not_found', 'Không tìm thấy trang yêu cầu.');
            exit;
        }
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
