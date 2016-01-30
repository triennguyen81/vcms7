<?php
/**
 * Class VSAdminBackendController
 */

class VSAdminBackendController extends VSControllerBackend
{
    private static $__instance = null;
    // array of throttle settings. # failed_attempts => response
    private static $default_throttle_settings = [
        3   => 600, //delay in seconds
        100 => 3600, //delay in seconds
        300 => 'captcha', //captcha
    ];

    //time frame to use when retrieving the number of recent failed logins from database
    private static $time_frame_minutes = 10;

    /**
     * GetInstance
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
        $this->model              = VSModel::getInstance()->load($this, 'VSAdminModel');
        $this->model_failed_login = VSModel::getInstance()->load($this, 'VSAdminFailedLoginModel');
    }

    public function login()
    {
        $this->view->make(array());
    }

    public function postLogin()
    {
        $valid = $this->validate->run($this->request->post(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
        ));
        if ($valid === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin');
        }
        $email    = $this->request->post('email');
        $password = $this->request->post('password');
        //Root login
        if (VSAuth::checkRootAuth($email, $password)) {
            VSSession::adminLoggedIn();
            VSRedirect::to('admin');
        }
        //Admin login
        $admin       = $this->model->getAdminByEmail($email, 1);
        $loginStatus = $this->getLoginStatus();
        if ($loginStatus['status'] == 'safe' && !empty($admin['admin_email']) && VSPassword::passwordVerify($password, $admin['admin_password'])) {
            VSSession::adminLoggedIn();
            VSRedirect::to('admin');
        }
        if ($loginStatus['status'] == 'delay') {
            $errorMsg = sprintf("Tài khoản này đã bị khóa trong %d giây!", $loginStatus['message']);
        } else {
            $loginStatus = $this->addFailedLoginAttempt($admin['admin_id'], VSString::ipAddress());
            $errorMsg    = $this->lang->t('admin_login_error', "Email hay mật khẩu không hợp lệ!");
        }

        $this->setErrors($errorMsg);
        VSRedirect::to('admin' . SLASH . 'login');
    }

    public static function logout()
    {
        VSSession::adminLoggedOut();
        VSRedirect::to('admin' . SLASH . 'login');
    }

    /**
     * Add a failed login attempt to database. returns true, or error
     * @param integer $admin_id
     * @param string $ip_address
     */
    public function addFailedLoginAttempt($admin_id, $ip_address)
    {
        //attempt to insert failed login attempt
        try {
            if(!empty($admin_id)){
                $arr = array(
                    'admin_failed_logins_admin_id'   => $admin_id,
                    'admin_failed_logins_ip_address' => $ip_address,
                );
                $result = $this->model_failed_login->insert($arr);
                return true;
            }
        } catch (PDOException $ex) {
            //return errors
            return $ex;
        }
    }

    /**
     * Get the current login status. either safe, delay, catpcha, or error
     * @param  array $options
     */
    public function getLoginStatus($options = null)
    {
        //setup response array
        $response_array = array(
            'status'  => 'safe',
            'message' => null,
        );

        //attempt to retrieve latest failed login attempts
        $latest_failed_logins           = null;
        $row                            = null;
        $latest_failed_attempt_datetime = null;
        try {
            $sql     = "SELECT MAX(admin_failed_logins_attempted_at) AS admin_failed_logins_attempted_at FROM vcms_admin_failed_logins";
            $results = $this->model_failed_login->query($sql);
            if (!empty($results[0]['admin_failed_logins_attempted_at'])) {
                //s(current($results));exit;
                $latest_failed_logins = current($results);
                $row                  = $latest_failed_logins;
                //get latest attempt's timestamp
                $latest_failed_attempt_datetime = (int) date('U', strtotime(@$row['admin_failed_logins_attempted_at']));
            }
        } catch (PDOException $ex) {
            //return error
            $response_array['status']  = 'error';
            $response_array['message'] = $ex;
        }

        //get local var of throttle settings. check if options parameter set
        if ($options == null) {
            $throttle_settings = self::$default_throttle_settings;
        } else {
            //use options passed in
            $throttle_settings = $options;
        }
        //grab first throttle limit from key
        reset($throttle_settings);
        $first_throttle_limit = key($throttle_settings);
        //s($first_throttle_limit);exit;

        //attempt to retrieve latest failed login attempts
        try {
            //get all failed attempst within time frame
            $sql                  = "SELECT * FROM vcms_admin_failed_logins WHERE admin_failed_logins_attempted_at > DATE_SUB(NOW(), INTERVAL " . self::$time_frame_minutes . " MINUTE)";
            $results              = $this->model_failed_login->query($sql);
            $number_recent_failed = count($results);
            //s($number_recent_failed);exit;
            //reverse order of settings, for iteration
            krsort($throttle_settings);

            //if number of failed attempts is >= the minimum threshold in throttle_settings, react
            if ($number_recent_failed >= $first_throttle_limit) {
                //it's been decided the # of failed logins is troublesome. time to react accordingly, by checking throttle_settings
                foreach ($throttle_settings as $attempts => $delay) {
                    //s($attempts);exit;
                    if ($number_recent_failed > $attempts) {
                        // we need to throttle based on delay
                        if (is_numeric($delay)) {
                            //find the time of the next allowed login
                            $next_login_minimum_time = $latest_failed_attempt_datetime + $delay;
                            $remaining_delay         = $next_login_minimum_time - time(); //correct
                            /*echo date("Y-m-d H:i:s", time()) . '<br>';
                            echo date("Y-m-d H:i:s", $latest_failed_attempt_datetime) . '<br>';
                            echo 'You must wait ' . ((int) $remaining_delay / 60) . ' minutes before your next login attempt';exit;*/

                            //if the next allowed login time is in the future, calculate the remaining delay
                            if (time() < $next_login_minimum_time) {
                                $remaining_delay = $next_login_minimum_time - time();
                                // add status to response array
                                $response_array['status']  = 'delay';
                                $response_array['message'] = $remaining_delay;
                            } else {
                                // delay has been passed, safe to login
                                $response_array['status'] = 'safe';
                            }

                        } else {
                            // add status to response array
                            $response_array['status'] = 'captcha';
                        }
                        break;
                    }
                }

            }
            //clear database if config set
            //attempt to delete all records that are no longer recent/relevant
            /*try {
                //get current timestamp
                $sql    = "DELETE FROM vcms_admin_failed_logins WHERE admin_failed_logins_attempted_at < DATE_SUB(NOW(), INTERVAL " . (self::$time_frame_minutes * 2) . " MINUTE)";
                $where  = array("admin_failed_logins_attempted_at" => "< DATE_SUB(NOW(), INTERVAL " . (self::$time_frame_minutes * 2) . " MINUTE)");
                $result = $this->model_failed_login->query($sql);
            } catch (PDOException $ex) {
                $response_array['status']  = 'error';
                $response_array['message'] = $ex;
            }*/
        } catch (PDOException $ex) {
            //return error
            $response_array['status']  = 'error';
            $response_array['message'] = $ex;
        }

        //return the response array containing status and message
        return $response_array;
    }

