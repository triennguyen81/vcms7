<?php
/**
 * Class VSContactPublicController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSContactPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Liên hệ'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Liên hệ'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));

        $captcha = VSCaptcha::create();

        $this->view->make(array(
            'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
            'captcha'        => $captcha->imageURL(),
        ));
    }

    /**
     * Just an alias of postIndex. Should use this instead of postIndex because of url rewrite.
     */
    public function postSend()
    {
        $this->postIndex();
    }

    public function postIndex()
    {
        $data = $this->request->post();
        // Check if current request is from ajax
        $isAjax = empty($this->request->post('ajax')) ? false : true;
        if ($isAjax) {
            $result = array('status' => true, 'message' => '');
        }

        $errors = array();
        $valid  = array(
            'name'  => 'required',
            'email' => 'required|valid_email',
            'title' => 'required',
        );

        if (VSSetting::s('contact_require_phone', 0)) {
            $valid['phone'] = 'required';
        }

        $postData = $this->validate->run($this->request->post(), $valid, false);

        if ($postData === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (VSSetting::s('contact_require_captcha', 1) && !VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('error_wrong_captcha', "Mã bảo mật bạn nhập không đúng");
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $this->model->add($postData);
                $this->model->end();

                if (VSSetting::s('contact_notify_admin_by_email', 0)) {
                    // Send notification to admin email
                    $mail = VSMail::getInstance();
                    $mail->setTo(VSSetting::s('contact_admin_email', 'tung.lct@vietsol.net'), VSSetting::s('contact_admin_name', 'BQT Website'));
                    $mail->setSubject($postData['title']);
                    $mail->setMessage($this->view->render('Contact/email.notify', $postData, false));
                    $mail->send();
                }

                $message = $this->lang->t($this->request->vs(0) . '_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công! Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất, xin chân thành cảm ơn!');
                if ($isAjax) {
                    $result['message'] = $message;
                    VSJson::response($result);
                }

                VSAlert::setSuccess($message, $this->lang->t('contact_success_title', 'Gửi thông tin thành công'));
                VSRedirect::to(VSRequest::vs(0));
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if ($isAjax) {
            if (count($errors) > 1) {
                $message = $this->lang->t($this->request->vs(0) . '_send_error', "Có lỗi xảy ra trong quá trình gửi yêu cầu");
            } else {
                $message = VSArray::first($errors);
            }

            $result['message'] = $message;
            $result['status']  = false;
            VSJson::response($result);
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $captcha = VSCaptcha::create();

            $this->view->render('Contact/index', array(
                'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
                'contact'        => $this->model->parseEntity($this->request->post(), $this->model->getFieldPrefix()),
                'captcha'        => $captcha->imageURL(),
            ));
        }
    }
}
