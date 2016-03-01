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
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
    }

    private function __uploadImage()
    {
        $imagePath = VSImageUpload::upload('articles_image', VS_UPLOAD_PATH . 'article' . DS . VSDatetime::getNowPath() . DS);
        return $imagePath;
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
            $levels     = $this->categoryModel->getLevels();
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
        $levels     = $this->categoryModel->getLevels();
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
            $item = $this->model->getItem($id);
            $this->model->remove($id);
            $msg = sprintf($this->lang->t('articles_delete_success', "Bài viết %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('article');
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
