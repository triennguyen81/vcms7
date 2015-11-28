<?php
class Form_Textarea_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        $attrs = (!empty($args[0]))?$args[0]:array();
        $attrs['name'] = $this->name;
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        unset($attrs['type']);
        $value = (!empty($attrs['value']))?$attrs['value']:'';
        unset($attrs['value']);
        if (count($_POST) > 0){
            $value = $this->fcrud->get_data ( $_POST, $this->str_name );
        }
        if (!empty($this->fcrud->errors[$this->str_name])){
            return '<div class="fcrud-error"><textarea '.$this->attrs2str($attrs).' >'.$this->fcrud->h($value).'</textarea><br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                    .'</div>';
        }else{
            return '<textarea '.$this->attrs2str($attrs).' >'.$this->fcrud->h($value).'</textarea>';
        }
    }
}