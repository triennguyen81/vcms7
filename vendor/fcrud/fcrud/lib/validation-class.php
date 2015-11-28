<?php
class Fcrud_Validation{
    protected $data = array();
    protected $rules = array();
    private $fcrud = null;
    public $errors = array();
    public $messages = array();
    
    public function __construct(){}
    
    public function fcrud($fcrud = null){
        if ($fcrud === null){
            return $this->fcrud;
        }else{
            $this->fcrud = $fcrud;
        }
    }
    
    public function data($data = null){
        if ($data === null){
            return $this->data;
        }else{
            if (!empty($data) && is_array($data)){
                $this->data = $data;
            }

            return $this;
        }
    }
    
    public function rule($field, $rule){
        if (!is_array($this->rules)){
            $this->rules = array();
        }
        $this->rules[$field] = $rule;
        
        return $this;
    }
    
    public function rules($rules = null){
        if ($rules === null){
            return $this->rules;
        }else{
            if (!empty($rules) && is_array($rules)){
                $this->rules = $rules;
            }

            return $this;
        }
    }
    
    public function validate($data = array(), $rules = array()){
        if (!empty($data) && is_array($data)){
            $this->data = $data;
        }
        if (!empty($rules) && is_array($rules)){
            $this->rules = $rules;
        }
        
        if (!empty($this->rules) && is_array($this->rules)){
            foreach ($this->rules as $field => $rules){
                $rules = explode('|', $rules);
                $index = 0;
                foreach ($rules as $rule){
                    $method = null;
                    $param = null;
                    if(strstr($rule, ',') !== false){
                        $rule   = explode(',', $rule);
                        $method = 'validate_'.$rule[0];
                        $method1 = $rule[0];
                        $param  = $rule[1];
                        $rule   = $rule[0];
                    }else{
                        $method = 'validate_'.$rule;
                        $method1 = $rule;
                    }
                    
                    
                    $method = str_replace('-','_',$method);
                    if(method_exists($this, $method) && is_callable(array($this, $method))){
                        $result = $this->$method($field,$param);
                        if(is_string($result)){
                            $this->errors[$field][] =  sprintf((!empty($this->messages[$field][$index]))?$this->messages[$field][$index]:$result, $this->fcrud->field_label($field)); 
                            break;
                        }
                    }else if ($this->fcrud != null && method_exists($this->fcrud, $method1) && is_callable(array($this->fcrud, $method1))){
                        $result = $this->fcrud->$method1($this->data,$field,$param);
                        if(is_string($result)){
                            $this->errors[$field][] = sprintf((!empty($this->messages[$field][$index]))?$this->messages[$field][$index]:$result, $this->fcrud->field_label($field));
                            break;
                        }
                    }else if (function_exists($method1) && is_callable($method1)){
                        $result = $method1($this->data,$field,$param);
                        if(is_string($result)){
                            $this->errors[$field][] = sprintf((!empty($this->messages[$field][$index]))?$this->messages[$field][$index]:$result, $this->fcrud->field_label($field));
                            break;
                        }
                    }else{
                        throw new Exception("Validation method '$method' does not exist.");
                    }
                    $index++;
                }
            }
        }
        
        return (!empty($this->errors))?false:true;
        
    }
    
    protected function validate_required($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if($data !== null && $data !== ''){
            return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field is required.'));
        }
    }
    
    /*protected function validate_recaptcha($field,$param = null){
        if (!function_exists('recaptcha_get_html')){
            require LIB_PATH.'/recaptcha/recaptchalib.php';
        }
        if (KLoad::option()->settings['general']['recaptcha'] != 'yes'){
            return true;
        }
        $privatekey = KLoad::option()->settings['general']['recaptcha_secret_key'];
        $resp = recaptcha_check_answer ($privatekey, $_SERVER["REMOTE_ADDR"], $_POST["recaptcha_challenge_field"], $_POST["recaptcha_response_field"]);
        
        if ($resp->is_valid) {
            return true;
        }else{
            return 'Incorrect captcha';
        }
        
    }*/
    
