<?php
/**
 * Class VSHelperModel
 */

class VSHelperModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'helpers';
    protected $_primaryKey  = 'helpers_id';
    protected $_fieldPrefix = 'helpers_';
    private $__helperPath   = '';
    private $__helper       = null;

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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getHelper()
    {
        if (!empty($this->__helper)) {
            return $this->__helper;
        }

        $helperPath = $this->__getHelperPath();
        $helperData = $this->get(array(), array(
            $this->_fieldPrefix . 'path'   => $helperPath,
            $this->_fieldPrefix . 'status' => 1,
        ));

        $helper         = $this->_entity->init(current($helperData));
        $this->__helper = $helper;

        return $helper;
    }

    private function __getHelperPath()
    {
        if (!empty($this->__helperPath)) {
            return $this->__helperPath;
        }

        /*$vsPath = trim(VSRequest::vs(),'/');
        $pathParts = array_slice(explode('/',$vsPath),0,2);
        $helperPath = implode('/',$pathParts);

        $this->__helperPath = $helperPath;

        return $helperPath;*/
        return $this->__helperPath = trim(VSRequest::vs(), '/');
    }

    public function hasContent()
    {
        if (!empty($this->__helper)) {
            return true;
        }

        $helperPath = $this->__getHelperPath();

        try {
            $result = $this->count($this->_fieldPrefix . 'path=' . $this->doQuote($helperPath) . ' AND ' . $this->_fieldPrefix . 'status=1');
            if ($result > 0) {
                return true;
            }

            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix . 'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix . 'path';

        $helperData = $this->getPagingData($elms);
        $helpers    = array();
        foreach ($helperData as $k => $v) {
            $helper                    = clone $this->_entity->init($v);
            $helpers[$helper->getId()] = $helper;
        }

        $this->_items = array_merge($helpers, $this->_items);

        return $helpers;
    }
}
