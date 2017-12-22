<?php
/**
 * Class VSRateModel
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSRateType.php';

class VSRateModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'rates';
    protected $_primaryKey     = 'rates_id';
    protected $_fieldPrefix    = 'rates_';
    protected $_pointTable     = TABLE_PREFIX . 'rate_points';
    protected $_prefixPoint    = 'rate_points_';
    protected $_user           = null;

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->_user   = VSModel::load('User')->getLoggedIn();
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
     * Get an item with its primary key.
     * @param  integer $itemId
     * @param boolean $reload reload item (updated from db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);

        $data = $this->get(array(), array(
            $this->_prefixPoint . 'rate_id' => $item->getId(),
        ), '', $this->_pointTable);

        if (!empty($data) && isset($data[0][$this->_primaryKey])) {
            $item->setPoint($data[0][$this->_prefixPoint . 'value']);
        }

        return $item;
    }

    /**
     * Count likes by object
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return integer           Total likes of object
     */
    public function countLikeByObject($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            return 0;
        }

        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        return $this->count(array(
            $this->_fieldPrefix . 'type'        => VSRateType::LIKE,
            $this->_fieldPrefix . 'object_type' => $object,
            $this->_fieldPrefix . 'object_id'   => $objectId,
        ));
    }

    /**
     * Check user has liked yet
     * @param  integer $userId   User ID
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return boolean           Return true if user has liked, false otherwise
     */
    public function checkUserLiked($userId = 0, $object = '', $objectId = 0)
    {
        if (empty($userId) || empty($object) || empty($objectId)) {
            return false;
        }

        $userId   = intval($userId);
        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        return $this->count(array(
            $this->_fieldPrefix . 'user_id'     => $userId,
            $this->_fieldPrefix . 'type'        => VSRateType::LIKE,
            $this->_fieldPrefix . 'object_type' => $object,
            $this->_fieldPrefix . 'object_id'   => $objectId,
        )) ? true : false;
    }
}
