<?php
/**
 * Class VSMenuEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSMenuEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__url;
    private $__title;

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

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->__url = $url;
    }

    public function getMenuTitle($displayLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->getTitle())) {
            return "Root";
        }

        return str_repeat($levelShiftChar, $displayLevel) . $this->getTitle();
    }

}
