<?php
/**
 * Class VSVirtualBackendController
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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
        $this->model   = VSModel::getInstance()->load($this);
        // Get request module, in VCMS request module is first path of vs path
        $requestModule = $this->request->vs(0);

        if ($requestModule != 'virtual') {
            $this->__loadModule();
        } else {
            $this->view->addNav($this->lang->t('virtual_nav', "Module ảo"), 'virtual');
        }
    }

    /**
     * Process the virtual module importing.
     */
    public function postImport()
    {
        // Getting submit data
        $file         = $this->request->files('import_file');

        try {
            $xml         = VSXML::read($file['tmp_name']);
            $modules  = $xml->data->virtual;

            foreach($modules as $module) {
                $class = $module->class->__toString();
                // Ignore importing if virtual module is already existed
                if($this->model->hasModule($class)) {
                    continue;
                }
                // Importing data
                $data = array(
                    'virtuals_name' => $module->name->__toString(),
                    'virtuals_class' => $class,
                    'virtuals_intro' => $module->intro->__toString(),
                    'virtuals_parent_class' => $module->parentClass->__toString(),
                    'virtuals_status' => $module->status->__toString()
                );
                $this->model->add($data);
            }

            $msg = $this->lang->t('virtual_import_success', "Dữ liệu module ảo được cập nhật thành công!");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('virtual');
    }

    /**
     * Export all virtual module data to xml file.
     */
    public function export() {
        try {
            // Initialize xml document
            $xml = VSXML::create();
            $xml->addDocumment("Virtual module data");
            $xml->addImportAction("virtual/import", "Import Virtual module");
            $xml->addModule($this);

            // Getting list of modules
            $modules = $this->model->getAll(true);
            foreach ($modules as $key => $item) {
                $xml->addVSEntity($item);
            }
            // Just for testing xml document structure & data
            // $xml->output();
            $filename = "virtuals".date(".Y-m-d.His", time());
            $xml->download($filename);
        } catch (VSException $e) {
            $this->setErrors($e->message());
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
        $paging       = $this->model->getPagingElements();
        $aliasModules = VSModule::getAlias();

        $data = $this->validate->run($this->request->post(), array(
            'virtuals_name'         => 'required',
            'virtuals_class'        => 'required',
            'virtuals_parent_class' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('virtual/index', array(
                'data'    => $this->model->parseEntity($this->request->post()),
                'list'    => $list,
                'edit'    => true,
                'paging'  => $paging,
                'modules' => $aliasModules,
            ));
            return;
        }

        $id = $this->request->post('virtuals_id');

        try {
            $item = $this->model->getItem($id);
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('virtual_edit_success', "Module ảo %s (#%d) được cập nhật thành công"),
                $item->getName(), $id);
            $this->setMessage($msg);
            VSRedirect::to('virtual');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('virtual/index', array(
                'data'    => $this->model->parseEntity($data),
                'list'    => $list,
                'edit'    => true,
                'paging'  => $paging,
                'modules' => $aliasModules,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('virtual_nav_edit', "Chỉnh sửa"));
        $id = $this->request->vs(2);

        try {
            $item         = $this->model->getItem($id);
            $list         = $this->model->getAll();
            $paging       = $this->model->getPagingElements();
            $aliasModules = VSModule::getAlias();
            $this->view->render('virtual/index', array(
                'list'    => $list,
                'data'    => $item,
                'edit'    => true,
                'paging'  => $paging,
                'modules' => $aliasModules,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('virtual');
        }
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'virtuals_name'         => 'required',
            'virtuals_class'        => 'required',
            'virtuals_parent_class' => 'required',
        ));

        $aliasModules = VSModule::getAlias();
        $list         = $this->model->getAll();
        $paging       = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'    => $this->model->parseEntity($this->request->post()),
                'modules' => $aliasModules,
                'list'    => $list,
                'paging'  => $paging,
            ));
            return;
        }

        try {
            $this->model->add($data);
            $msg = $this->lang->t('virtual_add_success', "Thêm module ảo thành công!");
            $this->setMessage($msg);
            VSRedirect::to('virtual');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'    => $this->model->parseEntity($data),
                'modules' => $aliasModules,
                'list'    => $list,
                'paging'  => $paging,
            ));
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('virtual_nav_index', "Danh sách"), 'virtual/index');

        $aliasModules = VSModule::getAlias();
        $list         = $this->model->getAll();
        $paging       = $this->model->getPagingElements();
        $this->view->make(array(
            'modules' => $aliasModules,
            'list'    => $list,
            'paging'  => $paging,
        ));
    }

    private function __getVirtualClass($moduleName = "")
    {
        return VS . ucfirst($moduleName) . "BackendController";
    }

    /**
     * Load real module running as virtual
     */
    private function __loadModule()
    {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $realModule    = $this->model->getModule($requestModule);

        // Including it
        $modulePath   = VSModule::getPath($realModule->getClass());
        $virtualClass = $this->__getVirtualClass($realModule->getClass());
        require_once $modulePath . $virtualClass . PHP_EXT;
        // ddd($requestModule, $realModule, $modulePath, $virtualClass);
        $virtual    = new $virtualClass;
        $actionName = VSRequest::getInstance()->getActionName();
        $actionName = $actionName ? $actionName : 'index';
        $virtual->$actionName();
        exit();
    }
}
