<?php
/**
 * Class VSArticleBackendController
 */

class VSArticleBackendController extends VSControllerBackend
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
        $this->categoryModel = VSModel::getInstance()->load($this, "VSArticleCategoryModel");
        $this->dataModel     = VSModel::getInstance()->load($this, "VSCategoryDataModel");
        $this->moduleModel   = VSModel::getInstance()->load("VSModuleModel");
    }

    public function category()
    {
        $list   = $this->categoryModel->getTree();
        $levels = $this->categoryModel->getLevels();

        $this->view->make(array(
            'list'   => $list,
            'levels' => $levels,
        ));
    }

    private function __uploadImage()
    {
        $imagePath = VSImageUpload::upload('category_data_image', VS_UPLOAD_PATH . 'category' . DS . VSDatetime::getNowPath() . DS);
        return $imagePath;
    }

    public function postCategory()
    {
        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        $list = $this->categoryModel->getTree();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->categoryModel->getEntity($this->request->post()),
                'list' => $list,
            ));
            return;
        }

        try {
            $id                          = $this->categoryModel->insertCategory($data);
            $data['category_data_image'] = $this->__uploadImage();
            $this->dataModel->insertCategoryData($id, $data);
            $msg = $this->lang->t('categories_add_success', "Thêm Danh mục mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('article/category');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->categoryModel->getEntity($data),
                'list' => $list,
            ));
        }
    }

    public function editCategory()
    {
        $id = $this->request->vs(2);

        try {
            $data         = $this->categoryModel->getItem($id);
            $categoryData = $this->dataModel->getCategoryData($id);
            $list         = $this->categoryModel->getTree();
            $levels       = $this->categoryModel->getLevels();
            $modules      = $this->moduleModel->getAll();

            $this->view->render('article/category', array(
                'list'         => $list,
                'levels'       => $levels,
                'modules'      => $modules,
                'data'         => $data,
                'categoryData' => $categoryData,
                'edit'         => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('article/category');
        }
    }

    public function postEditCategory()
    {
        $list   = $this->categoryModel->getTree();
        $levels = $this->categoryModel->getLevels();

        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_slug'      => 'required',
            'categories_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('article/category', array(
                'data' => $this->categoryModel->getEntity($this->request->post()),
                'list' => $list,
                'edit' => true,
            ));
            return;
        }

        $id     = $this->request->post('categories_id');
        $title  = $this->request->post('categories_title');
        $dataId = $this->request->post('category_data_id');

        try {
            $this->categoryModel->updateCategory($id, $data);
            $data['category_data_image'] = $this->__uploadImage();
            if (empty($dataId)) {
                $this->dataModel->insertCategoryData($id, $data);
            } else {
                $this->dataModel->updateCategoryData($dataId, $data);
            }
            $msg = sprintf($this->lang->t('categories_edit_success', "Danh mục %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('article/category');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('article/category', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }

    public function postUpdateFieldCategory()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $this->categoryModel->updateField($id, $name, $value);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function deleteCategory()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->categoryModel->getCategory($id);
            $this->dataModel->deleteCategoryData($item->getId());
            $this->categoryModel->deleteCategory($id);
            $msg = sprintf($this->lang->t('categories_delete_success', "Danh mục %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('article/category');
    }

    public function index()
    {
        $list       = $this->model->getAll();
        $paging     = $this->model->getPagingElements();
        $categories = $this->categoryModel->getTree();
        $levels     = $this->categoryModel->getLevels();

        $this->view->make(array(
            'list'       => $list,
            'paging'     => $paging,
            'categories' => $categories,
            'levels'     => $levels,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'articles_title' => 'required',
        ));

        $list       = $this->model->getAll();
        $paging     = $this->model->getPagingElements();
        $categories = $this->categoryModel->getTree();
        $levels     = $this->categoryModel->getLevels();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
                'levels'     => $levels,
            ));
            return;
        }

        try {
            $data['articles_image'] = $this->__uploadImage();
            $this->model->add($data);
            $msg = $this->lang->t('articles_add_success', "Thêm Bài viết mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('article');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'       => $this->model->getEntity($data),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
                'levels'     => $levels,
            ));
        }
    }

    public function postSearch()
    {
        $this->validate->filter_rules(array(
            'search_title' => 'sanitize_string',
        ));
        $data = $this->validate->run($this->request->post(), array(
            'search_title' => 'required',
        ), false);

        $list       = $this->model->getAll();
        $paging     = $this->model->getPagingElements();
        $categories = $this->categoryModel->getTree();
        $levels     = $this->categoryModel->getLevels();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
                'levels'     => $levels,
            ));
            return;
        }

        $title = $this->request->post('search_title');

        try {
            $list   = $this->model->searchArticle($title);
            $paging = $this->model->getPagingElements();

            $this->view->render('article/index', array(
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
                'levels'     => $levels,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('article');
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data       = $this->model->getItem($id);
            $list       = $this->model->getAll();
            $categories = $this->categoryModel->getTree();
            $levels     = $this->categoryModel->getLevels(3);
            $paging     = $this->model->getPagingElements();

            $this->view->render('article/index', array(
                'list'       => $list,
                'categories' => $categories,
                'levels'     => $levels,
                'data'       => $data,
                'paging'     => $paging,
                'edit'       => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('article');
        }
    }

    public function postEdit()
    {
        $list       = $this->model->getAll();
        $categories = $this->categoryModel->getTree();
        $levels     = $this->categoryModel->getLevels(3);
        $paging     = $this->model->getPagingElements();

        $data = $this->validate->run($this->request->post(), array(
            'articles_title' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('article/index', array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'categories' => $categories,
                'levels'     => $levels,
                'paging'     => $paging,
                'edit'       => true,
            ));
            return;
        }

        $id    = $this->request->post('articles_id');
        $title = $this->request->post('articles_title');

        try {
            $data['articles_image'] = $this->__uploadImage();
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('articles_edit_success', "Bài viết %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('article');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('article/index', array(
                'data'       => $data,
                'list'       => $list,
                'categories' => $categories,
                'levels'     => $levels,
                'paging'     => $paging,
                'edit'       => true,
            ));
        }
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->model->getItem($id);
            $this->model->remove($id);
            $msg = sprintf($this->lang->t('articles_delete_success', "Bài viết %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('article');
    }
}
