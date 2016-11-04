<?php
/**
 * Class VSHelperBackendController
 */

class VSHelperBackendController extends VSControllerBackend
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
        $this->view->addNav($this->lang->t('helper_nav', "Hướng dẫn sử dụng"), 'helper');
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('helper');
            return;
        }

        $helpers = $this->model->getAll();
        $this->validate->filterRules(array(
            'helpers_content' => 'basic_tags',
        ));

        $helperData = $this->validate->run($this->request->post(), array(
            'helpers_title' => 'required',
            'helpers_path'  => 'required',
        ), false);

        if ($helperData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('helper/index', array(
                'helperdata' => $this->model->parseEntity($this->request->post()),
                'helpers'    => $helpers,
                'edit'       => true,
                'paging'     => $paging,
            ));
            return;
        }

        $helperId = $this->request->post('helpers_id');

        try {
            $helper = $this->model->getItem($helperId);
            $this->model->edit($helperId, $helperData);
            $msg = sprintf($this->lang->t('helper_edit_success', "Nội dung hướng dẫn %s (#%d) được cập nhật thành công"),
                $helper->getTitle(), $helperId);
            $this->setMessage($msg);
            VSRedirect::to('helper');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('helper/index', array(
                'helperdata' => $helperData,
                'helpers'    => $helpers,
                'edit'       => true,
                'paging'     => $paging,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('helper_nav_edit', "Chỉnh sửa"));
        $helperId = $this->request->vs(2);

        try {
            $helper  = $this->model->getItem($helperId);
            $helpers = $this->model->getAll();
            $paging  = $this->model->getPagingElements();
            $this->view->render('helper/index', array(
                'helpers'    => $helpers,
                'helperdata' => $helper,
                'edit'       => true,
                'paging'     => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('helper');
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('helper_nav_index', "Danh sách"));

        $helpers = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        $this->view->make(array('helpers' => $helpers, 'paging' => $paging));
    }

    public function postIndex()
    {
        $this->validate->filterRules(array(
            'helpers_content' => 'html_purifier',
        ));

        $helperData = $this->validate->run($this->request->post(), array(
            'helpers_title' => 'required',
            'helpers_path'  => 'required',
        ), false);

        $helpers = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        if ($helperData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'helperdata' => $this->model->parseEntity($this->request->post()),
                'helpers'    => $helpers,
                'paging'     => $paging,
            ));
            return;
        }

        try {
            $helperData['helpers_languages_id'] = $this->lang->getLanguage()->getId();
            $helperData['helpers_status']       = 'on';

            $this->model->add($helperData);
            $msg = $this->lang->t('helper_add_success', "Thêm hướng dẫn mới thành công");
            $this->setMessage($msg);
            $helperURL = $this->request->post('helper_url');
            if (empty($helperURL)) {
                VSRedirect::to('helper');
            } else {
                VSRedirect::to($helperURL);
            }

        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'helperdata' => $helperData,
                'helpers'    => $helpers,
                'paging'     => $paging,
            ));
        }
    }
}
