<?php
/**
 * Class VSException
 * An inherit class of PHP Exception to handle exception for VCMS.
 * @category Library
 * @package Exception
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSException extends Exception {
    private $__exceptionKey;
    private $__lang;
    protected $_vars;

    public function __construct($msg,$key=null) {
        parent::__construct($msg);

        if(!empty($key))
            $this->__exceptionKey = $key;

        if(defined('VS_ADMIN'))
            $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();

        $numArgument = func_num_args();
        if($numArgument > 2) {
            $arguments = array_slice(func_get_args(),2);
            foreach($arguments as $argument) {
                $this->_vars[] = $argument;
            }
        }

        if(ERROR_LOG) {
            VSDebug::logError($this->getMessage());
            VSDebug::logError($this->getTraceAsString());
        }
    }

    /**
     * Get VSException message applied VSLanguage translation
     * @return string - VSException message
     */
    public function message() {
        if(!empty($this->__exceptionKey)) {
            $msg = $this->__lang->t($this->__exceptionKey,$this->getMessage());
            if(!empty($this->_vars)) {
                $strEval = '$msg = sprintf($msg,$this->_vars['.implode('],$this->_vars[',array_keys($this->_vars)).']);';
                eval($strEval);
            }
        }
        else $msg = $this->getMessage().": ".$this->getLine();

        if(DEBUG_TRACE) $msg .= '<br />'.nl2br($this->getTraceAsString());

        return $msg;
    }

    public static function deprecated($method, $alternate = null, $version = '7.5') {
        $message = $method.' - This function is deprecated from VCMS '.$version;
        if(null === $alternate) $message .= 'No need to use this anymore';
        else $message .= '. Please use '.$alternate.' instead';

        throw new self($message);
    }
}