    protected function validate_alpha($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^\pL+$/u";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field may only contain alphabetical characters.'));
        }
    }
    
    protected function validate_alpha_space($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[A-Za-z ]*$/";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field may only contain alphabetical characters &amp; space'));
        }
    }
    
    protected function validate_alpha_numeric($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[\p{Ll}\p{Lm}\p{Lo}\p{Lt}\p{Lu}\p{Nd}]+$/mu";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field may only contain alpha-numeric characters.'));
        }
    }
    
    protected function validate_alpha_dash($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^([-a-z0-9_-])+$/i";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field may only contain alpha-numeric characters, underscores, and dashes.'));
        }
    }
    
    protected function validate_email($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[a-z0-9!#$%&'*+\/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+\/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+(?:[a-z]{2,4}|museum|travel)$/i";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a valid email address.'));
        }
    }
    
    protected function validate_url($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = '/^(?:(?:https?|ftps?|file|news|gopher):\\/\\/)?(?:(?:(?:25[0-5]|2[0-4]\d|(?:(?:1\d)?|[1-9]?)\d)\.){3}(?:25[0-5]|2[0-4]\d|(?:(?:1\d)?|[1-9]?)\d)'
                        . '|(?:[0-9a-z]{1}[0-9a-z\\-]*\\.)*(?:[0-9a-z]{1}[0-9a-z\\-]{0,62})\\.(?:[a-z]{2,6}|[a-z]{2}\\.[a-z]{2,6})'
                        . '(?::[0-9]{1,4})?)(?:\\/?|\\/[\\w\\-\\.,\'@?^=%&:;\/~\\+#]*[\\w\\-\\@?^=%&\/~\\+#])$/i';
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a valid URL.'));
        }                        
    }
    
    protected function validate_numeric($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        if (is_numeric($data)){
           return true ;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain only numeric characters.'));
        }
    }
    
    protected function validate_decimal($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[\-+]?[0-9]+\.[0-9]+$/";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a decimal number.'));
        }
    }
    
    protected function validate_integer($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[\-+]?[0-9]+\.[0-9]+$/";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain an integer.'));
        }
    }
    
    protected function validate_natural($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^[1-9][0-9]*$/";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain only positive numbers.'));
        }
    }
    
    protected function validate_natural_no_rezo($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $regex = "/^(?:0|[1-9][0-9]*)$/";
        if ($this->check($data,$regex)){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a number greater than zero.'));
        }
    }
    
    protected function validate_greater_than($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        if (is_numeric($data,$regex) && is_numeric($param) && $data > $param){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a number greater than %s.'));
        }
    }
    
    protected function validate_less_than($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        if (is_numeric($data,$regex) && is_numeric($param) && $data < $param){
           return true;
        }else{
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field must contain a number less than %s.'));
        }
    }
    
    protected function validate_min_length($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $return = false;
        if (preg_match("/[^0-9]/", $param)){
			$return = false;
		}else{
    		if (function_exists('mb_strlen')){
    			if(mb_strlen($data) < $param){
    			    $return = false;
    			}else{
        			$return = true;
    			} 
    		}else{
    		    if ((strlen($data) < $param)){
    		        $return = false;
    		    }else{
    		        $return = true;
    		    }
    		}
		}
		
		if ($return == false){
		    return $this->fcrud->h($this->fcrud->apply_lang('The %s field must be at least $param characters in length.'));
		}

		return $return;
    }
    
    protected function validate_max_length($field,$param = null){
        $data = $this->fcrud->get_data($this->data,$field);
        if (empty($data)) return true;
        $return = false;
        if (preg_match("/[^0-9]/", $param)){
            $return = false;
        }else{
            if (function_exists('mb_strlen')){
                if(mb_strlen($data) > $param){
                    $return = false;
                }else{
                    $return = true;
                }
            }else{
                if ((strlen($data) > $param)){
                    $return = false;
                }else{
                    $return = true;
                }
            }
        }
        
        if ($return == false){
            return $this->fcrud->h($this->fcrud->apply_lang('The %s field can not exceed $param characters in length.'));
        }
        
        return $return;
    }
    
    private function check($check, $regex) {
		if (is_string($regex) && preg_match($regex, $check)) {
			return true;
		}
		return false;
	}
    
}