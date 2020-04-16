<?php
/**
 * Class VSCredentialBackendController
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialBackendController extends VSControllerERP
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
        $this->modelShare = VSModel::load($this->model, 'Share');

        $this->user = VSAdmin::getAuthenticated();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý thông tin liên hệ'), $link);
    }

    /**
     * Delete the sharing request
     */
    public function postDeleteShareRequest()
    {
        VSJson::process(function () {
            $requestId = $this->request->post('requestId');
            // Get the request by its id
            $modelRequest = VSModel::load($this->model, 'Request');
            $modelRequest->start();
            $request = $modelRequest->remove($requestId);
            $modelRequest->end();

            $credential = $request->credential();
            $sharers    = $this->modelShare->filterUsersHasEditPermissionOfCredential($credential);

            if (!empty($sharers)) {
                // Send email notification
                $mailer = VSMail::getInstance();
                $mailer->addReplyTo($this->user->getEmail(), $this->user->getFullname());
                // Add sharers to TO list
                foreach ($sharers as $sharer) {
                    // No need to send email to the current user
                    if ($sharer->getId() == $this->user->getId()) {
                        continue;
                    }

                    $mailer->addTo($sharer->getEmail(), $sharer->getFullname());
                }
                // Set the subject
                // Use credential name to group all email with same credential request
                // in one conversion in Gmail
                $subject = VSString::format(
                    'Re: ' . $this->lang->t('credential_delete_request_email_subject', 'Yêu cầu quyền truy cập cho %s'),
                    $credential->getName()
                );

                $mailer->setSubject($subject);
                // Set message
                $mailer->setMessage($this->view->render('Credential/request.email.delete', [
                    'deleter'    => $this->user,
                    'requester'  => $request->requester(),
                    'credential' => $credential,
                ], false));
                $mailer->send();
            }

            $result['message'] = VSString::format(
                $this->lang->t('credential_accept_request_success', 'Yêu cầu truy cập <b>%s</b> đã được chấp nhận'),
                $request->credential()->getName()
            );

            return $result;
        });
    }

    /**
     * Accept sharing request
     */
    public function postAcceptShareRequest()
    {
        VSJson::process(function () {
            $requestId = $this->request->post('requestId');

            $modelRequest = VSModel::load($this->model, 'Request');
            $request      = $modelRequest->getItem($requestId);

            $modelRequest->start();
            $credential = $modelRequest->accept($request);
            $modelRequest->end();
            // Send email notification
            $mailer = VSMail::getInstance();
            $mailer->addReplyTo($this->user->getEmail(), $this->user->getFullname());
            // Add one who request to TO list
            $mailer->addTo($request->requester()->getEmail(), $request->requester()->getFullname());
            // Add sharers to cc list
            // Load sharing model
            $sharers = $this->modelShare->filterUsersHasEditPermissionOfCredential($credential);
            foreach ($sharers as $sharer) {
                // No need to send email to the current user
                if ($sharer->getId() == $this->user->getId()) {
                    continue;
                }

                $mailer->addCc($sharer->getEmail(), $sharer->getFullname());
            }
            // Set the subject
            // Use credential name to group all email with same credential request
            // in one conversion in Gmail
            $subject = VSString::format(
                'Re: ' . $this->lang->t('credential_request_share_email_subject', 'Yêu cầu quyền truy cập cho %s'),
                $credential->getName()
            );
            $mailer->setSubject($subject);
            // Set message
            $mailer->setMessage($this->view->render('Credential/request.email.accept', [
                'accepter'   => $this->user,
                'requester'  => $request->requester(),
                'credential' => $credential,
            ], false));
            $mailer->send();

            $result['message'] = VSString::format(
                $this->lang->t('credential_accept_request_success', 'Yêu cầu truy cập <b>%s</b> đã được chấp nhận'),
                $request->credential()->getName()
            );

            return $result;
        });
    }

    /**
     * Process post a request sharing for a credential.
     */
    public function postRequestShare()
    {
        VSJson::process(function () {
            $credentialId = $this->request->post('credentialId');

            $credential = $this->model->getItem($credentialId);

            $modelRequest = VSModel::load($this->model, 'Request');
            $modelRequest->start();
            $sharers = $modelRequest->post($credential);
            $modelRequest->end();

            $mailer = VSMail::getInstance();
            $mailer->addReplyTo($this->user->getEmail(), $this->user->getFullname());
            // Add all sharers to TO list
            foreach ($sharers as $sharer) {
                // No need to send email to the current user
                if ($sharer->getId() == $this->user->getId()) {
                    continue;
                }

                $mailer->addTo($sharer->getEmail(), $sharer->getFullname());
            }
            // Add requester to cc
            $mailer->addCc($this->user->getEmail(), $this->user->getFullname());
            // Set the subject
            // Use credential name to group all email with same credential request
            // in one conversion in Gmail
            $subject = VSString::format(
                $this->lang->t('credential_request_share_email_subject', 'Yêu cầu quyền truy cập cho %s'),
                $credential->getName()
            );
            $mailer->setSubject($subject);
            // Set message
            $mailer->setMessage($this->view->render('Credential/request.email.share', [
                'requester'  => $this->user,
                'credential' => $credential,
            ], false));
            $mailer->send();

            $result['message'] = VSString::format(
                $this->lang->t('credential_share_request_success', 'Thông tin đăng nhập <b>%s</b> đã được gửi yêu cầu chia sẻ thành công'),
                $credential->getName()
            );

            return $result;
        });
    }

    public function search()
    {
        $keyword = $this->request->get('keyword');

        try {
            $credentials = $this->model->getAll([
                'search' => $keyword,
            ]);

            if (empty($credentials)) {
                VSAlert::setInfo(VSString::format(
                    $this->lang->t('credential_search_not_found_message', 'Không tìm thấy thông tin đăng nhập với từ khóa <b>%s</b>'),
                    $keyword
                ));
            }

            $this->view->render('Credential/index', [
                'credentials' => $credentials,
                'returnURL' => $this->request->vs().'&'.VSURL::serialize(
                    VSArray::removeKeys($this->request->get(),['vs'])
                )
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('credential');
        }
    }

    /**
     * Delete a shared record.
     */
    public function postDeleteShare()
    {
        VSJson::process(function () {
            $shareId = $this->request->post('shareId');

            $this->modelShare->start();
            $this->modelShare->remove($shareId);
            $this->modelShare->end();
        });
    }

    public function postChangePermission()
    {
        VSJson::process(function () {
            $shareId = $this->request->post('shareId');
            $share   = $this->modelShare->getItem($shareId);

            $permission = $this->request->post('permission');

            $this->modelShare->start();
            $this->modelShare->edit($share->getId(), ['permission' => $permission]);
            $this->modelShare->end();

            $result['message'] = $this->lang->t('credential_change_permission_success', 'Thông tin đăng nhập đã thay đổi quyền thành công!');

            return $result;
        });
    }

    public function postShare()
    {
        VSJson::process(function () {
            $credentialId = $this->request->post('credential_id');
            $credential   = $this->model->getItem($credentialId);
            $dataShare    = $this->request->post('shares');

            $this->modelShare->start();
            $this->modelShare->addUsersToCredential($credential, $dataShare);
            $this->modelShare->end();

            $result['message'] = $this->lang->t('credential_share_success', 'Thông tin đăng nhập đã được chia sẻ thành công!');
            return $result;
        });
    }

    /**
     * Load shared list and edit sharing.
     */
    public function share()
    {
        $credential = $this->_checkRequestId();

        $shares       = [];
        $errorMessage = '';

        try {
            $this->modelShare = VSModel::load($this->model, 'Share');
            $shares           = $this->modelShare->getUsersByCredential($credential);
        } catch (VSException $e) {
            $errorMessage = $e->message();
        }

        $this->view->render('Credential/share', array(
            'credential'   => $credential,
            'shares'       => $shares,
            'errorMessage' => $errorMessage,
        ));
    }

    public function edit()
    {
        $credential = $this->_checkRequestId();

        // Checking permission
        if (!$this->model->checkEditPermission($this->user, $credential)) {
            VSAlert::setError($this->lang->t('credential_cannot_edit', 'Bạn không có quyền chỉnh sửa thông tin đăng nhập này'));
            VSRedirect::to('credential');
        }

        $credentials = $this->model->getAll();
        $shares      = $this->modelShare->getUsersByCredential($credential);

        $this->view->render('Credential/index', [
            'shares'      => $shares,
            'credential'  => $credential,
            'credentials' => $credentials,
            'returnURL' => $this->request->referrer()
        ]);
    }

    public function postSave()
    {
        $credential = $this->_checkRequestId();

        // Required validate
        $data  = $this->request->post();
        $valid = [
            'name'     => 'required',
            'username' => 'required',
        ];

        if (!$credential instanceof VSCredentialEntity) {
            $valid['password'] = 'required';
        } elseif (!empty($data['password'])) {
            $valid['password'] = 'min_len';
        } elseif (empty($data['password'])) {
            // For edit and not input password
            unset($data['password']);
        }

        $data = $this->validate->run($data, $valid, false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();
                if (null === $credential) {
                    $credentialId = $this->model->add($data);
                    $credential   = $this->model->getItem($credentialId);
                    $dataShare    = $this->request->post('shares');
                    $this->modelShare->start();
                    $this->modelShare->addUsersToCredential($credential, $dataShare);
                    $this->modelShare->end();
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('credential_add_success', 'Thêm thông tin đăng nhập mới <b>%s (#%d)</b> thành công!'),
                        $credential->getName(), $credential->getId()
                    ));
                } else {
                    $this->model->edit($credential->getId(), $data);
                    $dataShare    = $this->request->post('shares');
                    $this->modelShare->start();
                    $this->modelShare->addUsersToCredential($credential, $dataShare);
                    $this->modelShare->end();
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('credential_edit_success', 'Sửa thông tin đăng nhập <b>%s (#%d)</b> thành công!'),
                        $credential->getName(), $credential->getId()
                    ));
                }

                $this->model->end();

                if(!empty($data['return'])) {
                    VSRedirect::to($data['return']);
                }

                VSRedirect::to('credentail');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        // Render form with errors
        if (!empty($errors)) {
            if (false !== $business) {
                $this->view->addNav($this->lang->t('credential_nav_title', 'Sửa thông tin đăng nhập'));
            }

            VSAlert::setError($errors);
            $this->view->render('Credential/index', [
                // 'items' => $this->model->getAll(),
                'credential' => $this->model->parseInput($this->request->post()),
                'returnURL' => $this->request->post('return')
            ]);

            return;
        }
    }

    /**
     * Load tab content.
     */
    public function tab()
    {
        $type = $this->request->vs(2);

        if ($type == 'request') {
            $modelRequest = VSModel::load($this->model, 'Request');
            $requests     = $modelRequest->toMe();

            $this->view->render('Credential/index', array(
                'requests' => $requests,
            ));

            return;
        }

        $credentials = $this->model->getAll();

        $this->view->render('Credential/index', array(
            'credentials' => $credentials,
        ));
    }

    /**
     * Tab render process
     */
    public function postTab()
    {
        VSJson::process(function () {
            $type = $this->request->vs(2);

            if ($type == 'request') {
                $modelRequest = VSModel::load($this->model, 'Request');
                $requests     = $modelRequest->toMe();

                $result['html'] = $this->view->render('Credential/list.request', array(
                    'requests' => $requests,
                ), false);
            } else {
                $credentials    = $this->model->getAll();
                $result['html'] = $this->view->render('Credential/list.credentials', array(
                    'credentials' => $credentials,
                ), false);
            }

            return $result;
        });
    }

    /**
     * Default action, display credential list owned by current logged in user.
     */
    public function index()
    {
        $credentials = $this->model->getAll();
        $this->view->make([
            'credentials' => $credentials,
        ]);
    }

    public function ChangeOwner()
    {
        $id = VSRequest::vs(2);
        if($this->model->updateField($id, 'owner_id', $this->admin->getId())){
            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_update_success', 'Thay đổi sở hữu thành công'));
        } 
        else{
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_update_error', 'Thay đổi sở hữu  thất bại'));
        }
        VSRedirect::to(VSRequest::referrer());
    }
}
