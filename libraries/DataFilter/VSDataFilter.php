<?php

require_once VS_LIBS_PATH."DataFilter".DS."VSDataFilterEntity".PHP_EXT;

class VSDataFilter {
    private static $__instance = null;

    private $__dataFilters = array();

    public function getDataFilters($key = "") {
        if(!empty($key)) {
            if(isset($this->__dataFilters[$key]))
                return $this->__dataFilters[$key];
            return array();
        }

        return $this->__dataFilters;
    }

    public function addItem($key = "", VSDataFilterEntity $item) {
        $this->__dataFiters[$key][$item->getId()] = $item;
    }

    public function addData($key = "", $titleField = "", $data = array()) {
        foreach($data as $item) {
            $filterEntity = new VSDataFilterEntity();
            $filterEntity->setId($item->getId());
            $filterEntity->setTitle($item->{'get'.$titleField}());
            $this->__dataFilters[$key][$item->getId()] = $filterEntity;
        }
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
    }
}
