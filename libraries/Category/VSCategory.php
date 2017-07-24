<?php
/**
 * Class VSCategory
 * @category Library
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */
class VSCategory extends VSBinaryTree
{
    protected $_tableName      = TABLE_PREFIX . "categories";
    protected $_primaryKey     = "categories_id";
    protected $_fieldPrefix    = "categories_";
    protected $_keyField       = "categories_key";
    private static $__instance = null;
    private $__cachePath       = VS_CACHE_PATH . 'category' . DS;

    public function getPath($id)
    {
        try {
            return self::getInstance()->_getPath($id);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            return array();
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

    public function render($categoryName = "", $templateName = "")
    {
        $categoryKey = strtolower(VSString::alphaNumeric($categoryName));

        $cacheSetting = VSSetting::s('category_cache', 1);

        if ($cacheSetting) {
            $fileCachePath = $this->__cachePath . $categoryKey . ".html";
            if (file_exists($fileCachePath)) {
                $html = file_get_contents($fileCachePath);
                echo $html;
                return;
            }
        }

        try {
            $menu   = $this->_getByKey($categoryKey, false);
            $levels = $this->_getLevels($menu->getId());

            $categoryItems = array();
            foreach ($levels as $id => $level) {
                if ($id == $menu->getId()) {
                    continue;
                }

                $node = $this->_items[$id];
                $node->setLevel($level - 1);
                $node->setKey($categoryName);
                $categoryItems[$id] = $node;
            }

            $view = VSView::getInstance();

            if (empty($templateName)) {
                $templateName = "Category/category";
            }

            $html = $view->renderFile($templateName, array('categories' => $categoryItems), false);

            if ($cacheSetting) {
                if (!file_exists($this->__cachePath)) {
                    VSDir::create($this->__cachePath);
                }

                file_put_contents($fileCachePath, $html);
            }

            echo $html;
        } catch (VSException $e) {
            return;
        }
    }
}
