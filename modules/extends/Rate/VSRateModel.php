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
     * Get rate point by user and object
     * @param  mixed   $user     User entity
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return VSRateEntity      Rate entity with point
     */
    public function getPoint($user, $object = '', $objectId = 0)
    {
        if (!($user instanceof VSUserEntity) || empty($object) || empty($objectId)) {
            return false;
        }

        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        $sql = 'SELECT * FROM ' . $this->_tableName . ' r ' .
        'LEFT JOIN ' . $this->_pointTable . ' p ' .
        'ON r.' . $this->_primaryKey . '=p.' . $this->_prefixPoint . 'rate_id ' .
        'WHERE ' . $this->_fieldPrefix . 'user_id=' . $user->getId() . ' ' .
        'AND ' . $this->_fieldPrefix . 'type=' . VSRateType::POINT . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_type=' . $this->doQuote($object) . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_id=' . $objectId;

        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity($data[0])->setPoint($data[0][$this->_prefixPoint . 'value']);
    }

    /**
     * Get point average of any object
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return float
     */
    public function getPointAverage($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            return 0;
        }

        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        $sql = 'SELECT * FROM ' . $this->_tableName . ' r ' .
        'LEFT JOIN ' . $this->_pointTable . ' p ' .
        'ON r.' . $this->_primaryKey . '=p.' . $this->_prefixPoint . 'rate_id ' .
        'WHERE ' . $this->_fieldPrefix . 'type=' . VSRateType::POINT . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_type=' . $this->doQuote($object) . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_id=' . $objectId;

        $data = $this->query($sql);

        if (empty($data)) {
            return 0;
        }

        $totalPoint = 0;

        foreach ($data as $v) {
            $totalPoint += $v[$this->_prefixPoint . 'value'];
        }

        return VSNumber::roundMiddle($totalPoint / count($data));
    }

    /**
     * Add rate point
     * @param integer $rateId Rate ID
     * @param float   $point  Point
     */
    public function addPoint($rateId = 0, $point = 0)
    {
        if (!is_float($point)) {
            $point = intval($point) . '.00';
        }

        $this->insert(
            array(
                $this->_prefixPoint . 'rate_id' => intval($rateId),
                $this->_prefixPoint . 'value'   => $point,
            ),
            $this->_pointTable
        );
    }

    /**
     * Count number of user has rated point of any object
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return integer
     */
    public function countRatedPoint($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            return 0;
        }

        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        $sql = 'SELECT * FROM ' . $this->_tableName . ' r ' .
        'LEFT JOIN ' . $this->_pointTable . ' p ' .
        'ON r.' . $this->_primaryKey . '=p.' . $this->_prefixPoint . 'rate_id ' .
        'WHERE ' . $this->_fieldPrefix . 'type=' . VSRateType::POINT . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_type=' . $this->doQuote($object) . ' ' .
        'AND ' . $this->_fieldPrefix . 'object_id=' . $objectId;

        return count($this->query($sql));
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

        return $this->count(
            $this->_fieldPrefix . 'type=' . VSRateType::LIKE .
            ' AND ' . $this->_fieldPrefix . 'object_type=' . $this->doQuote($object) .
            ' AND ' . $this->_fieldPrefix . 'object_id=' . $objectId
        );
    }

    /**
     * Check user has liked yet
     * @param  integer $userId   User ID
     * @param  string  $object   Object type
     * @param  integer $objectId Object ID
     * @return Rate ID|boolean - Return Rate ID if user has liked, false otherwise
     */
    public function checkUserLiked($userId = 0, $object = '', $objectId = 0)
    {
        if (empty($userId) || empty($object) || empty($objectId)) {
            throw new VSException('User ID or Object or Object ID is empty');
        }

        $userId   = intval($userId);
        $object   = VSVirtual::translateModule($object);
        $objectId = intval($objectId);

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'user_id'     => $userId,
            $this->_fieldPrefix . 'type'        => VSRateType::LIKE,
            $this->_fieldPrefix . 'object_type' => $object,
            $this->_fieldPrefix . 'object_id'   => $objectId,
        ));

        if (empty($data)) {
            return false;
        }

        return $data[0][$this->_primaryKey];
    }

    /**
     * Add data to table.
     * @param array $data
     * @return integer - Id of data added to table.
     * @throws VSException
     */
    public function add($data = array())
    {
        if (isset($data['object_type']) && !empty($data['object_type'])) {
            $data['object_type'] = VSVirtual::translateModule($data['object_type']);
        }

        if (isset($data['object_id']) && !empty($data['object_id'])) {
            $data['object_id'] = intval($data['object_id']);
        }

        return parent::add($data);
    }

    public function updatePoint($rateId = 0, $point = 0)
    {
        if (!is_float($point)) {
            $point = intval($point) . '.00';
        }

        $this->update(
            array($this->_prefixPoint . 'value' => $point),
            array($this->_prefixPoint . 'rate_id' => intval($rateId)),
            '', $this->_pointTable
        );
    }
}
