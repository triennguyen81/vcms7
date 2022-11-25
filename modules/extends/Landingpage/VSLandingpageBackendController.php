<?php
/**
 * Class VSLandingpageBackendController
 * @category Module
 * @package Landingpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1
 */

class VSLandingpageBackendController extends VSControllerBackend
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

        $this->model      = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý Landing page'), $link);
    }

    public function search()
    {
        $keyword = $this->request->get('keyword');

        try {
            $landingpages = $this->model->getAll(array(
                'search' => $keyword,
            ));

            if (empty($landingpages)) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('landingpage_search_not_found_message', 'Không tìm thấy landing page với từ khóa <b>%s</b>'),
                    $keyword
                ));
            }

            $this->view->render('Landingpage/index', array(
                'landingpages' => $landingpages,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('landingpage');
        }
    }

    // public function edit()
    // {
    //     $landingpage = $this->_checkRequestId();

    //     // Checking permission
    //     if (!$this->model->checkEditPermission($this->user, $landingpage)) {
    //         VSAlert::setError($this->lang->t('landingpage_cannot_edit', 'Bạn không có quyền chỉnh sửa landing page này'));
    //         VSRedirect::to('landingpage');
    //     }

    //     $landingpages = $this->model->getAll();
    //     $shares      = $this->modelShare->getUsersByLandingpage($landingpage);

    //     $this->view->render('Landingpage/index', array(
    //         'shares'      => $shares,
    //         'landingpage'  => $landingpage,
    //         'landingpages' => $landingpages,
    //     ));
    // }

    public function edit() {
        $landingpage = $this->_checkRequestId();
        $landingpages = $this->model->getAll();

        $this->view->render('landingpage/index', array(
            'landingpage' => $landingpage,
            'landingpages' => $landingpages
        ));
    }

    public function postSave()
    {
        $landingpage = $this->_checkRequestId();

        // Required validate
        $data  = $this->request->post();
        $valid = array(
            'title'     => 'required',
            'domain' => 'required',
            'theme' => 'required'
        );

        $data = $this->validate->run($data, $valid, false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();
                if (false === $landingpage) {
                    $landingpageId = $this->model->add($data);
                    $landingpage   = $this->model->getItem($landingpageId);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('landingpage_add_success', "Thêm landing page mới <b>%s (#%d)</b> thành công!"),
                        $landingpage->getName(), $landingpage->getId()
                    ));
                } else {
                    $this->model->edit($landingpage->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('landingpage_edit_success', "Sửa landing page <b>%s (#%d)</b> thành công!"),
                        $landingpage->getName(), $landingpage->getId()
                    ));
                }

                $this->model->end();

                VSRedirect::to("landingpage");
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        // Render form with errors
        if (!empty($errors)) {
            if (false !== $business) {
                $this->view->addNav($this->lang->t('landingpage_nav_title', 'Sửa landing page'));
            }

            VSAlert::setError($errors);
            $this->view->render('Landingpage/index', array(
                // 'items' => $this->model->getAll(),
                'landingpage' => $this->model->parseInput($this->request->post()),
            ));

            return;
        }
    }

    /**
     * Default action, display landingpage list owned by current logged in user.
     */
    public function index()
    {
        $landingpages = $this->model->getAll();

        $this->view->make(array(
            'landingpages' => $landingpages,
        ));
    }
}