    public function index()
    {
        $list = $this->model->getAll();
        // ddd(VSString::getModuleName(VSRequest::getControllerName()));

        $this->view->make(array(
            'list' => $list,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'admin_email'            => 'required|valid_email',
            'admin_first_name'       => 'required',
            'admin_password'         => 'required|min_len,6',
            'admin_confirm_password' => 'required|min_len,6',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin');
        }

        if (!empty($this->model->getAdminByEmail($data['admin_email']))) {
            $errorMsg = $this->lang->t('admin_exist_error', "Admin này đã tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        if (!$this->model->insertAdmin($data)) {
            $errorMsg = $this->lang->t('admin_insert_error', "Có lỗi xảy ra trong quá trình thêm dữ liệu Admin!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $msg = $this->lang->t('admin_add_success', "Thêm Admin mới thành công!");
        $this->setMessage($msg);
        VSRedirect::to('admin');
    }

    public function edit()
    {
        $id   = $this->request->vs(2);
        $list = $this->model->getAll();
        $item = $this->model->getAdmin($id);

        if (!$item) {
            $errorMsg = $this->lang->t('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $data             = $item->getMappingData();
        $data['admin_id'] = $item->getId();
        $this->view->render('admin/index', array(
            'list' => $list,
            'data' => $data,
            'edit' => true,
        ));
    }

    public function postEdit()
    {
        $id   = $this->request->post('admin_id');
        $list = $this->model->getAll();
        $item = $this->model->getAdmin($id);

        if (!$item) {
            $errorMsg = $this->lang->t('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $data = $this->validate->run($this->request->post(), array(
            'admin_email'      => 'required|valid_email',
            'admin_first_name' => 'required',
        ));
        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        if (!empty($this->model->getOthersAdminByEmail($data['admin_email'], $item->getId()))) {
            $errorMsg = $this->lang->t('admin_exist_error', "Admin này đã tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        if (!$this->model->updateAdmin($item->getId(), $data)) {
            $errorMsg = $this->lang->t('admin_update_error', "Có lỗi xảy ra trong quá trình cập nhật dữ liệu Admin!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $msg = sprintf($this->lang->t('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
            $item->getEmail(), $item->getId());
        $this->setMessage($msg);
        $this->model->reset();
        VSRedirect::to('admin');
    }

    public function delete()
    {
        $id       = $this->request->vs(2);
        $item     = $this->model->getAdmin($id);
        $list     = $this->model->getAll();
        $errorMsg = "";
        if (!$item) {
            $errorMsg = $this->lang->t('admin_not_exist', "Admin mà bạn muốn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $adminEmail = $item->getEmail();
        if (!$this->model->deleteAdmin($id)) {
            $errorMsg = sprintf($this->lang->t('admin_delete_error', "Có lỗi xảy ra trong quá trình xoá Admin %s (#%d)!"),
                $adminEmail, $item->getId());
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $msg = sprintf($this->lang->t('admin_delete_success', "Admin %s (#%d) đã được xoá thành công!"),
            $adminEmail, $item->getId());
        $this->setMessage($msg);
        VSRedirect::to('admin');
    }

}
