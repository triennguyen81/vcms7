<?php

/**
 * Cross Site Request Forgery Class
 *
 */

/**
 * Instructions:
 *
 * At your form, before the submit button put:
 * <input type="hidden" name="csrf_token" value="<?= VSCsrf::makeToken(); ?>" />
 *
 * This validation needed in the controller action method to validate CSRF token submitted with the form:
 * if (!VSCsrf::isTokenValid()) {
 *      Login::logout();
 *  }
 * And that's all
 */
class VSCsrf
{

    /**
     * get CSRF token and generate a new one if expired
     *
     * @access public
     * @static static method
     * @return string
     */
    public static function makeToken()
    {

        $max_time    = 60 * 60 * 24; // token is valid for 1 day
        $stored_time = VSSession::get('csrf_token_time');
        $csrf_token  = VSSession::get('csrf_token');

        if ($max_time + $stored_time <= time() || empty($csrf_token)) {
            VSSession::set('csrf_token', md5(uniqid(rand(), true)));
            VSSession::set('csrf_token_time', time());
        }

        return VSSession::get('csrf_token');
    }

    /**
     * checks if CSRF token in session is same as in the form submitted
     *
     * @access public
     * @static static method
     * @return bool
     */
    public static function isTokenValid()
    {
        $token = VSRequest::post('csrf_token');
        return $token === VSSession::get('csrf_token') && !empty($token);
    }
}
