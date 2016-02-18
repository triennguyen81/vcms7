<?php
/**
 * Class VSMenuEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSMenuEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    protected $_key;
    protected $_objectType;
    protected $_title;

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
        // Initialize as root item
        parent::__construct();
    }

    public function setKey($key = "menu_key")
    {
        $this->_key = $key;
        return true;
    }

    public function setObjectType($objectType = "menus")
    {
        $this->_objectType = $objectType;
        return true;
    }

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->_url = $url;
    }

    public function setTitle($title)
    {
        $this->_title = $title;
        return true;
    }

    public function getTitle($displayLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->_title)) {
            return "Root";
        }

        return str_repeat($levelShiftChar, $displayLevel) . $this->_title;
    }

}
