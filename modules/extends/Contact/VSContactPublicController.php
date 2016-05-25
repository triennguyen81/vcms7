<<<<<<< HEAD
<?php
/**
 * Class VSContactPublicController
 */

class VSContactPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model   = VSModel::getInstance()->load($this);
        $this->captcha = VSCaptcha::getInstance();
    }

    public function index()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . "_public_title"));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_public_title_tag"));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));

        $_SESSION['captcha'] = $this->captcha->createCaptcha();

        $this->view->make(array(
            'contact_content' => VSLanguagePublic::getInstance()->t('contact_content'),
            'captcha'         => $_SESSION['captcha']['image_src'],
        ));
    }

    public function captcha()
    {
        $this->captcha = VSCaptcha::getInstance();

        $_SESSION['captcha'] = $this->captcha->createCaptcha();

        echo "<img src='" . $_SESSION['captcha']['image_src'] . "'/>";
    }

    public function postIndex()
    {
        $code = $this->request->post();

        // if ($_SESSION['captcha']['code'] == $code['contacts_code']) {
        $postData = $this->validate->run($this->request->post(), array(
            'contacts_name'    => 'required',
            'contacts_phone'   => 'required',
            'contacts_email'   => 'required|valid_email',
            //'contacts_title'   => 'required',
            'contacts_content' => 'required',
        ));

        // $_SESSION['captcha'] = $this->captcha->createCaptcha();

        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                //'captcha' => $_SESSION['captcha']['image_src'],
            ));

            return;
        }

        try {
            $this->model->add($postData);
            $mail = VSMail::getInstance();
            $mail->setTo($postData['contacts_email'], $postData['contacts_name']);
            // $mail->setSubject($postData['contacts_title']);
            $mail->setMessage($this->view->render('Contact/email', $postData, false));
            $mail->send();

            $this->setMessage($this->lang->t('contact_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công!<p> Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất</p><h3>Xin cảm ơn bạn đã gửi liên hệ!</h3>'), $this->lang->t('contact_success_title', 'Gửi thông tin thành công'));

            $this->view->render('Contact/index', array(
                'success'=>1
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());

            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                // 'captcha' => $_SESSION['captcha']['image_src'],
            ));

            return;
        }

        // } else {
        //     $this->setErrors($this->lang->t('error_cap', 'Captcha không đúng!'));

        //     $this->view->render('Contact/index', array(
        //         'contact' => $this->model->getEntity($this->request->post()),
        //         'captcha' => $_SESSION['captcha']['image_src'],
        //     ));
        // }

        VSRedirect::to(VSRequest::vs(0));
    }
}
=======
<?php
/**
 * Class VSContactPublicController
 */

class VSContactPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model   = VSModel::getInstance()->load($this);
        $this->captcha = VSCaptcha::getInstance();
    }

    public function index()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . "_public_title"));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_public_title_tag"));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));

        $_SESSION['captcha'] = $this->captcha->createCaptcha();

        $this->view->make(array(
            'contact_content' => VSLanguagePublic::getInstance()->t('contact_content'),
            'captcha'         => $_SESSION['captcha']['image_src'],
        ));
    }

    public function captcha()
    {
        $this->captcha = VSCaptcha::getInstance();

        $_SESSION['captcha'] = $this->captcha->createCaptcha();

        echo "<img src='" . $_SESSION['captcha']['image_src'] . "'/>";
    }

    public function postIndex()
    {
        $code = $this->request->post();
        ddd($code);
        if ($_SESSION['captcha']['code'] == $code['contacts_code']) {
            $postData = $this->validate->run($this->request->post(), array(
                'contacts_name'    => 'required',
                'contacts_phone'   => 'required',
                'contacts_email'   => 'required|valid_email',
                'contacts_title'   => 'required',
                'contacts_content' => 'required',
            ));

            $_SESSION['captcha'] = $this->captcha->createCaptcha();

            if ($postData === false) {
                $this->setErrors($this->validate->getErrors($this));
                $this->view->render('Contact/index', array(
                    'contact' => $this->model->getEntity($this->request->post()),
                    'captcha' => $_SESSION['captcha']['image_src'],
                ));

                return;
            }

            try {
                $this->model->add($postData);

                $mail = VSMail::getInstance();
                $mail->setTo($postData['contacts_email'], $postData['contacts_name']);
                $mail->setTo(VSSetting::s('contact_admin_email', 'nguyen.nd@vietsol.net'), VSSetting::s('contact_admin_name', 'BQT Website'));
                $mail->setSubject($postData['contacts_title']);
                $mail->setMessage($this->view->render('Contact/email', $postData, false));
                $mail->send();

                $this->setMessage($this->lang->t('contact_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công!<p> Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất</p><h3>Xin cảm ơn bạn đã gửi liên hệ!</h3>'), $this->lang->t('contact_success_title', 'Gửi thông tin thành công'));
            } catch (VSException $e) {
                $this->setErrors($e->message());

                $this->view->render('Contact/index', array(
                    'contact' => $this->model->getEntity($this->request->post()),
                    'captcha' => $_SESSION['captcha']['image_src'],
                ));

                return;
            }

        } else {
            $this->setErrors($this->lang->t('error_cap', 'Captcha không đúng!'));

            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                'captcha' => $_SESSION['captcha']['image_src'],
            ));
        }

        VSRedirect::to(VSRequest::vs(0));
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
