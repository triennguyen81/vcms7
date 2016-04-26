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
        $this->modelFile     = VSFile::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('product_header', 'Quản lý Sản phẩm'), $link);
    }

    /**
     * Check edit id
     * @return VSProductEntity product entity of edit id
     */
    private function __checkEditId()
    {
        $id = intval($this->request->vs(2));

        if (empty($id)) {
            return false;
        }

        try {
            $product = $this->model->getItem($id);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $this->setErrors(sprintf($this->lang->t('products_edit_view_error', 'Không thể vào chế độ chỉnh sửa sản phẩm #%d'), $id));

            VSRedirect::to('product');
        }

        return $product;
    }

    public function index()
    {
        $list       = $this->model->getAll();
        $paging     = $this->model->getPagingElements();
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        array_shift($listLabel); // remove root label
        // array_shift($categories); // remove root category
        $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/index', array(
            'list'       => $list,
            'categories' => $categories,
            'paging'     => $paging,
            'labels'     => $listLabel,
            'listFiles'  => $this->modelFile->getRepresentative('product', array_keys($list)),
        ));
    }

    public function convert()
    {
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listOld    = $this->model->getAllOld();

        array_shift($listLabel); // remove root label
        array_shift($categories); // remove root category

        // special:
        // 4: san pham noi bat
        // 1: san pham khuyen mai
        // 2: san pham moi nhat
        // 3: san pham ban chay
        ddd($listOld);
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

    public function edit()
    {
        $product    = $this->__checkEditId();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);

        array_shift($listLabel); // remove root label

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        $this->view->renderWithFile('Product/form', array(
            'categories' => $categories,
            'labels'     => $listLabel,
            'product'    => $product,
            'listFiles'  => $this->modelFile->getDataByListIds('product', $product->getId()),
        ), $product->getId());
    }

    public function postSave()
    {
        $product     = $this->__checkEditId();
        $listFileIds = $this->request->post('hd_product_file_ids');
        $listFiles   = $this->modelFile->getByListIds($listFileIds);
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

        if ($product) {
            $this->view->addNav($this->lang->t('products_create_title', $product->getTitle()));
        } else {
            $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        }

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Product/form', array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
                'listFiles'  => $listFiles,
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
                'listFiles'  => $listFiles,
            ));
            return;
        }

        try {
            $data['products_categories'] = $categoryIds;
            $data['products_labels']     = $this->request->post('products_labels');

            if ($product) {
                $this->model->edit($product->getId(), $data);
            } else {
                $productId = $this->model->add($data);
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'labels'     => $listLabel,
                'listFiles'  => $listFiles,
            ));
            return;
        }

        if ($product) {
            $this->setMessage($this->lang->t('products_edit_success', "Sửa sản phẩm thành công!"));
        } else {
            $this->setMessage($this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!"));
        }

        if (!$product && $productId) {
            try {
                $this->modelFile->addData($listFileIds, 'product', $productId);
            } catch (VSException $e) {
                VSDebug::logError($e->message());

                $this->setErrors(sprintf($this->lang->t('products_add_file_image_error', 'Thêm file hình vào sản phẩm #%d không thành công'), $productId));
            }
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

    public function searchByTitle()
    {
        $kw           = $this->request->get('kw');
        $listProducts = $this->model->searchByTitle($kw);
        $listFiles    = VSFile::getInstance()->getRepresentative('product', array_keys($listProducts));
        $data         = array();

        foreach ($listProducts as $k => $v) {
            $tmp = array(
                'id'    => $v->getId(),
                'title' => $v->getTitle(),
            );

            if (isset($listFiles[$k])) {
                if ($listFiles[$k]->getImageUrl()) {
                    $tmp['image'] = $listFiles[$k]->getImageThumbUrl(60, 60);
                }
            }

            $data[] = $tmp;
        }

        echo json_encode($data);
    }
}
