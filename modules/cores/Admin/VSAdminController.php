<?php
/**
 * Class VSAdminController
 */

class VSAdminController extends VSBackendController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        /*$vsSettingModel = new VSSettingModel();
        $vsSettingModel->set('MAX_UPLOAD_IMG', 10);
        s($vsSettingModel->get('MAX_UPLOAD_IMG'));*/
        s($vsSettingModel);exit;

        $arr = $this->model->all();
        foreach ($arr as $key => $value) {
            d($value);
        }

        $arr = $this->model->find(1);
        d($arr);
        $arr = $this->model->first();
        s($arr);

        $this->model->delete($this->model->getLastRowId());

        $this->model->admin_email = 'test@vietsol.net';
        $id                       = $this->model->create();

        $this->model->admin_email = 'testabc@vietsol.net';
        $this->model->save($id);
        $this->view->make(array());
    }

    public function login()
    {
<<<<<<< .mine


























































































=======
        $postData = array('alert' => '');

        // if(VSSession::has('userid'))
        // {
        //     VSRedirect::to(VSSystem::getAdminUrl());
        // }

        if (VSRequest::has('btnLogin')) {
            try {

                loginProcess();

                VSRedirect::to(VSSystem::getAdminUrl());

            } catch (Exception $e) {
                $postData['alert'] = '<div class="alert alert-warning">' . $e->getMessage() . '</div>';
            }
        }

        if (VSRequest::has('provider')) {
            $provider_name = $_REQUEST["provider"];

            try
            {
                // inlcude HybridAuth library
                // change the following paths if necessary
                $config = ROOT_PATH . 'includes/extentions/hybridauth/config.php';
                require_once ROOT_PATH . "includes/extentions/hybridauth/Hybrid/Auth.php";

                // initialize Hybrid_Auth class with the config file
                $hybridauth = new Hybrid_Auth($config);

                // try to authenticate with the selected provider
                $adapter = $hybridauth->authenticate($provider_name);

                // then grab the user profile
                $user_profile = $adapter->getUserProfile();
            }

            // something went wrong?
             catch (Exception $e) {
                VSRedirect::to(VSSystem::getUrl() . 'admincp');
            }

            // print_r($user_profile);die();

            $email = $user_profile->email;

            if (!isset($email[4])) {
                VSRedirect::to(VSSystem::getUrl() . 'admincp');
            }

            // check if the current user already have authenticated using this provider before
            // $user_exist = get_user_by_provider_and_id( $provider_name, $user_profile->identifier );

            $loadUser = Users::get(array(
                'cache' => 'no',
                'where' => "where email='$email'",
            ));

            if (!isset($loadUser[0]['email'])) {
                $username = VSString::randText(10);

                $password = VSString::randNumber(6);

                $insertData = array(
                    'email'     => $email,
                    'username'  => $username,
                    'password'  => $password,
                    'firstname' => 'Your',
                    'lastname'  => 'Name',
                );

                try {
                    Users::makeRegister($insertData);

                    Users::makeLogin($username, $password);

                    $_SESSION["user_connected"] = true;

                    VSRedirect::to(VSSystem::getUrl() . 'admincp');
                } catch (Exception $e) {
                    $postData['alert'] = '<div class="alert alert-warning">' . $e->getMessage() . '</div>';
                }
            }

            // set the user as connected and redirect him

        }

>>>>>>> .theirs
        VSSystem::setTitle('Admin Panel');

        $this->view->make($postData);
    }

    public function postLogin()
    {
        $this->index();
    }
}
