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
            'emails_email' => 'required|valid_email',
        ), false);
        $postData = $this->model->validate($postData['emails_email']);
        if (empty($postData)) {
            VSRedirect::to("/");
        }
        try {
            $this->model->add($postData);
        } catch (VSException $e) {
            return;
        }
        VSRedirect::to("/");
    }
}
