<?php
/**
 * Class VSUserPublicJson
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */

class VSUserPublicJson extends VSControllerPublic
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
        $this->model         = VSModel::load('User');
    }

    /**
     * Return the logged in user data.
     * @return array
     */
    public function me() {
        $user = VSUserLoginHandler::getUser();

        if(!VSUserLoginHandler::isLoggedIn()) {
            return [
                'status' => false,
                'message' => $this->lang->t('user_not_logged_in', 'Chưa đăng nhập'),
                'html' => $this->view->render('User/Json/notloggedin',[], false)
            ];
        }

        $data = VSArray::removeKeys($user->toArray(),['password','status']);
        $data['gender'] = [
            'text' => VSUserGender::TYPE[$data['gender']],
            'value' => $data['gender']
        ];

        if(VSModule::checkInstall('Location')) {
            $modelLocation = VSModel::load('Location');
            $locController = $modelLocation->getAPIController();

            if(isset($data['province']) && $data['province']){
				$data['province'] = [
					'id' => $data['province'],
					'name' => $locController->getArea($data['province'])->__toString()
				];
			}
			if(isset($data['district']) && $data['district']){
				$data['district'] = [
					'id' => $data['district'],
					'name' => $locController->getArea($data['district'])->__toString()
				];
			}
			if(isset($data['ward']) && $data['ward']){
				$data['ward'] = [
					'id' => $data['ward'],
					'name' => $locController->getArea($data['ward'])->__toString()
				];
			}
        }

        $data['html'] = $this->view->render('User/Json/loggedin', ['user' => $user], false);

        return $data;
    }
}
