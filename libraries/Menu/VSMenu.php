<?php
/**
 * Class VSMenu
 */

class VSMenu extends VSBinaryTree
{
    protected $_tableName      = TABLE_PREFIX . "menus";
    protected $_primaryKey     = "menus_id";
    protected $_fieldPrefix    = "menus_";
    protected $_keyField       = "menus_key";
    private static $__instance = null;
    private $__menuCachePath   = VS_CACHE_PATH . "menus" . DS;

    public function render($menuName = "", $templateName = "")
    {
        $menuKey = strtolower(VSString::alphaNumeric($menuName));

        $cacheSetting = intval(VSSetting::s('menu_cache', 0));

        if ($cacheSetting) {
            $fileCachePath = $this->__menuCachePath . $menuKey . ".html";
            if (file_exists($fileCachePath)) {
                $html = file_get_contents($fileCachePath);
                echo $html;
                return;
            }
        }

        try {
            $menu   = $this->_getByKey($menuKey, true);
            $levels = $this->_getLevels($menu->getId());

            $menuItems = array();
            foreach ($levels as $id => $level) {
                if ($id == $menu->getId()) {
                    continue;
                }

                $node = $this->_items[$id];
                $node->setLevel($level - 1);
                $menuItems[$id] = $node;
            }

            $view = VSView::getInstance();

            if (empty($templateName)) {
                $templateName = "Menu/menu";
            }

            $html = $view->renderFile($templateName, array('menuitems' => $menuItems), false);
            if ($cacheSetting) {
                if (!file_exists($this->__menuCachePath)) {
                    VSDir::create($this->__menuCachePath);
                }

                file_put_contents($fileCachePath, $html);
            }
            echo $html;
        } catch (VSException $e) {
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
    }
}
