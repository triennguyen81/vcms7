<?php
abstract class Fcrud_Helper{
    public $type;
    public $id;
    public $name;
    public $str_name;
    protected $fcrud;
    
    public function __construct(& $fcrud){
        $this->fcrud = & $fcrud;
    }
    
    public function attrs2str($attrs = array()) {
        $str = '';
        foreach ( $attrs as $key => $value ) {
            if ($key == 'value') {
                if (is_array ( $value )) {
                    $value = htmlspecialchars ( implode ( ',', $value ), ENT_QUOTES );
                } else {
                    $value = htmlspecialchars ( $value, ENT_QUOTES );
                }
            }
            $str .= $key . '="' . $value . '" ';
        }
    
        return $str;
    }
}