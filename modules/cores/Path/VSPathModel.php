<?php
/**
 * Class VSPathModel
 */

class VSPathModel extends VSPath
{
    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    public function getHelper() {
        if(!empty($this->__helper)) return $this->__helper;

        $helperPath = $this->__getHelperPath();
        $helperData = $this->get(array(),array(
            $this->_fieldPrefix.'path' => $helperPath,
            $this->_fieldPrefix.'status' => 1
        ));

        $helper = $this->_entity->init(current($helperData));
        $this->__helper = $helper;

        return $helper;
    }

    private function __getHelperPath() {
        if(!empty($this->__helperPath)) return $this->__helperPath;

        $vsPath = trim(VSRequest::vs(),"/");
        $pathParts = array_slice(explode("/",$vsPath),0,2);
        $helperPath = implode("/",$pathParts);

        $this->__helperPath = $helperPath;

        return $helperPath;
    }

    public function hasContent() {
        if(!empty($this->__helper)) return true;

        $helperPath = $this->__getHelperPath();

        try {
            $result = $this->count($this->_fieldPrefix."path='".$helperPath."' AND ".$this->_fieldPrefix.'status=1');
            if($result > 0) return true;
            return false;
        }
        catch(Exception $e) {
            return false;
        }
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix.'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix.'real';

        $pathData = $this->getPaging($elms);
        $paths = array();
        foreach ($pathData as $k => $v) {
            $path = clone $this->_entity->init($v);
            $paths[$path->getId()] = $path;
        }

        $this->_items = array_merge($paths,$this->_items);

        return $paths;
    }
}
