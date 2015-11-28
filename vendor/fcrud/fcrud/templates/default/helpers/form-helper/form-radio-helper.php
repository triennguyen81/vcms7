<?php
class Form_Radio_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        $attrs = (!empty($args[0]))?$args[0]:array();
        $attrs['name'] = $this->name;
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        $attrs['type'] = 'radio';
        $attrs['value'] = (isset($attrs['value']))?$attrs['value']:'';
        
        if (isset($attrs['value'])){
            if(count($_POST) > 0){
                unset($attrs['checked']);
            }
            $value = $this->fcrud->get_data ( $_POST, $this->str_name );
            if ($value.'' === $attrs['value'].'' && $value !== null){
                $attrs['checked'] = 'checked';
            }
        }
        
        return '<input '.$this->attrs2str($attrs).' >';
    }
}