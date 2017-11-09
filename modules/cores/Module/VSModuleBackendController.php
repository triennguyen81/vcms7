<?php
/**
 * Class VSModuleBackendController
 * @category Module
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSModuleBackendController extends VSControllerBackend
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

        $this->view->addNav($this->lang->t('module_nav', 'Quản lý module'), 'module');
    }

    public function clean()
    {
        $uninstalledModules = $this->model->getUninstalledModules();
        if(empty($uninstalledModules)) VSRedirect::to('module');

        $count       = 1;
        $maxPerCycle = 10;
        foreach ($uninstalledModules as $module) {
            if ($count > $maxPerCycle) {
                break;
            }

            if ($module->isCore()) {
                continue;
            }

            // Delete Module folder
            $modulePath = VS_EXTEND_PATH . $module->getClass();
            if (VSDir::exists($modulePath)) {
                VSDir::remove($modulePath);
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('module_clean_success', 'Module <b>%s (%s)</b> đã được xoá khỏi hệ thống!'),
                    $module->getTitle(), $module->getClass()
                ));
            }

            $adminThemePath = VS_ADMIN_THEME_PATH . $module->getClass();
            if (!VSDir::exists($adminThemePath)) {
                continue;
            }

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('module_theme_clean_success', 'Theme <b>%s (%s)</b> đã được xoá khỏi hệ thống!'),
                $module->getTitle(), $module->getClass()
            ));

            $count++;
        }

        $this->view->render('Module/clean');
    }

    public function uninstall()
    {
        $moduleId = $this->request->vs(2);

        try {
            $installer = $this->model->uninstall($moduleId);
            $msg       = $this->lang->t('module_uninstall_success', 'Module %s đã được gỡ bỏ thành công');
            $msg       = sprintf($msg, $installer->getTitle());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('module');
    }

    public function upgrade()
    {
        $moduleId = $this->request->vs(2);

        try {
            $module = $this->model->getItem($moduleId);
            $this->model->upgrade($moduleId);

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('module_upgrade_success', 'Module %s đã được nâng cấp thành công'),
                $module->getTitle()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('module');
    }

    public function doInstall()
    {
        $moduleClass = $this->request->vs(2);

        try {
            $installer = $this->model->install($moduleClass);
            $msg       = $this->lang->t('module_install_success', 'Module %s đã được cài đặt thành công');
            $msg       = sprintf($msg, $installer->getTitle());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('module/install');
    }

    public function install()
    {
        $this->view->addNav($this->lang->t('module_nav_install', 'Cài đặt'));
        $uninstalledModules = $this->model->getUninstalledModules();
        $this->view->make(array('umodules' => $uninstalledModules));
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('module');
            return;
        }

        $moduleId = $this->request->post('modules_id');

        // Get module item
        try {
            $moduleItem = $this->model->getItem($moduleId);
        } catch (VSException $e) {
            VSRedirect::to('module');
            return;
        }

        $moduleData                        = $moduleItem->getMappingData();
        $moduleData['modules_id']          = $moduleItem->getId();
        $moduleData['modules_title']       = $moduleItem->getTitle();
        $moduleData['modules_description'] = $moduleItem->getDescription();

        $postData = $this->validate->run($this->request->post(), array(
            'modules_title' => 'required',
        ));

        $moduleData = array_merge($moduleData, $this->request->post());

        if ($postData === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('module/index', array(
                'moduledata' => $moduleData,
                'modules'    => $modules,
                'edit'       => true,
            ));
            return;
        }

        try {
            $this->model->updateModule($moduleItem->getId(), $postData);
            $msg = sprintf($this->lang->t('module_edit_success', 'Module %s (#%d) được cập nhật thành công'),
                $moduleItem->getTitle(), $moduleItem->getId());
            VSAlert::setSuccess($msg);
            VSRedirect::to('module');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('module/index', array(
                'moduledata' => $moduleData,
                'modules'    => $modules,
                'edit'       => true,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('module_nav_edit', 'Chỉnh sửa module'));

        $moduleId = $this->request->vs(2);

        try {
            $modules                           = $this->model->getAll();
            $moduleItem                        = $this->model->getItem($moduleId);
            $moduleData                        = $moduleItem->getMappingData();
            $moduleData['modules_id']          = $moduleItem->getId();
            $moduleData['modules_title']       = $moduleItem->getTitle();
            $moduleData['modules_description'] = $moduleItem->getDescription();
            $this->view->render('module/index', array(
                'modules'    => $modules,
                'moduledata' => $moduleData,
                'edit'       => true,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('module');
        }
    }

    public function postIndex()
    {
        $moduleData = $this->validate->run($this->request->post(), array(
            'modules_title' => 'required',
            'modules_class' => 'required',
        ));

        $modules = $this->model->getAll();

        if ($moduleData === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->make(array(
                'moduledata' => $this->request->post(),
                'modules'    => $modules,
            ));
            return;
        }

        try {
            $this->model->createModule($moduleData);
            $msg = $this->lang->t('module_add_success', 'Thêm module mới thành công');
            VSAlert::setSuccess($msg);
            VSRedirect::to('module');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->make(array(
                'moduledata' => $moduleData,
                'modules'    => $modules,
            ));
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('language_nav_index', 'Danh sách module'));
        $modules = $this->model->getAll();
        $this->view->make(array('modules' => $modules));
    }

    private function __changeStatus($key = 'status', $status = false)
    {
        $moduleId = $this->request->vs(2);
        $modules  = $this->model->getAll();

        try {
            $module     = $this->model->getItem($moduleId);
            $moduleName = $module->getTitle();

            $action     = $status ? 'enable' : 'disable';
            $actionText = $status ? 'bật' : 'tắt';
            $forText    = ($key == 'status') ? '' : ' cho ' . $key;
            $field      = ($key == 'status') ? $key : 'is_' . $key;

            $this->model->updateStatus($field, $status, $moduleId);
            $msg = sprintf($this->lang->t('module_' . $action . '_' . $key . '_success', 'Module [%s] được %s%s thành công.'),
                $moduleName, $actionText, $forText);
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to('module');
    }

    public function disableAdmin()
    {
        $this->__changeStatus('admin');
    }

    public function enableAdmin()
    {
        $this->__changeStatus('admin', true);
    }

    public function enablePublic()
    {
        $this->__changeStatus('public', true);
    }

    public function disablePublic()
    {
        $this->__changeStatus('public');
    }

    public function enable()
    {
        $this->__changeStatus('status', true);
    }

    public function disable()
    {
        $this->__changeStatus();
    }
}
