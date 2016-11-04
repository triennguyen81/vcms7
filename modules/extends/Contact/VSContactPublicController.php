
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

        $this->model   = VSModel::getInstance()->load($this);
        $this->captcha = VSCaptcha::getInstance();
    }

    public function index()
    {
        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), $link);
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Liên hệ'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Liên hệ'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Liên hệ'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'liên hệ, lien he'));

        $captcha = $this->captcha->createCaptcha();
        VSSession::set('captcha', $captcha);

        $this->view->make(array(
            'contactContent' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),
            'captcha'        => $captcha['image_src'],
        ));
    }

    public function captcha()
    {
        $this->captcha = VSCaptcha::getInstance();

        $captcha = $this->captcha->createCaptcha();
        VSSession::set('captcha', $captcha);

        echo "<img src='" . $captcha['image_src'] . "'/>";
    }

    public function postIndex()
    {
        $code = $this->request->post();

        if ($_SESSION['captcha']['code'] == $code['contacts_code']) {
            $postData = $this->validate->run($this->request->post(), array(
                'contacts_name'    => 'required',
                'contacts_phone'   => 'required',
                'contacts_email'   => 'required|valid_email',
                'contacts_title'   => 'required',
                'contacts_content' => 'required',
            ));

            $captcha = $this->captcha->createCaptcha();
            VSSession::set('captcha', $captcha);

            if ($postData === false) {
                $this->setErrors($this->validate->getErrors($this));
                $this->view->render('Contact/index', array(
                    'contact' => $this->model->parseEntity($this->request->post()),
                    'captcha' => $_SESSION['captcha']['image_src'],
                ));

                return;
            }

            try {
                $this->model->add($postData);

                $mail = VSMail::getInstance();
                $mail->setTo($postData['contacts_email'], $postData['contacts_name']);
                $mail->setTo(VSSetting::s('contact_admin_email', 'tung.lct@vietsol.net'), VSSetting::s('contact_admin_name', 'BQT Website'));
                $mail->setSubject($postData['contacts_title']);
                $mail->setMessage($this->view->render('Contact/email', $postData, false));
                $mail->send();

                $this->setMessage($this->lang->t('contact_success_content', 'Chúc mừng bạn đã gửi thông tin liên hệ thành công! Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất, xin chân thành cảm ơn!'), $this->lang->t('contact_success_title', 'Gửi thông tin thành công'));
            } catch (VSException $e) {
                $this->setErrors($e->message());

                $this->view->render('Contact/index', array(
                    'contact' => $this->model->parseEntity($this->request->post()),
                    'captcha' => $captcha['image_src'],
                ));

                return;
            }

        } else {
            $this->setErrors($this->lang->t('error_cap', 'Captcha không đúng!'));

            $captcha = $this->captcha->createCaptcha();
            VSSession::set('captcha', $captcha);

            $this->view->render('Contact/index', array(
                'contact' => $this->model->parseEntity($this->request->post()),
                'captcha' => $captcha['image_src'],
            ));
        }

        VSRedirect::to(VSRequest::vs(0));
    }
}
