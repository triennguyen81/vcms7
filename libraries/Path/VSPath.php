<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend {
	private static $__instance = null;

	protected $_tableName = TABLE_PREFIX."paths";
    protected $_primaryKey = "paths_id";
	protected $_fieldPrefix = "paths_";

	public function check() {
		$setting = VSSettingBackend::s('path_redirect_real',1);
		if(empty($setting)) return;

		$vs = trim(VSRequest::get('vs'),"/");

		if($this->hasAlias($vs) === false) return;

		$alias = $this->getAlias($vs);
		VSRedirect::r301($alias);
	}

	public function getPathByReal($real="") {
		$pathData = $this->get(array(),array($this->_fieldPrefix."real" => $real));

		if(empty($pathData)) {
			throw new VSException(
				"Không tìm thấy path với alias được truyền vào",
				'path_no_path_by_alias'
			);
		}

		$path = $this->_entity->init(current($pathData));

		return $path;
	}

	public function getAlias($real="") {
		if(empty($real)) return;

		try {
			$path = $this->getPathByReal($real);
			return $path->getAlias();
		}
		catch(VSException $e) {
			return $real;
		}
	}

	public function hasAlias($real="") {
		$result = $this->count($this->_fieldPrefix."real='".$real."'");

		if(empty($result)) return false;

		return true;
	}

	public function getOriginalSlug($slug="") {
		if(empty($slug)) return;

		// Identify duplicate slug
		$lastValue = substr($slug,strrpos($slug,"-")+1);
		if(is_numeric($lastValue)) $slug = substr($slug,0,strrpos($slug,"-"));

		return $slug;
	}

	public function getPathByAlias($alias="") {
		$pathData = $this->get(array(),array($this->_fieldPrefix."alias" => $alias));

		if(empty($pathData)) {
			throw new VSException(
				"Không tìm thấy path với alias được truyền vào",
				'path_no_path_by_alias'
			);
		}

		$path = $this->_entity->init(current($pathData));

		return $path;
	}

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
            $slug = strtolower($entity->getModuleName()).'/detail/'.$entity->getId();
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

	public function getDuplicatedCount($slug="") {
		return $this->max(
				$this->_fieldPrefix.'duplicated_count',
				array($this->_fieldPrefix.'item_slug' => $slug)
			);
	}

	public function doSlug($text="") {
		$itemSlug = VSString::slugify($text)->__toString();
		$duplicatedNumber = $this->getDuplicatedCount($itemSlug);
		if($duplicatedNumber > 0) $itemSlug .= "-".$duplicatedNumber;

		return $itemSlug;
	}

	public function getReal($alias = "") {
		if(empty($alias)) return;

		try {
			$path = $this->getPathByAlias($alias);
			return $path->getReal();
		}
		catch(VSException $e) {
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

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}
}
