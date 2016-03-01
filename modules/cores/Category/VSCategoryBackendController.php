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
        $this->model       = VSModel::getInstance()->load($this);
        $this->dataModel   = VSModel::getInstance()->load($this, "VSCategoryDataModel");
        $this->moduleModel = VSModel::getInstance()->load("VSModuleModel");
    }

    public function index()
    {
        $list    = $this->model->getTree();
        $levels  = $this->model->getLevels();
        $modules = $this->moduleModel->getAll();

        $this->view->make(array(
            'list'    => $list,
            'levels'  => $levels,
            'modules' => $modules,
        ));
    }

    private function __uploadImage()
    {
        $imagePath = VSImageUpload::upload('category_data_image', VS_UPLOAD_PATH . 'category' . DS . VSDatetime::getNowPath() . DS);
        return $imagePath;
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'categories_title'         => 'required',
            'categories_slug'          => 'required',
            'categories_parent_id'     => 'required',
            'categories_modules_class' => 'required',
        ));

        $list = $this->model->getTree();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list' => $list,
            ));
            return;
        }

        try {
            $id                          = $this->model->insertCategory($data);
            $data['category_data_image'] = $this->__uploadImage();
            $this->dataModel->insertCategoryData($id, $data);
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
            $data         = $this->model->getItem($id);
            $categoryData = $this->dataModel->getCategoryData($id);
            $list         = $this->model->getTree();
            $levels       = $this->model->getLevels();
            $modules      = $this->moduleModel->getAll();

            $this->view->render('category/index', array(
                'list'         => $list,
                'levels'       => $levels,
                'modules'      => $modules,
                'data'         => $data,
                'categoryData' => $categoryData,
                'edit'         => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category');
        }
    }

    public function postEdit()
    {
        $list   = $this->model->getTree();
        $levels = $this->model->getLevels();
        $data   = $this->validate->run($this->request->post(), array(
            'categories_title'         => 'required',
            'categories_slug'          => 'required',
            'categories_parent_id'     => 'required',
            'categories_modules_class' => 'required',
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

        $id     = $this->request->post('categories_id');
        $title  = $this->request->post('categories_title');
        $dataId = $this->request->post('category_data_id');

        try {
            $this->model->updateCategory($id, $data);
            $data['category_data_image'] = $this->__uploadImage();
            if (empty($dataId)) {
                $this->dataModel->insertCategoryData($id, $data);
            } else {
                $this->dataModel->updateCategoryData($dataId, $data);
            }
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

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        return $this->model->updateField($id, $name, $value);
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->model->getCategory($id);
            $this->dataModel->deleteCategoryData($item->getId());
            $this->model->deleteCategory($id);
            $msg = sprintf($this->lang->t('categories_delete_success', "Danh mục %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('category');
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
        $id = $this->request->get('item_id');

        try {
            $this->model->setStatus($id, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function doSlug()
    {
        $slug = $this->request->get('slug');

        $newSlug = VSString::slugify($slug);

        echo $newSlug;
        exit;
    }
}
