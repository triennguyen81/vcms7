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
        $this->view->make();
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
            // $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Contact/index', array(
                'contact' => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
    }
}
