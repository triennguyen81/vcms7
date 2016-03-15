<?php
/**
 * Class VSSupportOnlineBackendController
 */

class VSSupportOnlineBackendController extends VSControllerBackend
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
        $this->model         = VSModel::getInstance()->load($this);
        $this->modelCategory = VSModel::getInstance()->load('VSCategoryModel');
    }

    public function index()
    {
        $listCategory = $this->modelCategory->getModuleCategories($this);
        $this->view->make(array(
            'items'        => $this->model->getAll(),
            'listCategory' => $listCategory,
        ));
    }

    public function create()
    {
        $listCategory = $this->modelCategory->getModuleCategories($this);
        $this->view->render('SupportOnline/add_edit', array(
            'listCategory' => $listCategory,
        ));
    }

    public function edit()
    {
        $id            = intval(VSRequest::vs(2));
        $supportOnline = $id ? $this->model->getItem($id) : array();
        $listCategory  = $this->modelCategory->getModuleCategories($this);
        $this->view->render('SupportOnline/add_edit', array(
            'listCategory'  => $listCategory,
            'supportOnline' => $supportOnline,
        ));
    }

    public function postSave()
    {
        $id            = intval(VSRequest::vs(2));
        $supportOnline = $id ? $this->model->getItem($id) : array();
        $listCategory  = $this->modelCategory->getModuleCategories($this);
        $this->validate->filterRules(array(
            'support_online_order'  => 'intval',
            'support_online_status' => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'support_online_name'   => 'required',
                'support_online_phone'  => 'phone_number',
                'support_online_mobile' => 'phone_number',
                'support_online_email'  => 'valid_email',
                'support_online_skype'  => 'alpha_dash',
                'support_online_yahoo'  => 'alpha_dash',
            )
        );

        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->render('SupportOnline/add_edit', array(
                'listCategory'  => $listCategory,
                'supportOnline' => $this->model->getEntity($this->request->post()),
            ));

            return;
        }

        // Add new
        if (empty($supportOnline)) {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('SupportOnline/add_edit', array(
                    'listCategory'  => $listCategory,
                    'supportOnline' => $this->model->getEntity($this->request->post()),
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản hỗ trợ trực tuyến thành công.');
        } else {
            // Edit
            try {
                $this->model->edit($supportOnline->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('SupportOnline/add_edit', array(
                    'listCategory'  => $listCategory,
                    'supportOnline' => $supportOnline,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa tài khoản hỗ trợ trực tuyến thành công.');
        }

        $this->setMessage($msg);

        VSRedirect::to(VSRequest::vs(0));
    }
}
