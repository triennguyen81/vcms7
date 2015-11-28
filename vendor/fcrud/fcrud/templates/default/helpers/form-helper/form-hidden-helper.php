<?php
class Form_Hidden_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        $attrs = (!empty($args[0]))?$args[0]:array();
        $attrs['name'] = $this->name;
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        $attrs['type'] = 'hidden';
        $attrs['value'] = (!empty($attrs['value']))?$attrs['value']:'';
        if (count($_POST) > 0){
            $attrs['value'] = $this->fcrud->get_data ( $_POST, $this->str_name );
        }
        
        return '<input '.$this->attrs2str($attrs).' >';
    }
}