<?php
/**
 * Class VSCategoryEntity
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSCategoryEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    protected $_object         = null;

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

    public function getPath()
    {
        try {
            return $this->getItemSlug();
        } catch (VSException $e) {
            return '';
        }
    }
}
