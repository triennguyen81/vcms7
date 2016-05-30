<?php
/**
 * Class VSUserPublicController
 */

class VSUserPublicController extends VSControllerPublic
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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function postRegister()
    {
        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        $this->validate->run($postData,
            array(
                'name'             => 'required',
                'password'         => 'required',
                'confirm_password' => 'required',
                'birthday'         => 'date',
            )
        );

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('user/form', array(
                'data'  => $this->model->getEntity($this->request->post()),
                'error' => true,
            ));
            return;
        }

        ddd($postData, $this->validate->getErrors($this));
    }
}
