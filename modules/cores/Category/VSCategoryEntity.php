<?php
/**
 * Class VSCategoryEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSCategoryEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__lang;
    private $__url;
    private $__data;

    public function addData($data) {
        if(!$data instanceof VSCategoryDataEntity)
            throw new VSException("Data object must be instance of VSCategoryDataEntity");

        $this->__data = $data;
    }

    public function getData() {
        return $this->__data;
    }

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
        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->__url = $url;
    }

    public function getCategoryTitle($shiftLevel=0,$levelShiftChar = "---")
    {
        if(empty($this->getTitle()) || $this->isRoot()) return 'Root';

        $level = $this->getLevel()-$shiftLevel;
        if($level < 0) $level = 0;

        return str_repeat($levelShiftChar, $level).' '.$this->getTitle();
    }
}
