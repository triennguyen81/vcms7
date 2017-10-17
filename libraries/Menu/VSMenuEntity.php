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
// require_once VS_LIBS_PATH . 'BinaryTree/VSBinaryTreeEntity.php';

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

    public function getItemSlug($returnModuleSlug = true)
    {
        return $this->getPath();
    }

    /**
     * Getting object of menu, in somecase to access its data.
     * @return instance of VSEntity - object linked by menu.
     */
    public function object()
    {
        if ($this->_object instanceof VSEntity) {
            return $this->_object;
        }

        try {
            $objectType = $this->getObjectType();
            if (empty($objectType)) {
                return null;
            }

            // Special case
            if ($objectType == 'CustomLink') {
                $modelName = 'Menu';
                $modelMenu = VSModel::load($modelName);
                $model     = VSModel::load($modelMenu, 'CustomLink');
            } else {
                $modelName = ucfirst($objectType);
                $model     = VSModel::load($modelName);
            }

            $item          = $model->getItem($this->getObjectId());
            $this->_object = $item;
        } catch (VSException $e) {
            return null;
        }

        return $this->_object;
    }

    public function getPath()
    {
        try {
            $object = $this->object();
            if (null !== $object) {
                $path = $object->getItemSlug();
                if (VSString::has($path, 'http://') or VSString::has($path, 'https://')) {
                    return $path;
                }

                return VSURL::base() . $path;
            }

        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return '';
        }
    }

    public function getMenuTitle($shiftLevel = 0, $levelShiftChar = '--')
    {
        if (empty($this->getTitle()) || $this->isRoot()) {
            return 'Root';
        }

        $level = $this->getLevel() - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return str_repeat($levelShiftChar, $level) . ' ' . $this->getTitle();
    }

    public function getModuleSlug()
    {
        $menuPath = $this->getPath();

        if (VSString::has($menuPath, 'http://')
        || VSString::has($menuPath, 'https://')) {
            $menuPath = VSString::replace($menuPath, VSURL::base(), '');
        }

        // Return item slug with lang code prefix
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();

        if ($menuPath == $langCode || empty($menuPath)) {
            return '';
        }

        if ($langCode != VSSetting::s('global_language_default_public', VSLanguage::DEFAULT_LANGUAGE)) {
            $menuPath = VSString::replace($menuPath, $langCode . '/');
        }

        $path = VSPath::getInstance()->getByAlias($menuPath);

        if ($path) {
            $menuPath = VSString::getFirst($path->getReal());
        } else {
            $menuPath = VSString::getFirst($menuPath);
        }

        return $menuPath;
    }
}
