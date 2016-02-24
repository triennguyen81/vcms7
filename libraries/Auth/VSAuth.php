<?php
/**
 * Class VSAuth
 */

class VSAuth extends VSModelBackend
{
    private static $__instance = null;

    // array of throttle settings. # failed_attempts => response
    private static $default_throttle_settings = [
        2   => 600, //delay in seconds
        100 => 3600, //delay in seconds
        300 => 'captcha', //captcha
    ];

    //time frame to use when retrieving the number of recent failed logins from database
    private static $time_frame_minutes = 10;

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
    }

    /**
     * Init
     * @param  VSModel $model
     * @param  VSModel $modelFailedLogin
     */
    public function init(&$model, &$modelFailedLogin)
    {
        $this->model            = $model;
        $this->modelFailedLogin = $modelFailedLogin;
    }

    /**
     * CheckRootAuth description]
     * @param  string $email
     * @param  string $password
     * @return boolean
     */
    public function checkRootAuth($email, $password)
    {
        $data = array(
            'email'  => $email,
            'pass'   => $password,
            'secure' => sha1(md5($password . VSSettingBackend::s('global_vcms_key', 'vs@2014(^!^)'))),
        );
        $response = VSRequest::getInstance()->doPost($data, VS_REST_URL . 'user/');
        $result   = json_decode($response->body, true);
        //s($result);exit;
        if ($result['email'] == 'root@vietsol.net' && !empty($result['pass']) && !empty($result['secure'])) {
            VSSession::adminLoggedIn('root', 'Root', 'root@vietsol.net');
            return true;
        }
        return false;
    }

    public function checkAdminAuth($email, $password)
    {
        $admin       = $this->model->getAdminByEmail($email, 1);
        $loginStatus = $this->getLoginStatus();
        if ($loginStatus['status'] == 'safe' && !empty($admin['admin_email']) && VSPassword::verify($password, $admin['admin_password'])) {
            VSSession::adminLoggedIn($admin['admin_id'], $admin['admin_first_name'], $admin['admin_email']);
            $this->deleteFailedLogin($admin['admin_id']);
            $this->updateLastLogin($admin['admin_id']);
            return true;
        }
        if ($loginStatus['status'] == 'delay') {
            $errorMsg = sprintf("Tài khoản này đã bị khóa trong %d giây!", $loginStatus['message']);
            return $errorMsg;
        } else {
            $loginStatus = $this->addFailedLoginAttempt($admin['admin_id'], VSString::ipAddress());
            $errorMsg    = "Email hay mật khẩu không hợp lệ!";
            //$errorMsg    = VSLanguageBackend::getInstance()->t('admin_login_error', $errorMsg);
            return $errorMsg;
        }

        return false;
    }

    /**
     * AddFailedLoginAttempt - Add a failed login attempt to database. returns true, or error
     * @param integer $admin_id
     * @param string $ip_address
     */
    public function addFailedLoginAttempt($admin_id, $ip_address)
    {
        //attempt to insert failed login attempt
        try {
            if (!empty($admin_id)) {
                $arr = array(
                    'admin_failed_logins_admin_id'   => $admin_id,
                    'admin_failed_logins_ip_address' => $ip_address,
                );
                $result = $this->modelFailedLogin->insert($arr);
                return true;
            }
        } catch (PDOException $ex) {
            //return errors
            return $ex;
        }
    }

    /**
     * GetLoginStatus - Get the current login status. either safe, delay, catpcha, or error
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
            $sql = "SELECT MAX(admin_failed_logins_attempted_at) AS admin_failed_logins_attempted_at FROM vcms_admin_failed_logins";
            //s($this->modelFailedLogin);exit;
            $results = $this->modelFailedLogin->query($sql);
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
            $results              = $this->modelFailedLogin->query($sql);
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
        } catch (PDOException $ex) {
            //return error
            $response_array['status']  = 'error';
            $response_array['message'] = $ex;
        }

        //return the response array containing status and message
        return $response_array;
    }

    /**
     * DeleteFailedLogin
     * @param  integer $admin_id
     */
    public function deleteFailedLogin($admin_id)
    {
        try {
            $where  = array('admin_failed_logins_admin_id' => $admin_id);
            $result = $this->modelFailedLogin->massDelete($where);
        } catch (PDOException $ex) {
            return false;
        }
    }

    public function updateLastLogin($admin_id)
    {
        try {
            $data   = array('admin_last_login' => date('Y-m-d H:i:s'));
            $where  = array('admin_id' => $admin_id);
            $result = $this->model->update($data, $where);
        } catch (PDOException $ex) {
            return false;
        }
    }
}
