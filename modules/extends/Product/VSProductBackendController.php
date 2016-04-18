<?php
/**
 * Class VSProductBackendController
 */

class VSProductBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__labelKey        = 'productproperties';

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
        $this->modelLabel    = VSModel::getInstance()->load('Label');

        $link = VSRequest::vs(0);
        if (VSRequest::vs(1) && VSRequest::vs(1) != 'index') {
            $link = '';
        }
        $this->view->addNav($this->lang->t('product_header', 'Quản lý Sản phẩm'), $link);
    }

    public function index()
    {
        $list      = $this->model->getAll();
        $paging    = $this->model->getPagingElements();
        $listLabel = $this->modelLabel->getModuleLabels($this->__labelKey);

        array_shift($listLabel); // remove root label

        $this->view->make(array(
            'list'       => $list,
            'categories' => $this->categoryModel->getModuleCategories($this->request->vs(0)),
            'paging'     => $paging,
            'labels'     => $listLabel,
        ));
    }

    public function postSearch()
    {
        $this->validate->filterRules(array(
            'search_title' => 'sanitize_string',
        ));
        $data = $this->validate->run($this->request->post(), array(
            'search_title' => 'required',
        ), false);

        $list       = $this->model->getAll();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $paging     = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
            ));
            return;
        }

        $title = $this->request->post('search_title');

        try {
            $list   = $this->model->search($title);
            $paging = $this->model->getPagingElements();

            $this->view->render('product/index', array(
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('product');
        }
    }

    public function add()
    {
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);

        array_shift($listLabel); // remove root label

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        $this->view->renderWithFile('Product/form', array(
            'categories' => $categories,
            'labels'     => $listLabel,
        ));
    }

    public function postAdd()
    {
        $listFileIds = $this->request->post('hd_file_ids');
        $listLabel   = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories  = $this->categoryModel->getModuleCategories($this->request->vs(0));

        array_shift($listLabel); // remove root label

        $this->validate->filterRules(array(
            'products_title'            => 'sanitize_string',
            'products_code'             => 'sanitize_string',
            'products_intro'            => 'sanitize_string',
            'products_slug'             => 'sanitize_string',
            'products_title_tag'        => 'sanitize_string',
            'products_meta_keyword'     => 'sanitize_string',
            'products_meta_description' => 'sanitize_string',
            'products_price'            => 'sanitize_numbers',
            'products_discount_price'   => 'sanitize_numbers',
            'products_status'           => 'sanitize_numbers',
        ));

        $data = $this->validate->run($this->request->post(), array(
            'products_title' => 'required',
            'products_slug'  => 'required',
        ), false);

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Product/form', array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
            ));
            return;
        }

        $categoryIds = $this->request->post('products_categories');
        if (empty($categoryIds)) {
            $msg = $this->lang->t('products_add_no_category', "Bạn chưa chọn danh mục nào");
            $this->setErrors($msg);
            $this->view->render('Product/form', array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
            ));
            return;
        }

        try {
            $data['products_categories'] = $categoryIds;
            $this->model->add($data);
            $msg = $this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('product');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'       => $this->model->getEntity($data),
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data       = $this->model->getItem($id);
            $list       = $this->model->getAll();
            $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
            $paging     = $this->model->getPagingElements();

            $this->view->render('product/index', array(
                'list'       => $list,
                'data'       => $data,
                'categories' => $categories,
                'paging'     => $paging,
                'edit'       => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('product');
        }
    }

    public function postEdit()
    {
        $list       = $this->model->getAll();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $paging     = $this->model->getPagingElements();

        $data = $this->validate->run($this->request->post(), array(
            'products_title' => 'required',
            'products_slug'  => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('product/index', array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
                'edit'       => true,
            ));
            return;
        }

        $categoryIds = $this->request->post('products_categories');
        if (empty($categoryIds)) {
            $msg = $this->lang->t('categories_add_no_category', "Bạn chưa chọn danh mục nào");
            $this->setErrors($msg);
            $this->view->make(array(
                'data'       => $this->model->getEntity($this->request->post()),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
                'edit'       => true,
            ));
            return;
        }

        $id    = $this->request->post('products_id');
        $title = $this->request->post('products_title');

        try {
            $data['products_categories'] = $categoryIds;
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('products_edit_success', "Sản phẩm %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('product');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('product/index', array(
                'data'       => $data,
                'list'       => $list,
                'categories' => $categories,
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
            $msg = sprintf($this->lang->t('products_delete_success', "Sản phẩm %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('product');
    }
}
