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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý banner'), $link);
    }

    public function index()
    {
        $list = $this->model->getAll();

        $outputData = array(
            'list'             => $list,
            'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
        );

        $this->view->renderWithFile('Banner/index', $outputData);
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'banners_title' => 'required',
        ));

        $listFileIds = $this->request->post('hd_file_banner_ids');
        $list        = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Banner/index', array(
                'data'             => $this->model->parseEntity($this->request->post()),
                'list'             => $list,
                'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
            ));

            return;
        }

        try {
            $bannerId = $this->model->add($data);
            if ($bannerId) {
                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $bannerId);
            }

            $msg = $this->lang->t('banner_add_success', "Thêm Banners mới thành công!");

            $this->setMessage($msg);

            VSRedirect::to('Banner');
        } catch (VSException $e) {
            $this->setErrors($e->message());

            $this->view->renderWithFile('Banner/index', array(
                'data'             => $this->model->parseEntity($data),
                'list'             => $list,
                'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getAll();

            $this->view->renderWithFile('Banner/index', array(
                'list'             => $list,
                'data'             => $data,
                'listFiles'        => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),
                'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
                'edit'             => true,
            ), $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('Banner');
        }
    }

    public function postEdit()
    {
        $id    = $this->request->post('banners_id');
        $title = $this->request->post('banners_title');
        $list  = $this->model->getAll();
        $data  = $this->validate->run($this->request->post(), array(
            'banners_title' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->renderWithFile('Banner/index', array(
                'data'             => $this->model->parseEntity($this->request->post()),
                'list'             => $list,
                'listFiles'        => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),
                'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
                'edit'             => true,
            ));

            return;

        }

        try {
            $listFileIds = $this->request->post('hd_file_banner_ids');

            $this->model->edit($id, $data);

            if ($id) {
                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $id);
            }

            $msg = sprintf($this->lang->t('banner_edit_success', "Banner %s (#%d) được cập nhật thành công!"), $title, $id);

            $this->setMessage($msg);

            VSRedirect::to('Banner');
        } catch (VSException $e) {
            $this->setErrors($e->message());

            $this->view->renderWithFile('banner/index', array(
                'data'             => $data,
                'list'             => $list,
                'listFiles'        => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),
                'listFilesBanners' => VSFile::getInstance()->getRepresentative($this->request->vs(0), array_keys($list)),
                'paging'           => $paging,
                'edit'             => true,
            ), $id);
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
