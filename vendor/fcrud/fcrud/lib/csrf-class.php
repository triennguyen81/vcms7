<?php
class Fcrud_Csrf {
    private $fcrud_id;
    public function __construct($fcrud_id){
        $this->fcrud_id = $fcrud_id;
    }
    public function token($key = '') {
        $token = sha1 (uniqid().$key);
        $csrf = (isset($_SESSION[$this->fcrud_id]) && is_array($_SESSION[$this->fcrud_id])) ? $_SESSION[$this->fcrud_id] : array ();
        $csrf ["_token{$key}"] = $token;
        $_SESSION[$this->fcrud_id] = $csrf;
        
        return $token;
    }
    
    public function validate($token, $key = '') {
        if (empty($token)) return false;
        if (is_array ( $token )) {
            $result = true;
            foreach ( $token as $k => $value ) {
                if (! $this->_validate ( $value, $key . $k)) {
                    $result = false;
                    break;
                }
            }
            return $result;
        } else {
            return $this->_validate ( $token, $key);
        }
    }
    
    private function _validate($token, $key = '') {
        $csrf = (isset($_SESSION[$this->fcrud_id]) && is_array($_SESSION[$this->fcrud_id])) ? $_SESSION[$this->fcrud_id] : array ();
        if (! isset ( $csrf ["_token{$key}"] )) {
            return false;
        }
        if ($csrf ["_token{$key}"] != $token) {
            return false;
        }
        
        return true;
    }
    
    public function remove($key){
        $csrf = (isset($_SESSION[$this->fcrud_id]) && is_array($_SESSION[$this->fcrud_id])) ? $_SESSION[$this->fcrud_id] : array ();
        $csrf ["_token{$key}"] = null;
        $_SESSION[$this->fcrud_id] = array_filter ( $csrf );
    }
}