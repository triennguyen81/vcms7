<?php
/**
 * Class VSRatePublicController
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */

class VSRatePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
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

        $this->model = VSModel::load($this);
    }

    /**
     * Check login.
     */
    public function checkLogin()
    {
        $modelUser = VSModel::load('User');
        if (!($user = $modelUser->getLoggedIn())) {
            throw new VSException($this->lang->t('global_require_login', 'Bạn cần phải đăng nhập để thực hiện chức năng yêu cầu'));
        }

        return $user;
    }

    public function postLike()
    {
        VSJson::process(function () {
            $user = $this->checkLogin();
            $data = array(
                'user_id'     => $user->getId(),
                'type'        => VSRateType::LIKE,
                'object_type' => $this->request->post('object'),
                'object_id'   => $this->request->post('object_id'),
            );

            $this->model->start();
            $this->model->add($data);
            $this->model->end();
        });
    }
}
