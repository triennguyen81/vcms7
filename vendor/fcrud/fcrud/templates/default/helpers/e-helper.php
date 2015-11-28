<?php
class E_Fcrud_Helper extends Fcrud_Helper{
    public function execute($str,$h = false){
        if ($h == true){
            $str = $this->fcrud->h($str);
        }
        echo $str;
    }
}