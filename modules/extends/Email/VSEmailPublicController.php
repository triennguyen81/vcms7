<?php
/**
 * Class VSContactPublicController
 */

class VSEmailPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
    }

    public function postIndex()
    {
        $postData = $this->validate->run($this->request->post(), array(
            'email' => 'required|valid_email',
        ));
        $listErrors = $this->validate->getErrors($this);

        if ($this->model->checkExistEmail($this->request->post('email'))) {
            $listErrors[] = $this->lang->t('email_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            VSRedirect::to(VSRequest::referrer());
        }

        try {
            $postData['status']=1;
            $this->model->add($postData);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->setErrors($this->lang->t('email_add_fail', 'Đăng ký email nhận tin thất bại.'));
            return;
        }

        $this->setMessage($this->lang->t('email_add_success', 'Đăng ký email nhận tin thành công.'));
        VSRedirect::to(VSRequest::referrer());
    }
}
