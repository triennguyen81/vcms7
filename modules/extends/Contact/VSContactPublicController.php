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

        echo "<img src='" . $_SESSION['captcha']['image_src'] . "'/>";exit;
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

            if ($postData === false) {
                $_SESSION['captcha'] = $this->captcha->createCaptcha();
                $error               = $this->validate->getErrors($this);
                $this->view->render('Contact/index', array(
                    'contact' => $this->model->getEntity($this->request->post()),
                    'error'   => $error,
                    'captcha' => $_SESSION['captcha']['image_src'],
                ));

                return;
            }

            try {
                $this->model->add($postData);

                $_SESSION['captcha'] = $this->captcha->createCaptcha();

                $this->view->render('Contact/index', array(
                    'success' => true,
                    'captcha' => $_SESSION['captcha']['image_src'],
                ));
            } catch (VSException $e) {
                $error = $e->message();

                $this->view->render('Contact/index', array(
                    'contact' => $this->model->getEntity($this->request->post()),
                    'error'   => $error,
                ));

                return;
            }

        } else {
            $_SESSION['captcha'] = $this->captcha->createCaptcha();

            $error = array('er' => $this->lang->t('error_cap', 'Captcha không đúng!'));

            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                'error'   => $error,
                'captcha' => $_SESSION['captcha']['image_src'],
            ));
        }
    }
}
