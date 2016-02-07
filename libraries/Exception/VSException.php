<?php

class VSException extends Exception {
    private $__exceptionKey;
    private $__lang;

    public function __construct($msg,$key=null) {
        parent::__construct($msg);

        if(!empty($key))
            $this->__exceptionKey = $key;

        $this->__lang = VSLanguageBackend::getInstance();
    }

    /**
     * Get VSException message applied VSLanguage translation
     * @return string - VSException message
     */
    public function message() {
        if(!empty($this->__exceptionKey))
            $msg = $this->__lang->t($this->__exceptionKey,$this->getMessage());
        else $msg = $this->getMessage();

        return $msg;
    }
}
