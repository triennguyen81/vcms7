<<<<<<< HEAD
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
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $searchKw   = VSSessionFlash::get('product_search_keyword');

        array_shift($listLabel); // remove root label

        if ($searchKw) {
            try {
                $list = $this->model->searchByTitle($searchKw);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $list = array();
            }
        } else {
            $list = $this->model->getAll();
        }
        //ddd($list);
        $paging = $this->model->getPagingElements();

        $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/index', array(
            'list'          => $list,
            'categories'    => $categories,
            'paging'        => $paging,
            'labels'        => $listLabel,
            'searchKeyword' => $searchKw,
            'listFiles'     => $this->modelFile->getRepresentative('product', array_keys($list)),
        ));
    }

    public function convert()
    {
        $listLabel     = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories    = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listOld       = $this->model->getAllOld();
        $listCateOld   = array();
        $listOldNotDel = array();

        array_shift($listLabel); // remove root label
        array_shift($categories); // remove root category

        foreach ($categories as $v) {
            $listCateOld[$v->getOld()] = $v->getId();
        }

        foreach ($listOld as $v) {
            if (empty($v['deleted_at'])) {
                $listOldNotDel[] = $v;
            }
        }

        // special:
        // 4: san pham noi bat - 8
        // 1: san pham khuyen mai - 5
        // 2: san pham moi nhat - 6
        // 3: san pham ban chay - 7
        ddd($listOldNotDel);
        foreach ($listOldNotDel as $v) {
            if ($v['id'] <= 33) {
                continue;
            }

            $fileName      = VSString::getLast($v['image']);
            $fileExt       = VSFile::getExtension($fileName);
            $sourceFileDir = VS_ROOT_PATH . str_replace('/', DS, substr($v['image'], 1));
            $dataFiles     = array(
                'files_name'          => VSFile::getName($fileName),
                'files_extension'     => $fileExt,
                'files_types_id'      => VSFileType::getInstance()->getIdByExt($fileExt),
                'files_size'          => filesize($sourceFileDir),
                'files_real_folder'   => date('Y-m-d'),
                'files_categories_id' => 33,
            );
            $filesDir = VS_UPLOAD_FILES_PATH . str_replace('-', DS, $dataFiles['files_real_folder']) . DS;

            // if file folders not exists then create it
            if (!is_dir($filesDir) || !file_exists($filesDir)) {
                mkdir($filesDir, 0777, true); // create files folders
            }

            $filesPath = $filesDir . $fileName;

            // if file name has exists then rename file name with timestamp suffix
            if (is_file($filesPath) && file_exists($filesPath)) {
                $dataFiles['files_name'] .= '-' . time();
                $fileName  = $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];
                $filesPath = $filesDir . $fileName;
            }

            if (copy($sourceFileDir, $filesPath)) {
                $fileId = $this->modelFile->add($dataFiles);
                if (!$fileId) {
                    @unlink($filesPath);
                    VSDebug::logError("Thêm file '$fileName' không thành công.");
                }
            } else {
                VSDebug::logError("Copy file '$fileName' không thành công.");
            }
            // ddd($sourceFileDir, $filesPath);
            $productSpecial = array(
                1 => 5,
                2 => 6,
                3 => 7,
                4 => 8,
            );
            $productManufacture = array(
                'Nhật Bản' => 11,
                'Đài Loan' => 12,
                'Hàn Quốc' => 13,
            );
            $productLabels = array();
            if ($productSpecial[$v['special']]) {
                $productLabels[] = $productSpecial[$v['special']];
            }
            if ($productManufacture[$v['special']]) {
                $productLabels[] = $productManufacture[$v['special']];
            }
            if ($v['stock_status'] == 'Còn hàng') {
                $productLabels[] = 9;
            }
            $data = array(
                'products_title'            => $v['title'],
                'products_code'             => $v['code'],
                'products_content'          => $v['content'],
                'products_slug'             => $v['slug'],
                'products_title_tag'        => $v['heading'],
                'products_meta_keyword'     => $v['keyword'],
                'products_meta_description' => $v['description'],
                'products_status'           => $v['status'],
                'products_order'            => $v['order'],
                'products_categories'       => array($listCateOld[$v['category_id']]),
                'products_labels'           => $productLabels,
            );

            $productId = $this->model->add($data);

            try {
                $this->modelFile->addData(array($fileId), 'product', $productId);
            } catch (VSException $e) {
                VSDebug::logError($e->message());
                VSDebug::logError($e->message() . '<br>' . sprintf('Thêm file hình vào sản phẩm #%d không thành công', $productId));
            }
        }

        echo 'Convert tat ca san pham thanh cong';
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
        $this->view->addGlobal('showFileResponsive', 1);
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
        $listFileIds = $this->request->post('hd_file_product_ids');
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
        $kw   = $this->request->get('kw');
        $data = array();

        try {
            $listProducts = $this->model->searchByTitle($kw, true);
        } catch (VSException $e) {
            $data['error'] = $e->message();
        }

        if (isset($listProducts['list']) && !empty($listProducts['list'])) {
            $listFiles = VSFile::getInstance()->getRepresentative('product', array_keys($listProducts['list']));

            foreach ($listProducts['list'] as $k => $v) {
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
        }

        echo json_encode($data);
    }

    public function postSearch()
    {
        $kw = $this->request->post('kw');

        VSSession::set('product_search_keyword', $kw);

        VSRedirect::to(VSRequest::vs(0) . '/searching');
    }

    public function searching()
    {
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $searchKw   = VSSession::get('product_search_keyword');

        array_shift($listLabel); // remove root label

        try {
            $data = $this->model->searchByTitle($searchKw);

            if ($data['total']) {
                $this->setMessage(sprintf($this->lang->t('product_search_success', 'Tìm được %d sản phẩm.'), $data['total']));
            } else {
                $this->setMessage($this->lang->t('product_find_not_found', 'Không có sản phẩm nào phù hợp với yêu cầu tìm kiếm.'));
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $paging = $this->model->getPagingElements();

        $this->view->renderWithFile('Product/index', array(
            'list'          => $data['list'],
            'categories'    => $categories,
            'paging'        => $paging,
            'labels'        => $listLabel,
            'searchKeyword' => $searchKw,
            'listFiles'     => $this->modelFile->getRepresentative('product', array_keys($data['list'])),
        ));
    }
}
=======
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
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $searchKw   = VSSessionFlash::get('product_search_keyword');

        array_shift($listLabel); // remove root label

        if ($searchKw) {
            try {
                $list = $this->model->searchByTitle($searchKw);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $list = array();
            }
        } else {
            $list = $this->model->getAll();
        }

        $paging = $this->model->getPagingElements();

        $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/index', array(
            'list'          => $list,
            'categories'    => $categories,
            'paging'        => $paging,
            'labels'        => $listLabel,
            'searchKeyword' => $searchKw,
            'listFiles'     => $this->modelFile->getRepresentative('product', array_keys($list)),
        ));
    }

    public function convert()
    {
        $listLabel     = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories    = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $listOld       = $this->model->getAllOld();
        $listCateOld   = array();
        $listOldNotDel = array();

        array_shift($listLabel); // remove root label
        array_shift($categories); // remove root category

        foreach ($categories as $v) {
            $listCateOld[$v->getOld()] = $v->getId();
        }

        foreach ($listOld as $v) {
            if (empty($v['deleted_at'])) {
                $listOldNotDel[] = $v;
            }
        }

        // special:
        // 4: san pham noi bat - 8
        // 1: san pham khuyen mai - 5
        // 2: san pham moi nhat - 6
        // 3: san pham ban chay - 7
        ddd($listOldNotDel);
        foreach ($listOldNotDel as $v) {
            if ($v['id'] <= 33) {
                continue;
            }

            $fileName      = VSString::getLast($v['image']);
            $fileExt       = VSFile::getExtension($fileName);
            $sourceFileDir = VS_ROOT_PATH . str_replace('/', DS, substr($v['image'], 1));
            $dataFiles     = array(
                'files_name'          => VSFile::getName($fileName),
                'files_extension'     => $fileExt,
                'files_types_id'      => VSFileType::getInstance()->getIdByExt($fileExt),
                'files_size'          => filesize($sourceFileDir),
                'files_real_folder'   => date('Y-m-d'),
                'files_categories_id' => 33,
            );
            $filesDir = VS_UPLOAD_FILES_PATH . str_replace('-', DS, $dataFiles['files_real_folder']) . DS;

            // if file folders not exists then create it
            if (!is_dir($filesDir) || !file_exists($filesDir)) {
                mkdir($filesDir, 0777, true); // create files folders
            }

            $filesPath = $filesDir . $fileName;

            // if file name has exists then rename file name with timestamp suffix
            if (is_file($filesPath) && file_exists($filesPath)) {
                $dataFiles['files_name'] .= '-' . time();
                $fileName  = $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];
                $filesPath = $filesDir . $fileName;
            }

            if (copy($sourceFileDir, $filesPath)) {
                $fileId = $this->modelFile->add($dataFiles);
                if (!$fileId) {
                    @unlink($filesPath);
                    VSDebug::logError("Thêm file '$fileName' không thành công.");
                }
            } else {
                VSDebug::logError("Copy file '$fileName' không thành công.");
            }
            // ddd($sourceFileDir, $filesPath);
            $productSpecial = array(
                1 => 5,
                2 => 6,
                3 => 7,
                4 => 8,
            );
            $productManufacture = array(
                'Nhật Bản' => 11,
                'Đài Loan' => 12,
                'Hàn Quốc' => 13,
            );
            $productLabels = array();
            if ($productSpecial[$v['special']]) {
                $productLabels[] = $productSpecial[$v['special']];
            }
            if ($productManufacture[$v['special']]) {
                $productLabels[] = $productManufacture[$v['special']];
            }
            if ($v['stock_status'] == 'Còn hàng') {
                $productLabels[] = 9;
            }
            $data = array(
                'products_title'            => $v['title'],
                'products_code'             => $v['code'],
                'products_content'          => $v['content'],
                'products_slug'             => $v['slug'],
                'products_title_tag'        => $v['heading'],
                'products_meta_keyword'     => $v['keyword'],
                'products_meta_description' => $v['description'],
                'products_status'           => $v['status'],
                'products_order'            => $v['order'],
                'products_categories'       => array($listCateOld[$v['category_id']]),
                'products_labels'           => $productLabels,
            );

            $productId = $this->model->add($data);

            try {
                $this->modelFile->addData(array($fileId), 'product', $productId);
            } catch (VSException $e) {
                VSDebug::logError($e->message());
                VSDebug::logError($e->message() . '<br>' . sprintf('Thêm file hình vào sản phẩm #%d không thành công', $productId));
            }
        }

        echo 'Convert tat ca san pham thanh cong';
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
        $this->view->addGlobal('showFileResponsive', 1);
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
        $kw   = $this->request->get('kw');
        $data = array();

        try {
            $listProducts = $this->model->searchByTitle($kw, true);
        } catch (VSException $e) {
            $data['error'] = $e->message();
        }

        if (isset($listProducts['list']) && !empty($listProducts['list'])) {
            $listFiles = VSFile::getInstance()->getRepresentative('product', array_keys($listProducts['list']));

            foreach ($listProducts['list'] as $k => $v) {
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
        }

        echo json_encode($data);
    }

    public function postSearch()
    {
        $kw   = $this->request->post('kw');
        $cate = $this->request->post('cate');

        VSSession::set('product_search_keyword', $kw);
        VSSession::set('product_search_cate', $cate);

        VSRedirect::to(VSRequest::vs(0) . '/searching');
    }

    public function searching()
    {
        $listLabel  = $this->modelLabel->getModuleLabels($this->__labelKey);
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $searchKw   = VSSession::get('product_search_keyword');
        $searchCate = VSSession::get('product_search_cate');

        array_shift($listLabel); // remove root label

        try {
            $data = $this->model->searchByTitle($searchKw);

            if ($data['total']) {
                $this->setMessage(sprintf($this->lang->t('product_search_success', 'Tìm được %d sản phẩm.'), $data['total']));
            } else {
                $this->setMessage($this->lang->t('product_find_not_found', 'Không có sản phẩm nào phù hợp với yêu cầu tìm kiếm.'));
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $paging = $this->model->getPagingElements();

        $this->view->renderWithFile('Product/index', array(
            'list'          => $data['list'],
            'categories'    => $categories,
            'paging'        => $paging,
            'labels'        => $listLabel,
            'searchKeyword' => $searchKw,
            'listFiles'     => $this->modelFile->getRepresentative('product', array_keys($data['list'])),
        ));
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
