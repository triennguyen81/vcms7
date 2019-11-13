<?php
/**
 * Class VSEmailPublicController
 * @category Module
 * @package Email
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSEmailPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);

        // $moduleName = VSRequest::vs(0);
        // if (empty($moduleName)) {
        //     $moduleName = VSString::toLower(VSSetting::s('global_public_default_module', 'email'));
        // }

        // $this->view->addNav($this->lang->t($moduleName . '_nav', ucfirst($moduleName)), $moduleName);
    }

    public function index()
    {
        $this->view->make();
    }

    public function postSubscribe()
    {
        $data = $this->validate->run(VSRequest::post(), [
            'email' => 'required|valid_email',
        ]);

        $errors = $this->validate->getErrors($this);
        if (VSSetting::s('email_subcribe_use_askimet_check',0) && true === VSAskimet::check(VSRequest::post('email'))) {
            $errors[] = $this->lang->t('email_error_spam', 'Email này bị cảnh báo spam.');
        }

        if ($this->model->checkExistEmail(VSRequest::post('email'))) {
            $groupId = intval(VSRequest::post('group'));

            if (!empty($groupId)) {
                $email      = $this->model->getByEmail(VSRequest::post('email'));
                $groupModel = VSModel::load($this->model, 'Group');
                $groupModel->addEmailsGroups($groupId, [$email->getId()]);

                VSAlert::setSuccess($message, $this->lang->t('email_add_group_success', 'Đăng ký email nhận bản tin với nhóm thành công'));
                VSSessionFlash::set('email_subscribe_success_message', $message);
                VSRedirect::to(VSRequest::referrer());
            }

            $errors[] = $this->lang->t('email_error_duplicated', 'Email này đã được đăng ký.');
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $this->model->add($data);
                $this->model->end();

                $title   = $this->lang->t('email_success_title', 'Xin cảm ơn');
                $message = $this->lang->t('email_add_success', 'Đăng ký email nhận tin thành công.');
                if (!empty(VSRequest::post('ajax'))) {
                    VSJson::response([
                        'status'  => true,
                        'title'   => $title,
                        'message' => $message,
                    ]);
                }

                VSAlert::setSuccess($message, $title);
                VSSessionFlash::set('email_subscribe_success_message', $message);
            } catch (VSException $e) {
                VSDebug::logError($e->message());
                $errors[] = $this->lang->t('email_add_fail', 'Đăng ký email nhận tin thất bại.');
            }
        }

        if (!empty($errors)) {
            if (!empty(VSRequest::post('ajax'))) {
                VSJson::response([
                    'status' => false,
                    'title' => $this->lang->t('email_subscribe_error_title', 'Có lỗi xảy ra'),
                    'errors' => $errors,
                ]);
            }
            VSAlert::setError($errors);
            VSSessionFlash::set('email_subscribe_error_message', $errors);
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function postUnsubscribe()
    {
        VSJson::process(function () {
            $email = $this->model->getByEmail($this->request->post('email'));

            if (!empty($email)) {
                $this->model->remove($email->getId());

                $unsubscribeModel = VSModel::load($this->model, 'Unsubscribed');
                $unsubscribeModel->add(array(
                    'name'  => $email->getName(),
                    'email' => $email->getEmail(),
                    'phone' => $email->getPhone(),
                ));

                return ['message' => VSString::format($this->lang->t('email_unsubscribe_success', 'Email %s đã được gỡ khỏi danh sách nhận bản tin.'), $email->getEmail())];
            }

            return ['status' => false, 'message' => $this->lang->t('email_unsubscribe_error_not_exist', 'Email bạn nhập không tồn tại trong danh sách đăng ký')];
        }, $this->model);
    }
}
