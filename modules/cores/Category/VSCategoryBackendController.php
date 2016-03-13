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
    }

    public function index()
    {
        $list = $this->model->getAll();

        $this->view->make(array(
            'list'    => $list
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'categories_title'         => 'required',
            'categories_slug'          => 'required',
            'categories_parent_id'     => 'required',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->getEntity($this->request->post());
            $this->view->make(array(
                'data' => $item,
                'list' => $list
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
                'list' => $list
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data         = $this->model->getItem($id);
            $list         = $this->model->getAll();

            $this->view->render('category/index', array(
                'list'         => $list,
                'data'         => $data,
                'edit'         => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('category');
        }
    }

    public function postEdit()
    {
        $list   = $this->model->getAll();

        $data   = $this->validate->run($this->request->post(), array(
            'categories_title'         => 'required',
            'categories_slug'          => 'required',
            'categories_parent_id'     => 'required',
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
            $this->model->edit($id, $data);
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
}
