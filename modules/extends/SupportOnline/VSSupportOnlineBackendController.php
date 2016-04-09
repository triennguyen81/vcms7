<?php
/**
 * Class VSSupportOnlineBackendController
 */

class VSSupportOnlineBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__labelKey        = 'spdepartment';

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
        $this->model      = VSModel::getInstance()->load($this);
        $this->modelLabel = VSModel::getInstance()->load('Label');
    }

    public function index()
    {
        $listLabel = $this->modelLabel->getModuleLabels($this->__labelKey);
        $this->view->make(array(
            'items'  => $this->model->getAll(),
            'labels' => $listLabel,
        ));
    }

    public function edit()
    {
        $id = intval(VSRequest::vs(2));
        try {
            $supportOnline = $id ? $this->model->getItem($id) : array();
            $labels        = $this->modelLabel->getModuleLabels($this->__labelKey);
            $this->view->render('SupportOnline/index', array(
                'labels'        => $labels,
                'supportOnline' => $supportOnline,
                'items'         => $this->model->getAll(),
                'edit'          => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('supportonline');
        }
    }

    public function postSave()
    {
        $id = intval(VSRequest::vs(2));

        $this->validate->filterRules(array(
            'support_online_order'  => 'intval',
            'support_online_status' => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'support_online_name'  => 'required',
                'support_online_email' => 'valid_email',

            )
        );

        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->render('SupportOnline/index', array(
                'items'         => $this->model->getAll(),
                'labels'        => $this->modelLabel->getModuleLabels($this),
                'supportOnline' => $this->model->getEntity($this->request->post()),
                'error'         => true
            ));

            return;
        }

        // Add new
        if (empty($id)) {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('SupportOnline/index', array(
                    'items'         => $this->model->getAll(),
                    'labels'        => $this->modelLabel->getModuleLabels($this),
                    'supportOnline' => $this->model->getEntity($this->request->post()),
                    'error'         => true,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản hỗ trợ trực tuyến thành công.');
        } else {
            // Edit
            try {
                $supportOnline = $this->model->getItem($id);
                $this->model->edit($supportOnline->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('SupportOnline/add_edit', array(
                    'items'         => $this->model->getAll(),
                    'labels'        => $this->modelLabel->getModuleLabels($this),
                    'supportOnline' => $supportOnline,
                    'error'         => true,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa tài khoản hỗ trợ trực tuyến thành công.');
        }

        $this->setMessage($msg);

        VSRedirect::to(VSRequest::vs(0));
    }
}
