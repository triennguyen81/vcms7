<?php
/**
 * Class VSCategoryBackendController
 */

class VSCategoryBackendController extends VSControllerBackend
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
        $this->model         = VSModel::getInstance()->load($this);
        $this->__dataSetting = VSSetting::s('category_data', 0);
    }

    private function __validateModule($moduleName = "")
    {
        // Check if module is installed
        $moduleModel = VSModel::getInstance()->load('VSModuleModel');
        if ($moduleModel->checkInstall($moduleName) === false) {
            $msg = sprintf(
                $this->lang->t('category_module_not_install', "Module %s chưa được cài đặt để quản lý danh mục"),
                ucfirst($moduleName));
            $this->setErrors($msg);
            VSRedirect::to('admin');
        }

        $this->__dataSetting = VSSetting::s($moduleName . '_category_data', 0);
    }

    public function module()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);
        $list = $this->model->getModuleCategories($moduleName);
        $this->view->render('Category/category', array(
            'list'   => $list,
            'module' => $moduleName,
            'datasetting' => $this->__dataSetting
        ));
    }

    public function postModule()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        $list = $this->model->getModuleCategories($moduleName);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->getEntity($this->request->post());
            $this->view->render('Category/category', array(
                'data'   => $item,
                'list'   => $list,
                'module' => $moduleName,
            ));
            return;
        }

        try {
            $id  = $this->model->add($data);
            $msg = $this->lang->t('categories_add_success', "Thêm Danh mục mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('category/module/' . $moduleName);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Category/category', array(
                'data'   => $this->model->getEntity($data),
                'list'   => $list,
                'module' => $moduleName,
            ));
        }
    }

    public function moduleEdit()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $id = $this->request->vs(3);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getModuleCategories($moduleName);
            $this->view->render('Category/category', array(
                'list'   => $list,
                'data'   => $data,
                'module' => $moduleName,
                'edit'   => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category/module/' . $moduleName);
        }
    }

    public function postModuleEdit()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);

        $list = $this->model->getModuleCategories($moduleName);

        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Category/category', array(
                'data'   => $this->model->getEntity($this->request->post()),
                'list'   => $list,
                'edit'   => true,
                'module' => $moduleName,
            ));
            return;
        }

        $id    = $data['categories_id'];
        $title = $data['categories_title'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('categories_edit_success', "Danh mục %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('category/module/' . $moduleName);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Category/category', array(
                'data'   => $data,
                'list'   => $list,
                'edit'   => true,
                'module' => $moduleName,
            ));
        }
    }

    public function moduleDelete()
    {
        $moduleName = $this->request->vs(2);
        $this->__validateModule($moduleName);
        $id = $this->request->vs(3);

        try {
            $item  = $this->model->getItem($id);
            $title = $this->lang->t('global_object', "Đối tượng");
            if (method_exists($item, 'getTitle')) {
                $title = $item->getTitle();
            }
            if (method_exists($item, 'getName')) {
                $title = $item->getName();
            }

            $this->model->remove($id);
            $msg = sprintf($this->lang->t('categories_delete_success', "Danh mục %s (#%d) được cập nhật thành công!"),
                $title, $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('category/module/' . $moduleName);
    }

    public function index()
    {
        $list = $this->model->getAll();

        $this->view->make(array(
            'list'        => $list,
            'dataSetting' => $this->__dataSetting,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->getEntity($this->request->post());
            $this->view->make(array(
                'data' => $item,
                'list' => $list,
            ));
            return;
        }

        try {
            $id  = $this->model->add($data);
            $msg = $this->lang->t('categories_add_success', "Thêm Danh mục mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('category');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->model->getEntity($data),
                'list' => $list,
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getAll();

            $this->view->render('category/index', array(
                'list'        => $list,
                'dataSetting' => $this->__dataSetting,
                'data'        => $data,
                'edit'        => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category');
        }
    }

    public function postEdit()
    {
        $list = $this->model->getAll();

        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('category/index', array(
                'data' => $this->model->getEntity($this->request->post()),
                'list' => $list,
                'edit' => true,
            ));
            return;
        }

        $id    = $data['categories_id'];
        $title = $data['categories_title'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('categories_edit_success', "Danh mục %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('category');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('category/index', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }

    public function menuItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Category/itemhtml', array('item' => $item));
        } catch (VSException $e) {

        }
    }

    public function editItem()
    {
        $id = $this->request->get('item_id');
        try {
            $item = $this->model->getItem($id);
            $this->view->render('Category/itemform', array('item' => $item));
        } catch (VSException $e) {

        }
    }

    public function postEditItem()
    {
        try {
            $id    = $this->request->post('item_id');
            $value = $this->request->post('item_title');
            if (empty($value)) {
                throw new VSException("Tiêu đề Danh mục không được rỗng", 'categories_edit_title_empty');
            }

            $result = $this->model->updateField($id, 'categories_title', $value);
            $item   = $this->model->getItem($id);
            $this->view->render('Category/itemhtml', array('item' => $item));
        } catch (VSException $e) {
            echo 'false';
        }
    }

    public function postMove()
    {
        $data = $this->request->post();
        try {
            $this->model->move($data['item_id'], $data['parent_id'], $data['order']);
        } catch (VSException $e) {
            echo $e->message();
        }
    }

}
