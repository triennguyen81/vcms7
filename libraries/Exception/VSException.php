<?php

class VSException extends Exception {
    private $__exceptionKey;
    private $__lang;
    private $__log;

    public function __construct($msg,$key=null,$log=false) {
        parent::__construct($msg);

        if(!empty($key))
            $this->__exceptionKey = $key;
        else $log = true;

        $this->__lang = VSLanguageBackend::getInstance();
        $this->__log = $log;
    }

    /**
     * Get VSException message applied VSLanguage translation
     * @return string - VSException message
     */
    public function message() {
        if(!empty($this->__exceptionKey))
            $msg = $this->__lang->t($this->__exceptionKey,$this->getMessage());
        else $msg = $this->getMessage().": ".$this->getLine();

        return $msg;
    }
}
