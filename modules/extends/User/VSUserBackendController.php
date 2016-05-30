<?php
/**
 * Class VSUserBackendController
 */

class VSUserBackendController extends VSControllerBackend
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
        $this->model      = VSModel::getInstance()->load($this);
        $this->modelGroup = VSModel::getInstance()->load('VSUserModel', 'UserGroup');
    }

    public function add()
    {
        $this->view->renderWithFile('User/form', array(
            'groups' => $this->modelGroup->getAll(),
        ));
    }

    public function postSave()
    {
        $data = $this->validate->run($this->request->post(),
            array(
                'users_name'     => 'required',
                'users_password' => 'required',
                'users_email'    => 'valid_email',
            )
        );

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('user/form', array(
                'data'  => $this->model->getEntity($this->request->post()),
                'error' => true,
            ));
            return;
        }
        if (empty($id)) {
            try {
                $this->model->add($data);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('user/form', array(
                    'data'  => $this->model->getEntity($data),
                    'error' => true,
                ));
                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản hỗ trợ trực tuyến thành công.');
        }
    }

}
