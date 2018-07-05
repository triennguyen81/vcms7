<?php
/**
 * Class VSLocationAreaModelTrait
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Location 1.1
 */

trait VSLocationAreaModelTrait {
    public function suggest($keyword, VSLocationAreaEntity $area) {
        // Make sure keyword is in right format
        $paths = explode(',', $keyword);
        $paths = VSArray::trim($paths);
        $paths = VSArray::removeNull($paths);

        if(empty($paths)) return array();

        $keyword = VSString::implode(', ', $paths);

        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'path LIKE '.$this->doQuote('%'.$keyword.'%').'
            AND '.$this->_fieldPrefix.'left > '.$area->getLeft().'
            AND '.$this->_fieldPrefix.'right < '.$area->getRight().'
            ORDER BY '.$this->_fieldPrefix.'left';

        $data = $this->query($sql);

        $areas = $this->parseEntities($data);

        return $areas;
    }

    public function getByLocation(VSEntity $location) {
        $sql = 'SELECT a.* FROM '.$this->_tableName.' a
            LEFT JOIN '.$this->_tableLocationArea.' la
            ON la.'.$this->_locationAreaPrefix.'area_id = a.'.$this->_primaryKey.'
            WHERE la.'.$this->_locationAreaPrefix.'location_id = '.$location->getId();
        $data = $this->query($sql);

        return $this->parseEntities($data);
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
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
