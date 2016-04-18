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
            $productId                   = $this->model->add($data);

            $this->setMessage($this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!"));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
            ));
            return;
        }

        try {
            if ($productId) {
                VSFile::getInstance()->addData($listFileIds, 'product', $productId);
            }
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('products_add_file_image_error', 'Thêm file hình vào sản phẩm #%d không thành công'), $productId));
        }

        VSRedirect::to('product');
    }

    public function edit()
    {
        $id = intval($this->request->vs(2));

        try {
            $product = $this->model->getItem($id);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('products_edit_view_error', 'Không thể vào chế độ chỉnh sửa sản phẩm #%d'), $id));

            VSRedirect::to('product');
        }

        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);

        array_shift($listLabel); // remove root label

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        $this->view->renderWithFile('Product/form', array(
            'categories' => $categories,
            'labels'     => $listLabel,
            'product'    => $product,
        ));
    }

    public function postEdit()
    {
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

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
            $productId                   = $this->model->add($data);

            $this->setMessage($this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!"));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
            ));
            return;
        }

        try {
            if ($productId) {
                VSFile::getInstance()->addData($listFileIds, 'product', $productId);
            }
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('products_add_file_image_error', 'Thêm file hình vào sản phẩm #%d không thành công'), $productId));
        }

        VSRedirect::to('product');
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
