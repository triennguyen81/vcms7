<?php
class Form_Selectbox_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        
        $options = (!empty($args[0]))?$args[0]:array();
        $defaults = (!empty($args[2]))?$args[2]:array();
        
        $attrs = (!empty($args[1]))?$args[1]:array();
        if (!empty($attrs['multiple']) && $attrs['multiple'] == 'multiple'){
            $attrs['name'] = $this->name.'[]';
        }else{
            $attrs['name'] = $this->name;
        }
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        
        if(count($_POST) > 0){
            $value = $this->fcrud->get_data ( $_POST, $this->str_name );
        }else{
            $value = $defaults;
        }
        
        $str_options = '';
        foreach ($options as $k => $v){
            if (((!is_array($value) && $value.'' === $k.'') || (is_array($value) && in_array($k.'', $value))) && $value !== null){
                $str_options .= '<option value="'.$this->fcrud->h($k).'" selected="selected" >'.$this->fcrud->h($v).'</option>';
            }else{
                $str_options .= '<option value="'.$this->fcrud->h($k).'">'.$this->fcrud->h($v).'</option>';
            }  
        }
        if (!empty($this->fcrud->errors[$this->str_name])){
            return '<div class="fcrud-error"><select '.$this->attrs2str($attrs).' >'.$str_options.'</select><br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                    .'</div>';
        }else{
            return '<select '.$this->attrs2str($attrs).' >'.$str_options.'</select>';
        }
    }
}