<?php
/**
 * Class VSBannerBackendController
 */

class VSBannerBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
    }

    public function index()
    {
        $list       = $this->model->getAll();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $outputData = array(
            'list'                   => $list,
            'fileObjectType'         => VSVirtual::getInstance()->revertPath($this->request->vs(0)),
            'fileItemId'             => '',
            'settingGroup'           => $this->request->vs(0),
            'listFileRepresensative' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
            'listCategory'             => $categories,

        );
        $this->view->make($outputData);
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'banners_title' => 'required',
        ));
        $listFileIds = $this->request->post('hd_file_ids');
        $list        = $this->model->getAll();
        //$listCategory = $this->modelCategory->getModuleCategories($this);
        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list' => $list,
                // 'listCategory' => $listCategory,
            ));
            return;
        }

        try {
            $bannerId = $this->model->add($data);
            if ($bannerId) {
                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $bannerId);
            }
            $msg = $this->lang->t('banners_add_success', "Thêm Banners mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('Banner');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->model->getEntity($data),
                'list' => $list,
                //'listCategory' => $listCategory,
            ));
        }

    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getAll();
            $this->view->render('Banner/index', array(
                'list'           => $list,
                'data'           => $data,
                'fileObjectType' => VSVirtual::getInstance()->revertPath($this->request->vs(0)),
                'fileItemId'     => $id,
                'listFiles'      => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),
                'settingGroup'   => $this->request->vs(0),
                'edit'           => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('Banner');
        }
    }
    public function postEdit()
    {
        $list = $this->model->getAll();
        $data = $this->validate->run($this->request->post(), array(
            'banners_title' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Banner/index', array(
                'data' => $this->model->getEntity($this->request->post()),
                'list' => $list,
                //'listCategory' => $listCategory,
                'edit' => true,
            ));
            return;
        }

        //$categoryIds = $this->request->post('banners_categories');

        // if (empty($categoryIds)) {

        //     $msg = $this->lang->t('categories_add_no_category', "Bạn chưa chọn danh mục nào");
        //      $this->setErrors($msg);
        //     $this->view->make(array(
        //         'data'       => $this->model->getEntity($this->request->post()),
        //         'list'       => $list,
        //         'listCategory' => $listCategory,
        //         'edit'       => true,
        //     ));
        //     return;
        // }

        $id    = $this->request->post('banners_id');
        $title = $this->request->post('banners_title');

        try {
            $listFileIds = $this->request->post('hd_file_ids');
            $this->model->edit($id, $data);
            if ($id) {
                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $id);
            }
            $msg = sprintf($this->lang->t('banners_edit_success', "Banner %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('Banner');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('banner/index', array(
                'data'   => $data,
                'list'   => $list,
                //'categories' => $categories,
                'paging' => $paging,
                'edit'   => true,
            ));
        }
    }
    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->model->getItem($id);
            $this->model->remove($id);
            $msg = sprintf($this->lang->t('banners_delete_success', "Banner %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('Banner');
    }
}
