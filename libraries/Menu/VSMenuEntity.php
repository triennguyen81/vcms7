<?php
/**
 * Class VSMenuEntity
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */
// require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSMenuEntity extends VSBinaryTreeEntity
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

    public function getItemSlug($returnModuleSlug = true) {
        return $this->getPath();
    }

    /**
     * Getting object of menu, in somecase to access its data.
     * @return instance of VSEntity - object linked by menu.
     */
    public function getObject()
    {
        if ($this->_object instanceof VSEntity) {
            return $this->_object;
        }

        try {
            $objectType = $this->getObjectType();
            // Special case
            if ($objectType == 'CustomLink') {
                $modelName = "VSMenuModel";
                $menuModel = VSModel::getInstance()->load($modelName);
                $model     = VSModel::getInstance()->load($menuModel, "VSMenuCustomLinkModel");
            } else {
                $modelName = VS . ucfirst($objectType) . MODEL;
                $model     = VSModel::getInstance()->load($modelName);
            }

            $item          = $model->getItem($this->getItemId(), true);
            $this->_object = $item;
        } catch (VSException $e) {return null;}

        return $this->_object;
    }

    public function getPath()
    {
        try {
            $obj = $this->getObject();
            if (!empty($obj)) {
                return $obj->getItemSlug();
            }

        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return '';
        }
    }

    public function getMenuTitle($shiftLevel = 0, $levelShiftChar = "--")
    {
        if (empty($this->getTitle()) || $this->isRoot()) {
            return 'Root';
        }

        $level = $this->getLevel() - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return str_repeat($levelShiftChar, $level) . " " . $this->getTitle();
    }

    public function getModuleSlug()
    {
        $menuPath = $this->getPath();

        // Return item slug with lang code prefix
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();

        if ($menuPath == $langCode || empty($menuPath)) {
            return '';
        }

        if ($langCode != VSSetting::s('global_language_default_public', VSLanguage::DEFAULT_LANGUAGE)) {
            $menuPath = VSString::replace($menuPath,$langCode . "/");
        }

        $path = VSPath::getInstance()->getByAlias($menuPath);

        if ($path) {
            $menuPath = $path->getReal();
        }

        return VSString::getFirst($menuPath, "/");
    }
}
