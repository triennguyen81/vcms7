<?php
class Form_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        if (!empty($args) && !empty($args[0]) && count($args) >= 2){
            $form_helper_class = 'Form_'.ucfirst(strtolower($args[0])).'_Fcrud_Helper';
            $form_helper_file = 'form-'.strtolower($args[0]).'-helper.php';
            if (!class_exists($form_helper_class) && is_file(FCRUD_TEMPLATES_PATH .'/'. $this->fcrud->template() . '/helpers/form-helper/'.$form_helper_file)){
                require_once  FCRUD_TEMPLATES_PATH .'/'. $this->fcrud->template() . '/helpers/form-helper/'.$form_helper_file;
            }
            
            if (class_exists($form_helper_class)){
                $form_helper_obj = new $form_helper_class($this->fcrud);
                $form_helper_obj->type = array_shift($args);
                
                $name = array_shift($args);
                
                $str_name = rtrim($name,'.');
                $name_ary = explode('.', $name);
                $id = '';
                if (count ( $name_ary ) > 0) {
                    foreach ( $name_ary as $k => $v ) {
                        if ($k == 0) {
                            $id = $name = $v;
                        } else {
                            $name .= '[' . $v . ']';
                            $id .= ucfirst($v);
                        }
                    }
                }
                
                $form_helper_obj->id  = $id;
                $form_helper_obj->name = $name;
                $form_helper_obj->str_name = $str_name;
                
                
                if (method_exists($form_helper_obj, 'execute')){
                    if (!empty($args) && is_array($args)){
                        return call_user_func_array(array($form_helper_obj,'execute'),$args);
                    }else{
                        return $form_helper_obj->execute();
                    }
                }
            }
            
            return '';
        }
    }
}