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

    public function getActionName() {
        return $this->__actionName;
    }

    public function setActionName($name)
    {
        $this->__actionName = $name;
    }

    public function getItem($itemId = 0,$reload=false)
    {
        try {
            $item = parent::getItem($itemId,$reload);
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
        if(empty($real)) {
            throw new VSException(
                "Không tìm thấy path với đường dẫn thực được truyền vào",
                'path_no_path_by_real'
            );
        }

        if (isset($this->__realPaths[$real])) {
            return $this->__realPaths[$real];
        }

        $pathData = $this->get(array(), array($this->_fieldPrefix . "real" => $real));

        if (empty($pathData)) {
            throw new VSException(
                "Không tìm thấy path với đường dẫn thực được truyền vào",
                'path_no_path_by_real'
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
        if(empty($alias)) {
            throw new VSException(
                "Không tìm thấy path với alias được truyền vào",
                'path_no_path_by_alias'
            );
        }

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
        if($entity->hasMultipleCategories()) {
            $categoryId = $entity->getFirstCategoryId();
        }
        else {
            if (!$entity->hasField('categories_id')) {
                return;
            }
            $categoryId = $entity->getCategoriesId();
        }

        if (empty($categoryId)) {
            return;
        }

        $categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $path = $categoryModel->getPath($categoryId);
        if(empty($path)) return '';

        $slug = "";
        foreach($path as $category) {
            $slug .= $category->getSlug()."/";
        }

        return trim($slug,"/");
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

    /**
     * Build item slug by slug format.
     * @param  VSEntity $entity - Entity to build its slug.
     * @return string         - The built slug.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __buildItemSlug($entity) {
        $slugFormat  = VSSetting::s('seo_slug_format', "%detail%/%itemname%");
        $categoryVar = "%category%";
        $dateVar = "%date%";
        $detailVar = "%detail%";
        $itemVar = "%itemname%";

        // Checking this to save category query
        $replaceFormat = array();
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }
        if($this->__hasVar($slugFormat,$dateVar)) {
            // Setting date, month, day, year
            $currentTime = strtotime($entity->getCreatedAt());
            $replaceFormat[$dateVar] = date("Y/m/d", $currentTime);
        }
        if($this->__hasVar($slugFormat,$detailVar)) {
            // Module name
            $moduleName = "";
            if(VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            }
            else $moduleName = $entity->getModuleName();

            $detailSlug = strtolower($moduleName) . "/" . $this->__actionName;
            $replaceFormat[$detailVar] = $detailSlug;
        }
        if($this->__hasVar($slugFormat,$itemVar)) {
            // Item name
            $replaceFormat[$itemVar] = $entity->getSlug();
        }

        $slug = strtr($slugFormat, $replaceFormat);

        return $slug;
    }

    private function __buildCategorySlug($entity) {
        $slugFormat  = VSSetting::s('seo_category_slug_format', "%parent%/%category%");

        if(!$this->__hasVar($slugFormat,'%parent%')) {
            return $entity->getSlug();
        }

        $currentCategory = clone $entity;
        // Getting parent item
        $categoryModel = VSModel::getInstance()->load('VSCategoryModel');
        $path = $categoryModel->getPath($entity->getParentId());

        $slug = "";
        foreach($path as $category) {
            $slug .= $category->getSlug()."/";
        }

        $slug .= $currentCategory->getSlug();

        return trim($slug,"/");
    }

    public function buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . " - Argument must be an instance of VSEntity to build slug");
        }

        if($entity instanceof VSCategoryEntity) {
            return $this->__buildCategorySlug($entity);
        }

        return $this->__buildItemSlug($entity);
    }

    /**
     * Get slug of an item with its alias.
     * @param $entity (VSEntity) - Entity to get slug.
     * @param $returmModuleSlug (boolean) - If false, return false if path of item does not exist
     * @return string or false
     */
    public function getItemSlug($entity,$returnModuleSlug) {
        // Custom link special case
        if($entity instanceof VSMenuCustomLinkEntity) {
            return $entity->getUrl();
        }

        // If this item have no slug, return detail slug
        $slug = $entity->getRealPath();
        if (empty($entity->getSlug())) {
            return $returnModuleSlug?$slug:false;
        }

        try {
            $path = $this->getPathByReal($slug);
        }
        catch(VSException $e) {
            if($returnModuleSlug) return $slug;
            return false;
        }

        return $path->getAlias();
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
        $this->__actionName = VSSetting::s('path_detail_action','detail');
    }
}
