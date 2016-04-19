<?php
/**
 * Class VSContactPublicController
 */

class VSContactPublicController extends VSControllerPublic
{
    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
    }

    public function index()
    {
        $this->view->make(array(
                'contact_content'=>VSLanguagePublic::getInstance()->t('contact_content'),
            ));
    }

    public function postIndex()
    {
        $postData = $this->validate->run($this->request->post(), array(
            'contacts_name'    => 'required',
            'contacts_phone'   => 'required',
            'contacts_email'   => 'required|valid_email',
            'contacts_title'   => 'required',
            'contacts_content' => 'required',
        ));

        if ($postData === false) {

            $error=$this->validate->getErrors($this);
            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                'error'   => $error,
            ));
            return;
        }

        try {
            $this->model->add($postData);
            $this->view->render('Contact/index', array(
                'success' => true
            ));
        } catch (VSException $e) {
            $error=$e->message();
             $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
                'error'   => $error,
            ));
            return;
        }

    }
}
