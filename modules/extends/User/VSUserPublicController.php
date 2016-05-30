<?php
/**
 * Class VSUserPublicController
 */

class VSUserPublicController extends VSControllerPublic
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
    }

    public function postRegister()
    {
        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));

        $postData = $this->validate->run($postData,
            array(
                'name'             => 'required',
                'password'         => 'required|min_len,6',
                'confirm_password' => 'required|min_len,6',
                'birthday'         => 'date',
            )
        );

        $listErrors = $this->validate->getErrors($this);

        if ($this->request->post('password') != $this->request->post('confirm_password')) {
            $listErrors[] = $this->lang->t('user_error_confirm_password', 'Mật khẩu nhập lại không khớp.');
        }

        if (!empty($listErrors)) {
            VSSession::set('error_register_messages', $listErrors);
            VSSession::set('post_data', $this->request->post());
            VSRedirect::to(VSRequest::referrer());
        }

        foreach ($postData as $k => $v) {
            $data[$this->model->getFieldPrefix() . $k] = $v;
        }

        try {
            $this->model->add($data);
        } catch (VSException $e) {
            VSSession::set('error_register_messages', $e->message());
            VSSession::set('post_data', $this->request->post());
            VSRedirect::to(VSRequest::referrer());
        }

        VSSession::set('register_success_message', $this->lang->t('user_register_success', 'Đăng ký tài khoản thành công.'));
        VSRedirect::to(VSRequest::referrer());
    }
}
