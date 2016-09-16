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

        $this->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
        $this->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);
    }

    public function add()
    {
        $this->view->renderWithFile('User/form', array(
            'groups' => $this->modelGroup->getAll(),
        ));
    }

    public function edit()
    {
        $this->view->render('User/form', array(
            'data'   => $this->model->getItem(intval(VSRequest::vs(2))),
            'groups' => $this->modelGroup->getAll(),
        ));
    }

    public function postSave()
    {
        $id   = intval(VSRequest::vs(2));
        $user = false;

        if (!empty($id)) {
            try {
                $user = $this->model->getItem($id);
            } catch (VSException $e) {
                VSDebug::logError('Edit user error: ' . $e->message());
                VSRedirect::to(VSRequest::vs(0));
            }
        }

        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['users_birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        $this->validate->filterRules(array(
            'users_gender'   => 'sanitize_numbers',
            // 'users_password' => 'password_encode',
            // 'users_confirm_password' => 'password_encode'
        ));

        $condValid = array(
            'users_first_name'     => 'required',
            'users_email'    => 'required|valid_email',
            'users_birthday' => 'date',
        );

        if ($user) {// Editing account
            // Just check when user input password
            if (!empty(VSRequest::post('users_password'))) {
                $condValid['users_password']         = 'min_len,6';
                $condValid['users_confirm_password'] = 'equalsfield,users_password';
            }
        } else { // Creating new account
            $condValid['users_password']         = 'required|min_len,6';
            $condValid['users_confirm_password'] = 'equalsfield,users_password';
        }

        // Phone number checking
        if(!empty(VSRequest::post('users_phone'))) {
            $condValid['users_phone'] = 'phone_number';
        }

        $postData   = $this->validate->run($postData, $condValid);
        $listErrors = $this->validate->getErrors($this);
ddd($listErrors,$postData);
        if ($user) {
            if ($user->getEmail() != VSRequest::post('users_email') && $this->model->checkExistEmail(VSRequest::post('users_email'), $user->getEmail())) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        } else {
            if ($this->model->checkExistEmail(VSRequest::post('users_email'))) {
                $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            $this->view->render('User/form', array(
                'data' => $this->model->getEntity(VSRequest::post()),
            ));
            return;
        }

        if ($user) {
            if (empty($postData['users_password'])) {
                unset($postData['users_password']);
            }

            try {
                $userId = $this->model->edit($user->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->getEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_edit_success', 'Sửa tài khoản thành viên thành công.'));
        } else {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('User/form', array(
                    'data' => $this->model->getEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản thành viên thành công.'));
        }

        VSRedirect::to(VSRequest::vs(0));
    }

}
