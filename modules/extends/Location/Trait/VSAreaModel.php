<?php
trait VSLocationAreaModelTrait {
    public function getByLocation(VSEntity $location) {
        $sql = "SELECT a.* FROM ".$this->_tableName." a
          LEFT JOIN ".$this->_tableLocationArea." la
          ON la.".$this->_locationAreaPrefix."area_id=a.".$this->_primaryKey."
          WHERE la.".$this->_locationAreaPrefix."location_id=".$location->getId();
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
