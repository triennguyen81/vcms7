<?php
/**
 * Class VSVirtualBackendController
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSVirtualBackendController extends VSControllerBackend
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

    /**
     * PHP class constructor
     */
    public function __construct()
    {
        // Calling construct processing of parent
        parent::__construct();
        // Loading module's model
        $this->model = VSModel::load($this);
        // Get request module, in VCMS request module is first path of vs path
        $requestModule = $this->request->vs(0);

        if ($requestModule != 'virtual') {
            $this->__loadModule();
        } else {
            $this->view->addNav($this->lang->t('virtual_nav', 'Module ảo'), 'virtual');
        }
    }

    public function delete()
    {
        // Checking if request module is existed
        $module = $this->_checkRequestId();

        try {
            $this->model->start();
            // Migrating content to main module
            $modelModule = VSModel::load($module->getParentClass());
            if(VSSystem::hasMethod($modelModule, 'migrateAll')) {
                $resultMigrate = $modelModule->migrateAll($module->getClass(), $module->getParentClass());
                if($resultMigrate > 0) {
                    VSAlert::setInfo(VSString::format(
                        '<b>%d</b> bộ nội dung của module <b>%s</b> đã được chuyển về module gốc <b>%s</b>',
                        $resultMigrate, $module->getClass(), $module->getParentClass()
                    ));
                }
            }
            else {
                VSAlert::setWarning(VSString::format(
                    'Module <b>%s</b> chưa được thiết lập chức năng để chuyển nội dung về module gốc. Cần xem cơ sở dữ liệu nếu bạn muốn cập nhật lại cho các nội dung này.',
                    $module->getParentClass()
                ));
            }

            // Remove paths
            $modelPath = VSModel::load('Path');
            $resultPath = $modelPath->removeByRealBeginWith($module->getClass().'/');
            if($resultPath > 0) {
                VSAlert::setInfo(VSString::format(
                    '<b>%d</b> đường dẫn liên quan đến module <b>%s</b> đã được xóa. Các nội dung di chuyển cần được thiết lập lại đường dẫn.',
                    $resultPath, $module->getClass()
                ));
            }

            // Delete category
            $modelCategory = VSModel::load('Category');
            $rootCategories  = $modelCategory->getByKey($module->getClass(), false);
            foreach($rootCategories as $rootCategory) {
                $modelCategory->deleteBranch($rootCategory);
            }

            // Deleting Admin menu
            $modelAdminMenu = VSModel::load('Adminmenu');
            $menus           = $modelAdminMenu->getByPath($module->getClass());
            foreach($menus as $menu) {
                $modelAdminMenu->remove($menu->getId());
            }

            $this->model->remove($module->getId());
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('virtual_module_delete_success', 'Module <b>%s #%d (%s)</b> được xóa thành công'),
                $module->getName(), $module->getId(), $module->getClass()
            ));
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to('virtual');
    }

    /**
     * Process the virtual module importing.
     */
    public function postImport()
    {
        // Getting submit data
        $file = $this->request->files('import_file');

        try {
            $xml     = VSXML::read($file['tmp_name']);
            $modules = $xml->data->virtual;

            foreach ($modules as $module) {
                $class = $module->class->__toString();
                // Ignore importing if virtual module is already existed
                if ($this->model->hasModule($class)) {
                    continue;
                }
                // Importing data
                $data = array(
                    'name'         => $module->name->__toString(),
                    'class'        => $class,
                    'intro'        => $module->intro->__toString(),
                    'parent_class' => $module->parentClass->__toString(),
                    'status'       => $module->status->__toString(),
                );
                $this->model->add($data);
            }

            $msg = $this->lang->t('virtual_import_success', 'Dữ liệu module ảo được cập nhật thành công!');
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('virtual');
    }

    /**
     * Export all virtual module data to xml file.
     */
    public function export()
    {
        try {
            // Initialize xml document
            $xml = VSXML::create();
            $xml->addDocumment('Virtual module data');
            $xml->addImportAction('virtual/import', 'Import Virtual module');
            $xml->addModule($this);

            // Getting list of modules
            $modules = $this->model->getAll(true);
            foreach ($modules as $key => $item) {
                $xml->addVSEntity($item);
            }
            // Just for testing xml document structure & data
            // $xml->output();
            $filename = 'virtuals' . date('.Y-m-d.His', time());
            $xml->download($filename);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('virtual');
        }
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('virtual');
            return;
        }

        $list         = $this->model->getAll();
        $aliasModules = VSModule::getAlias();

        $data = $this->validate->run($this->request->post(), array(
            'name'         => 'required',
            'class'        => 'required',
            'parent_class' => 'required',
        ));

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('virtual/index', array(
                'data'    => $this->model->parseEntity($this->request->post()),
                'list'    => $list,
                'edit'    => true,
                'modules' => $aliasModules,
            ));
            return;
        }

        $id = $this->request->post('id');

        try {
            $item = $this->model->getItem($id);
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('virtual_edit_success', 'Module ảo %s (#%d) được cập nhật thành công'),
                $item->getName(), $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('virtual');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('virtual/index', array(
                'data'    => $this->model->parseEntity($data),
                'list'    => $list,
                'edit'    => true,
                'modules' => $aliasModules,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('virtual_nav_edit', 'Chỉnh sửa'));
        $id = $this->request->vs(2);

        try {
            $item         = $this->model->getItem($id);
            $list         = $this->model->getAll();
            $aliasModules = VSModule::getAlias();
            $this->view->render('virtual/index', array(
                'list'    => $list,
                'data'    => $item,
                'edit'    => true,
                'modules' => $aliasModules,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('virtual');
        }
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'name'         => 'required',
            'class'        => 'required',
            'parent_class' => 'required',
        ));

        $aliasModules = VSModule::getAlias();
        $list         = $this->model->getAll();

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->make(array(
                'data'    => $this->model->parseEntity($this->request->post()),
                'modules' => $aliasModules,
                'list'    => $list,
            ));
            return;
        }

        try {
            $this->model->add($data);
            $msg = $this->lang->t('virtual_add_success', 'Thêm module ảo thành công!');
            VSAlert::setSuccess($msg);
            VSRedirect::to('virtual');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->make(array(
                'data'    => $this->model->parseEntity($data),
                'modules' => $aliasModules,
                'list'    => $list,
            ));
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('virtual_nav_index', 'Danh sách'), 'virtual/index');

        $aliasModules = VSModule::getAlias();
        $list         = $this->model->getAll();
        $this->view->make(array(
            'modules' => $aliasModules,
            'list'    => $list,
        ));
    }

    /**
     * Get controller name by module name.
     * @param  string $moduleName - Module name to get its controller.
     * @return string - Controller name.
     */
    private function __getController($moduleName = '')
    {
        return VS . ucfirst($moduleName) . 'BackendController';
    }

    /**
     * Load real module running as virtual
     */
    private function __loadModule()
    {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $virtualModule = $this->model->getByClass($requestModule);

        // Including it
        // $modulePath      = VSModule::getPath($virtualModule->getParentClass());
        $controllerClass = $this->__getController($virtualModule->getParentClass());
        // require_once $modulePath . $controllerClass . PHP_EXT;

        $actionName = VSRequest::getInstance()->getActionName();
        $actionName = $actionName ? $actionName : 'index';
        VSController::getInstance()->load($controllerClass, $actionName);
        exit();
    }
}
