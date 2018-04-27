<?php
/**
 * Class VSBannerBackendController
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.4
 * @since VCMS 7.0, Banner 1.0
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
        $this->model = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý banner'), $link);
    }

    public function postUpdateTime()
    {
        $id    = $this->request->post('id');
        $field = $this->request->post('field');

        $result = array('status' => true);

        try {
            $time = VSDateTime::parseInputDate($this->request->post('value'));

            $modelImage = VSModel::load($this->model, "Image");

            $modelImage->start();
            $modelImage->updateField($id, $field, $time);
            $modelImage->end();
        } catch (VSException $e) {
            $modelImage->back();

            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function add()
    {
        $this->view->render('Banner/form');
    }

    public function index()
    {
        $list = $this->model->getAll();

        $outputData = array(
            'list' => $list,
        );

        VSFileHandler::requestFeatured('Banner', VSArray::keys($list))
            ->requestNotApproved('Banner', VSArray::keys($list));

        $this->view->render('Banner/index', $outputData);
    }

    public function postSave()
    {
        $banner = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        $listFileIds = $this->request->post('hd_file_banner_ids');

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Banner/form', array(
                'banner' => $this->model->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            $this->model->start();
            if (false === $banner) {
                $bannerId = $this->model->add($data);
                $msg      = $this->lang->t('banner_add_success', "Thêm Banners mới thành công!");
            } else {
                $this->model->edit($banner->getId(), $data);
                $bannerId = $banner->getId();
                $msg      = VSString::format(
                    $this->lang->t('banner_edit_success', "Banner %s (#%d) được cập nhật thành công!"),
                    $title, $id
                );
            }
            $this->model->end();

            VSFileHandler::request('Banner', $bannerId);

            VSAlert::setSuccess($msg);
            VSRedirect::to('Banner');
        } catch (VSException $e) {
            $this->model->back();

            VSAlert::setError($e->message());

            $this->view->render('Banner/form', array(
                'banner' => $this->model->parseEntity($data),
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            VSFileHandler::request('Banner', $data->getId());

            $this->view->render('Banner/form', array(
                'banner' => $data,
            ));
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

            $this->model->start();
            $this->model->remove($id);
            $this->model->end();

            $msg = sprintf($this->lang->t('delete_success', "Banner %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);

            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to('Banner');
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $keyword = VSRequest::get('keyword');

        try {
            $list = $this->model->search($keyword);

            $this->view->render('Banner/index', array(
                'list' => $list,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
}
