<?php
/**
 * Class VSSupportonlinePublicModel
 * @category Module
 * @package Supportonline
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSSupportonlinePublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'support_online';
    protected $_primaryKey     = 'support_online_id';
    protected $_fieldPrefix    = 'support_online_';

    protected $_loTable  = TABLE_PREFIX . 'labels_objects';
    protected $_loPrefix = 'labels_objects_';

    private $__labelModel = null;
    private $__labelKey   = 'spdepartment';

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
        $this->__labelModel = VSModel::getInstance()->load('Label');
        $this->_entity      = VSEntity::getInstance()->load($this);
    }

    private function __getDeps()
    {
        $deps = $this->__labelModel->getModuleLabels($this->__labelKey);

        return $deps;
    }

    public function getAllByDepartments()
    {
        $deps = $this->__getDeps();
        $sql  = "SELECT sp.*,lo." . $this->_loPrefix . "labels_id FROM " . $this->_tableName . " sp " .
        "LEFT JOIN " . $this->_loTable . " lo " .
        "ON sp." . $this->_primaryKey . "=lo." . $this->_loPrefix . "item_id " .
        "WHERE sp." . $this->_fieldPrefix . "status=1 " .
        "ORDER BY lo." . $this->_loPrefix . "labels_id";
        $data = $this->query($sql);

        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $deps[$v[$this->_loPrefix . 'labels_id']]->addItem($item);
        }

        return $deps;
    }

    public function getAll()
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'status' => 1,
        ), "ORDER BY " . $this->_fieldPrefix . 'order');

        $items = array();
        foreach ($data as $k => $v) {
            $item                  = $this->getEntity($v);
            $items[$item->getId()] = $item;
        }

        return $items;
    }
}
