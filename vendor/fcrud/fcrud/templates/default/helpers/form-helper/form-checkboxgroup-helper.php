<?php
class Form_Checkboxgroup_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();

        $values = array_shift($args);
        
        array_unshift($args, $this->str_name.'.');
        array_unshift($args, 'checkbox');
        // attributes
        $args[2] = (!empty($args[2]))?$args[2]:array();
        
        $checkbox_group = '';
        if (!empty($values) && is_array($values)){
            foreach ($values as $k => $v){
                $args[2]['value'] = $k;
                $checkbox_group .= ' <label>'. call_user_func_array(array($this->fcrud,'form'), $args).' '.$this->fcrud->h($v). '</label> ';
            }
            
        }
        
        if (!empty($this->fcrud->errors[$this->str_name])){
            return '<div class="fcrud-error">'.$checkbox_group.' <br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                            .'</div>';
        }else{
            return $checkbox_group;
        }
    }
}