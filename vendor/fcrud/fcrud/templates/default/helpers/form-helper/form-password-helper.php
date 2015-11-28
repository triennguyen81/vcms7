<?php
class Form_Password_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        $attrs = (!empty($args[0]))?$args[0]:array();
        $attrs['name'] = $this->name;
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        $attrs['type'] = 'password';
        $attrs['value'] = (!empty($attrs['value']))?$attrs['value']:'';
        if (count($_POST) > 0){
            $attrs['value'] = $this->fcrud->get_data ( $_POST, $this->str_name );
        }
        if (!empty($this->fcrud->errors[$this->str_name])){
            return '<div class="fcrud-error"><input '.$this->attrs2str($attrs).' ><br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                    .'</div>';
        }else{
            return '<input '.$this->attrs2str($attrs).' >';
        }
    }
}