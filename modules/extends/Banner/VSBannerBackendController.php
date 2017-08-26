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

    public function postUpdateTime() {
        $id = $this->request->post('id');
        $field = $this->request->post('field');

        $result = array('status' => true);

        try {
            $time = VSDateTime::parseInputDate($this->request->post('value'));

            $modelImage = VSModel::getInstance()->load($this->model,"Image");
            $modelImage->updateField($id, $field, $time);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function add() {
        $this->view->render('Banner/form');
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

    public function postSave()
    {
        $banner = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ),false);

        $listFileIds = $this->request->post('hd_file_banner_ids');

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->renderWithFile('Banner/form', array(
                'data'             => $this->model->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            if(false === $banner) {
                $bannerId = $this->model->add($data);
                $msg = $this->lang->t('banner_add_success', "Thêm Banners mới thành công!");
            }
            else {
                $this->model->edit($banner->getId(), $data);
                $bannerId = $banner->getId();
                $msg = sprintf($this->lang->t('banner_edit_success', "Banner %s (#%d) được cập nhật thành công!"), $title, $id);
            }

            if ($bannerId) {
                $listFileIds = $this->request->post('hd_file_banner_ids');
                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $bannerId);
            }

            VSAlert::setSuccess($msg);
            VSRedirect::to('Banner');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->renderWithFile('Banner/form', array(
                'data'             => $this->model->parseEntity($data),
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            $this->view->renderWithFile('Banner/form', array(
                'banner'             => $data,
                'listFiles'        => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),
            ), $id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('Banner');
        }
    }

    public function delete()
    {

        $id = $this->request->vs(2);

        try {

            $item = $this->model->getItem($id);

            $this->model->remove($id);

            $msg = sprintf($this->lang->t('delete_success', "Banner %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);

            VSAlert::setSuccess($msg);

        } catch (VSException $e) {

            VSAlert::setError($e->message());

        }

        VSRedirect::to('Banner');

    }

}
