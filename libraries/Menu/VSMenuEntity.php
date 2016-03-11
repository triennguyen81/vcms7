<?php
/**
 * Class VSMenuEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSMenuEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    protected $_url;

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

    public function getPath() {
        $url = trim($this->getUrl(),"/");
        $path = VSPath::getInstance()->getAlias($url);

        if(empty($this->getObjectType()) || empty($this->getItemId())) {
            return $path;
        }

        try {
            $modelName = VS.ucfirst($this->getObjectType()).MODEL;
            $model = VSModel::getInstance()->load($modelName);
            $item = $model->getItem($this->getItemId());
            return $item->getItemSlug();
        }
        catch(VSException $e) {
            return $path;
        }
    }

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->_url = $url;
    }

    public function getMenuTitle($displayLevel = 0, $levelShiftChar = "--")
    {
        if (empty($this->getTitle())) {
            return "Root";
        }

        return str_repeat($levelShiftChar, $displayLevel)." ".$this->getTitle();
    }

}
