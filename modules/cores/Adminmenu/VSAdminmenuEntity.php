<?php
/**
 * Class VSAdminmenuEntity
 * @category Module
 * @package Adminmenu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAdminmenuEntity extends VSEntity
{
    private $__lang;
    private $__active = false;
    private $__children;

    protected $_parentId;
    protected $_title;

    private static $__instance = null;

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

        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function isActive()
    {
        return $this->__active;
    }

    public function setActive()
    {
        $this->__active = true;
    }

    public function removeTitle()
    {
        return $this->__lang->removeItem('adminmenu_item_' . $this->getId());
    }

    public function numberOfChildren()
    {
        return count($this->__children);
    }

    public function firstChild()
    {
        if (empty($this->__children)) {
            return null;
        }

        return VSArray::first($this->__children);
    }

    /**
     * Check if menu has children.
     * @return boolean [description]
     */
    public function hasChild()
    {
        if (empty($this->__children)) {
            return false;
        }

        return true;
    }

    public function getChildren()
    {
        return $this->__children;
    }

    public function addChild($child)
    {
        if (get_class($child) != 'VSAdminmenuEntity') {
            throw new VSException(__METHOD__ . ' - child must be VSAdminmenuEntity object');
        }
        $this->__children[$child->getId()] = $child;
    }

    public function setTitle($title = '')
    {
        if (empty($title)) {
            throw new VSException(
                'Tiêu đề menu không được rỗng',
                'adminmenu_null_title'
            );
        }

        if (!$this->getId()) {
            throw new VSException(
                'Menu id cần được xác định để thiết lập tiêu đề',
                'adminmenu_set_title_no_id'
            );
        }

        $this->__lang->set('adminmenu_item_' . $this->getId(), $title);
        $this->_title = $title;

        return true;
    }

    public function getURL()
    {
        $path = parent::getPath();
        if (VSString::has($path, 'https://') || VSString::has($path, 'http://')) {
            return $path;
        }

        return VSURL::base() . $path;
    }

    /**
     * Just make sure path is lower case string.
     * @param  string $path
     */
    public function setPath($path = '')
    {
        parent::setPath(VSString::toLower($path));
    }

    public function getTitle($shiftChar = '')
    {
        $level = 1;
        if ($this->_parentId) {
            $level = 2;
        }

        $defaultValue = ucfirst($this->getPath());
        $title        = $this->__lang->t('adminmenu_item_' . $this->getId(), $defaultValue);

        if ($shiftChar) {
            return str_repeat($shiftChar, $level) . $title;
        }

        return $title;
    }
}
