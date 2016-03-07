<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend {
	private static $__instance = null;

	protected $_tableName = TABLE_PREFIX."paths";
    protected $_primaryKey = "paths_id";
	protected $_fieldPrefix = "paths_";

	public function getCategorySlug($entity) {
        if(!$entity->hasField('categories_id')) return;

        $categoryId = $entity->getCategoriesId();

        if(empty($categoryId)) return;

        try {
            $category = VSModel::getInstance()->load("VSCategoryModel")->getItem($categoryId);
        }
        catch(VSException $e) {
            return;
        }

        return VSString::slugify($category->getTitle());
    }

	public function buildSlug($entity) {
		if(!$entity instanceof VSEntity) {
			throw new VSException(__METHOD__." - Argument must be an instance of VSEntity to build slug");
		}
		
		// If this item have no slug, return detail slug
        if(empty($entity->getSlug())) {
            $slug = strtolower($entity->getModuleName()).'/detail/'.$this->getId();
            return $slug;
        }

		// Module name
        $moduleSlug = VSString::slugify($entity->getModuleName());
        // Item name
        $itemSlug = $entity->getSlug();
        // Category name
        $categorySlug = $this->getCategorySlug($entity);
        // Setting date, month, day, year
        $currentTime = strtotime($entity->getCreatedAt());
        $date = date("Y/m/d",$currentTime);
        $year = date("Y",$currentTime);
        $month = date("m",$currentTime);
        $day = date("d",$currentTime);

        $replaceFormat = array(
            '%detail%' => $moduleSlug."/detail",
            '%date%'   => $date,
            '%year%'   => $year,
            '%month%'  => $month,
            '%day%'    => $day,
            '%itemname%'=> $itemSlug,
            '%category%'=> $categorySlug
        );

		$slugFormat = VSSettingBackend::s('seo_slug_format',"%detail%/%itemname%");
        $slug = strtr($slugFormat,$replaceFormat);

        return $slug;
	}

	private function __countSameSlug($slug="") {
		return $this->count($this->_fieldPrefix."item_slug='".$slug."'");
	}

	public function doSlug($text="") {
		$itemSlug = VSString::slugify($text);
		$sameSlugNumber = $this->__countSameSlug($itemSlug);
		if($sameSlugNumber > 0) $itemSlug .= "-".$sameSlugNumber;

		return $itemSlug;
	}

	public function getReal($alias = "") {
		if(empty($alias)) return;

		$pathData = $this->get(array(),array($this->_fieldPrefix.'alias' => $alias));

		if(empty($pathData)) return $alias;

		$path = $this->_entity->init(current($pathData));

		return $path->getReal();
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

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}
}
