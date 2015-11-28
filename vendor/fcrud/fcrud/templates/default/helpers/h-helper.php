<?php
class H_Fcrud_Helper extends Fcrud_Helper{
    public function execute($str){
        return str_replace(array('[',']'), array('&#91;','&#93;'), htmlspecialchars($str, ENT_QUOTES));
    }
}