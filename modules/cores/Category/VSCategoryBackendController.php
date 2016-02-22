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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function index()
    {
        $list   = $this->model->getTree();
        $levels = $this->model->getLevels();
        $this->view->make(array(
            'list'   => $list,
            'levels' => $levels,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_parent_id' => 'required',
        ));

        $list = $this->model->getTree();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->request->post(),
                'list' => $list,
            ));
            return;
        }

        try {
            $this->model->insertCategory($data);
            $msg = $this->lang->t('categories_add_success', "Thêm Danh mục mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('category');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $data,
                'list' => $list,
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $item                  = $this->model->getCategory($id);
            $data                  = $item->getMappingData();
            $data['categories_id'] = $item->getId();
            $list                  = $this->model->getTree();
            $levels                = $this->model->getLevels();

            $this->view->render('category/index', array(
                'list'   => $list,
                'levels' => $levels,
                'data'   => $data,
                'edit'   => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category');
        }
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('category');
            return;
        }

        $list   = $this->model->getTree();
        $levels = $this->model->getLevels();
        $data   = $this->validate->run($this->request->post(), array(
            'categories_title'     => 'required',
            'categories_parent_id' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('category/index', array(
                'data' => $this->request->post(),
                'list' => $list,
                'edit' => true,
            ));
            return;
        }

        $id    = $this->request->post('categories_id');
        $title = $this->request->post('categories_title');

        try {
            $this->model->updateCategory($id, $data);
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

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $title = $this->model->getCategory($id)->getTitle();
            $this->model->deleteMenu($id);
            $msg = sprintf($this->lang->t('categories_delete_success', "Danh mục %s (#%d) đã được xoá thành công!"), $title, $id);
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
        $id = $this->request->get('id');

        try {
            $this->model->setStatus($id, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

}
