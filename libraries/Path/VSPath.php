<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "paths";
    protected $_primaryKey  = "paths_id";
    protected $_fieldPrefix = "paths_";
    private $__realPaths    = array();
    private $__aliasPaths   = array();
    private $__actionName   = "detail";

    public function setActionName($name)
    {
        $this->__actionName = $name;
    }

    public function getItem($itemId = 0)
    {
        try {
            $item = parent::getItem($itemId);
            $this->__savePath($item);
            return $item;
        } catch (VSException $e) {
            throw $e;
        }
    }

    public function check()
    {
        $setting = VSSetting::s('path_redirect_real', 1);
        if (empty($setting)) {
            return;
        }

        $vs = trim(VSRequest::get('vs'), "/");

        if ($this->hasAlias($vs) === false) {
            return;
        }

        $alias = $this->getAlias($vs);
        VSRedirect::r301($alias);
    }

    private function __savePath($path)
    {
        if (!$path instanceof VSPathEntity) {
            return;
        }

        $this->_items[$path->getId()]          = $path;
        $this->__realPaths[$path->getReal()]   = $path;
        $this->__aliasPaths[$path->getAlias()] = $path;
    }

    public function getPathByReal($real = "")
    {
        if (isset($this->__realPaths[$real])) {
            return $this->__realPaths[$real];
        }

        $pathData = $this->get(array(), array($this->_fieldPrefix . "real" => $real));

        if (empty($pathData)) {
            throw new VSException(
                "Không tìm thấy path với alias được truyền vào",
                'path_no_path_by_alias'
            );
        }

        $path = $this->_entity->init(current($pathData));
        $this->__savePath($path);

        return $path;
    }

    public function getAlias($real = "")
    {
        if (empty($real)) {
            return;
        }

        try {
            $path = $this->getPathByReal($real);
            return $path->getAlias();
        } catch (VSException $e) {
            return $real;
        }
    }

    public function hasAlias($real = "")
    {
        $result = $this->count($this->_fieldPrefix . "real='" . $real . "'");

        if (empty($result)) {
            return false;
        }

        return true;
    }

    public function getOriginalSlug($slug = "")
    {
        if (empty($slug)) {
            return;
        }

        // Identify duplicate slug
        $lastValue = substr($slug, strrpos($slug, "-") + 1);
        if (is_numeric($lastValue)) {
            $slug = substr($slug, 0, strrpos($slug, "-"));
        }

        return $slug;
    }

    public function getPathByAlias($alias = "")
    {
        if (isset($this->__aliasPaths[$alias])) {
            return $this->__aliasPaths[$alias];
        }

        $pathData = $this->get(array(), array($this->_fieldPrefix . "alias" => $alias));

        if (empty($pathData)) {
            throw new VSException(
                "Không tìm thấy path với alias được truyền vào",
                'path_no_path_by_alias'
            );
        }

        $path = $this->_entity->init(current($pathData));
        $this->__savePath($path);

        return $path;
    }

    public function getCategorySlug($entity)
    {
        if (!$entity->hasField('categories_id')) {
            return;
        }

        $categoryId = $entity->getCategoriesId();

        if (empty($categoryId)) {
            return;
        }

        try {
            $category = VSModel::getInstance()->load("VSCategoryModel")->getItem($categoryId);
        } catch (VSException $e) {
            return;
        }

        return VSString::slugify($category->getTitle());
    }

    private function __hasVar($slugFormat = "", $var = "")
    {
        if (empty($slugFormat) || empty($var)) {
            return true;
        }

        if (strpos($slugFormat, $var) === false) {
            return false;
        }

        return true;
    }

    public function buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . " - Argument must be an instance of VSEntity to build slug");
        }

        if($entity instanceof VSMenuCustomLinkEntity) {
            return trim($entity->getUrl(),"/");
        }

        // If this item have no slug, return detail slug
        if (empty($entity->getSlug())) {
            $slug = strtolower($entity->getModuleName()) . "/" . $this->__actionName . "/" . $entity->getId();
            return $slug;
        }

        // Module name
        $moduleSlug = VSString::slugify($entity->getModuleName());
        // Item name
        $itemSlug = $entity->getSlug();
        // Setting date, month, day, year
        $currentTime = strtotime($entity->getCreatedAt());
        $date        = date("Y/m/d", $currentTime);
        $year        = date("Y", $currentTime);
        $month       = date("m", $currentTime);
        $day         = date("d", $currentTime);

        $slugFormat  = VSSetting::s('seo_slug_format', "%detail%/%itemname%");
        $categoryVar = "%category%";

        $replaceFormat = array(
            '%detail%'   => $moduleSlug . "/" . $this->__actionName,
            '%date%'     => $date,
            '%year%'     => $year,
            '%month%'    => $month,
            '%day%'      => $day,
            '%itemname%' => $itemSlug,

        );
        // Checking this to save category query
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }

        $slug = strtr($slugFormat, $replaceFormat);

        return $slug;
    }

    public function getDuplicatedCount($slug = "")
    {
        return $this->max(
            $this->_fieldPrefix . 'duplicated_count',
            array($this->_fieldPrefix . 'item_slug' => $slug)
        );
    }

    public function doSlug($text = "")
    {
        $itemSlug         = VSString::slugify($text)->__toString();
        $duplicatedNumber = $this->getDuplicatedCount($itemSlug);
        if ($duplicatedNumber > 0) {
            $itemSlug .= "-" . $duplicatedNumber;
        }

        return $itemSlug;
    }

    public function getReal($alias = "")
    {
        if (empty($alias)) {
            return;
        }

        try {
            $path = $this->getPathByAlias($alias);
            return $path->getReal();
        } catch (VSException $e) {
            return $alias;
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
