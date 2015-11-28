<?php
class Form_Tinymce_Fcrud_Helper extends Fcrud_Helper{
    public function execute(){
        $args = func_get_args();
        $attrs = (!empty($args[0]))?$args[0]:array();
        $attrs['name'] = $this->name;
        $attrs['id'] = (!empty($attrs['id']))?$attrs['id']:$this->id;
        $attrs['height'] = (!empty($attrs['height']))?$attrs['height']:'350';
        unset($attrs['type']);
        $value = (!empty($attrs['value']))?$attrs['value']:'';
        unset($attrs['value']);
        if (count($_POST) > 0){
            $value = $this->fcrud->get_data ( $_POST, $this->str_name );
        }
$script = '

<script type="text/javascript">
$(document).ready(function(){
tinymce.init({
    height : '.$attrs['height'].',
    selector: "#'.$attrs['id'].'",
    plugins: [
        "advlist autolink lists link image charmap print preview anchor",
        "searchreplace visualblocks code fullscreen",
        "insertdatetime media table  paste"
    ],
    toolbar: "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
});
});
</script>
        
';
        if (!empty($this->fcrud->errors[$this->str_name])){
            return $script.'<div class="fcrud-error"><textarea '.$this->attrs2str($attrs).' >'.$this->fcrud->h($value).'</textarea><br>'
                    .'<span class="fcrud-help-block">'.implode('<br>', $this->fcrud->errors[$this->str_name]).'</span>'
                    .'</div>';
        }else{
            return $script.'<textarea '.$this->attrs2str($attrs).' >'.$this->fcrud->h($value).'</textarea>';
        }
    }
}