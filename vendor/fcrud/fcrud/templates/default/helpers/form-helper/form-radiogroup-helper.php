<?php
class Form_Radiogroup_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();

        $values = array_shift($args);
        
        array_unshift($args, $this->str_name);
        array_unshift($args, 'radio');
        // attributes
        $args[2] = (!empty($args[2]))?$args[2]:array();
        
        $radio_group = '';
        if (!empty($values) && is_array($values)){
            foreach ($values as $k => $v){
                $args[2]['value'] = $k;
                $radio_group .= ' <label>'. call_user_func_array(array($this->fcrud,'form'), $args).' '.$this->fcrud->h($v). '</label> ';
            }
            
        }
        
        if (!empty($this->fcrud->errors[$this->str_name])){
            return '<div class="fcrud-error">'.$radio_group.' <br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                            .'</div>';
        }else{
            return $radio_group;
        }
    }
}