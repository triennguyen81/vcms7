<?php
/**
 * Class VSAdminLoginController
 */

class VSAdminLoginController extends VSController
{
    public $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new VSAdminModel();
        $this->index();
    }

    public function index()
    {
        $postData = array('alert' => '');

        VSModel::load('admincp/login');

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

        VSSystem::setTitle('Admin Panel');

        //VSView::make('headNonSB');
        $this->view->make($this, 'login', $postData);
        //VSView::make('footerNonSB');
    }
}
