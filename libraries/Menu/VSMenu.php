<?php
/**
 * Class VSMenu
 * Handle and render menu in system.
 * @category Module
 * @package
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since 7.0
 */

require_once __DIR__.DS.'Type'.DS.'VSMenu'.PHP_EXT;

class VSMenu extends VSBinaryTree
{
    protected $_tableName      = TABLE_PREFIX . 'menus';
    protected $_primaryKey     = 'menus_id';
    protected $_fieldPrefix    = 'menus_';
    protected $_keyField       = 'key';
    private static $__instance = null;

    public $admin = null;
    /**
     * Cache path for menus
     * @var constant
     */
    const CACHE_PATH = VS_CACHE_PATH . 'menus' . DS;

    /**
     * Get a menu by its key.
     * @param  string  $key        - Key to get menu.
     * @param  boolean $autoCreate - Auto create menu flag.
     * @return VSMenuEntity
     * @throws VSException
     */
    public function getByKey($key = '', $autoCreate = false, $menuName = '')
    {
        if (empty($key)) {
            throw new VSException(__METHOD__ . ' - No key specified to get menu');
        }

        $root = $this->getRoot();
        $data = $this->get([], [
            $this->_fieldPrefix . 'key'       => $key,
            $this->_fieldPrefix . 'parent_id' => $root->getId(),
        ]);
        // Check if data is empty
        if (empty($data)) {
            if (false === $autoCreate) {
                return null;
            }

            // Auto creating menu
            return $this->appendChild($root->getId(), [
                'key'   => $key,
                'title' => $menuName,
            ]);
        }

        return $this->parseEntity(VSArray::first($data));
    }

    /**
     * Create Json cache file.
     * @param  string $cachePath - Path to json file.
     * @param  array  $menuItems - List of VSMenuEntity to create cache.
     * @return boolean
     * @throws VSException
     */
    public function createJsonCache($cachePath = '', $menu = null, $menuItems = [])
    {
        $jsonCacheObjects = [];
        // Creating cache for root menu first
        $jsonCacheEntity = new VSMenuJsonCacheEntity();
        $jsonCacheEntity->setId($menu->getId());
        $jsonCacheEntity->setParentId($menu->getParentId());
        $jsonCacheEntity->setLevel($menu->getLevel());
        $jsonCacheEntity->setModuleSlug($menu->getModuleSlug());
        $jsonCacheEntity->setPath($menu->getPath());
        $jsonCacheEntity->setTitle($menu->getTitle());
        $jsonCacheEntity->setTarget($menu->getTarget());
        $jsonCacheEntity->setLeft($menu->getLeft());
        $jsonCacheEntity->setRight($menu->getRight());
        $jsonCacheEntity->setObjectType($menu->getObjectType());
        $jsonCacheEntity->setObjectId($menu->getObjectId());

        $jsonCacheObjects[] = $jsonCacheEntity;
        foreach ($menuItems as $item) {
            $jsonCacheEntity = new VSMenuJsonCacheEntity();
            $jsonCacheEntity->setId($item->getId());
            $jsonCacheEntity->setParentId($item->getParentId());
            $jsonCacheEntity->setLevel($item->getLevel());
            $jsonCacheEntity->setModuleSlug($item->getModuleSlug());
            $jsonCacheEntity->setPath($item->getPath());
            $jsonCacheEntity->setTitle($item->getTitle());
            $jsonCacheEntity->setTarget($item->getTarget());
            $jsonCacheEntity->setLeft($item->getLeft());
            $jsonCacheEntity->setRight($item->getRight());
            $jsonCacheEntity->setObjectType($item->getObjectType());
            $jsonCacheEntity->setObjectId($item->getObjectId());

            $jsonCacheObjects[] = $jsonCacheEntity;
        }

        VSJson::encodeFile($cachePath, $jsonCacheObjects);
    }

