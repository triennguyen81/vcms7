<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend {
	private static $__instance = null;

	protected $_tableName = TABLE_PREFIX."paths";
    protected $_primaryKey = "paths_id";
	protected $_fieldPrefix = "paths_";

	private function __buildSlug($moduleName="",$itemName="") {
		// Module name
        $moduleSlug = VSString::slugify($moduleName);
        // Item name
        $itemSlug = VSString::slugify($itemName);
        // Category name
        $categorySlug = $this->getCategorySlug();
        // Setting date, month, day, year
        $currentTime = strtotime($this->getCreatedAt());
        $date = date("Y/m/d",$currentTime);
        $year = date("Y",$currentTime);
        $month = date("m",$currentTime);
        $day = date("d",$currentTime);

        $replaceFormat = array(
            '%detail%' => $moduleName."/detail",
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
