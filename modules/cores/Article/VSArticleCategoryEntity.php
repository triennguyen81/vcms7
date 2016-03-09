<?php
/**
 * Class VSArticleCategoryEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSArticleCategoryEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__lang;
    private $__url;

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

    public function getCategoryTitle($displayLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->getTitle())) {
            return "Root";
        }

        return str_repeat($levelShiftChar, $displayLevel - 1) . $this->getTitle();
    }
}