    public function renderJsonCache($jsonPath = '', $templateName = '', $loadImages = false)
    {
        $cacheContent = VSJson::decodeFile($jsonPath);
        if (empty($cacheContent)) {
            return;
        }

        $menuItems = [];
        foreach ($cacheContent as $row) {
            $jsonCacheEntity = new VSMenuJsonCacheEntity();
            $jsonCacheEntity->init($row);

            if (null === $this->admin && $jsonCacheEntity->getVisible() == VSMenuVisible::ADMIN) {
                continue;
            }

            $menuItems[$jsonCacheEntity->getId()] = $jsonCacheEntity;
        }

        if ($loadImages) {
            VSFileHandler::requestFeatured('Menu', VSArray::keys($menuItems))->load();
        }

        $menu = VSArray::shift($menuItems);
        $view = VSView::getInstance();
        $html = $view->renderFile($templateName, [
            'menu' => $menu,
            'menuItems' => $menuItems
        ], false);

        echo $html;
    }

    /**
     * Render nested set menu in VCMS.
     * @param  string $menuName         - Name of menu. E.g: Main Menu.
     * @param  string $templateName     - Template to render menu.
     *                                    If this argument won't be passed, use default Menu/menu.tpl
     */
    public function render($menuName = '', $templateName = '', $loadImages = false)
    {
        // Creating menu key.
        $menuKey = VSString::toLower(VSString::slugify($menuName));
        if (empty($templateName)) {
            $templateName = 'Menu/menu';
        }

        // Get cache setting
        $cacheSetting = intval(VSSetting::s('menu_cache', 0));
        $cacheType    = VSSetting::s('menu_cache_type', 'json');
        // For caching
        if ($cacheSetting == 1) {
            $languageCode  = VSLanguagePublic::getInstance()->getLanguage()->getCode();
            $fileCachePath = self::CACHE_PATH . $languageCode . DS . $menuKey . '.' . $cacheType;
            if (VSFile::exists($fileCachePath)) {
                switch ($cacheType) {
                    case 'html':
                        $html = VSFile::getContent($fileCachePath);
                        echo $html;
                        return;
                    case 'json':
                        $this->renderJsonCache($fileCachePath, $templateName, $loadImages);
                        return;
                }
            }
        }
        // Load and render from database
        try {
            $menu      = $this->getByKey($menuKey, true, $menuName);
            // Check if menu is pointer type
            if(VSMenuType::POINTER == $menu->getType()) {
                $menuKey = VSString::toLower(VSString::slugify($menu->getTitle()));
                $pointedMenu = $this->getByKey($menuKey);
                if(null !== $pointedMenu) $menu = $pointedMenu;
            }

            $menuItems = $this->getLevels($menu->getId());

            // Remove first item, it's the root of menu.
            VSArray::shift($menuItems);
            foreach ($menuItems as $menuItem) {
                if ($menuItem->getVisible() == VSMenuVisible::NONE
                    || ($menuItem->getVisible() == VSMenuVisible::ADMIN
                        && null === $this->admin)) {
                    unset($menuItems[$menuItem->getId()]);
                }
            }

            // If menu is empty, mean no item created,
            // appear the instruction message if current user has logged in admin
            $view = VSView::getInstance();
            if (empty($menuItems)) {
                if (null !== $this->admin) {
                    echo $view->render('Menu/message', array(
                        'menu' => $menu,
                    ));
                }

                return;
            }

            if ($loadImages) {
                VSFileHandler::requestFeatured('Menu', VSArray::keys($menuItems))->load();
            }

            $html = $view->renderFile($templateName, [
                'menu' => $menu,
                'menuItems' => $menuItems
            ], false);
            // Creating cache
            if ($cacheSetting) {
                if (!VSDir::exists(self::CACHE_PATH)) {
                    VSDir::create(self::CACHE_PATH);
                }

                switch ($cacheType) {
                    case 'html':
                        VSFile::createContent($fileCachePath, $html);
                        break;
                    case 'json':
                        $this->createJsonCache($fileCachePath, $menu, $menuItems);
                        break;
                }
            }
            echo $html;
        } catch (VSException $e) {
            VSDebug::log($e->message());
            return;
        }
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
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
        $this->admin   = VSAdmin::getAuthenticated();
    }
}
