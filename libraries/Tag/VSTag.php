<?php
/**
 * Class VSTag
 * @category Library
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */

class VSTag extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'tags';
    protected $_primaryKey  = 'tags_id';
    protected $_fieldPrefix = 'tags_';
    /**
     * Tag & object prefix
     */
    protected $_tableObject  = TABLE_PREFIX . 'tags_objects';
    protected $_prefixObject = 'tags_objects_';

    private static $__instance = null;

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
        // No need entity here
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get tags by object
     * @param  mixed   $object   String of object name or instance of object.
     * @param  integer $objectId ID of object
     * @return VSEntity          array of tags
     */
    public function getByObject($object = null, $objectId = 0)
    {
        if (empty($object)) {
            VSDebug::logError(__METHOD__ . ' - Object is empty');
            return false;
        }

        $moduleName = VSModule::parseName($object);
        if (!is_object($object)) {
            if (empty($objectId)) {
                VSDebug::logError(__METHOD__ . ' - Object id is empty');
                return false;
            }

            $objectId = intval($objectId);
        } else {
            $objectId = $object->getId();
        }

        $sql = 'SELECT t.* FROM ' . $this->_tableName . ' t ' .
        'LEFT JOIN ' . $this->_tableObject . ' ' .
        'ON t.' . $this->_primaryKey . ' = ' . $this->_prefixObject . $this->_primaryKey . ' ' .
        'WHERE ' . $this->_prefixObject . 'object_type=? ' .
        'AND ' . $this->_prefixObject . 'item_id=?';

        $data = $this->query($sql, array($moduleName, $objectId));

        return $this->parseEntities($data);
    }

    /**
     * Get most used tags.
     * @return array - Most used tags.
     */
    public function getPopular($limit = 0)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('tag_popular_default_limit', 20);
        }

        $sql = 'SELECT t.*, count(o.' . $this->_prefixObject . 'item_id) as quantity
            FROM ' . $this->_tableName . ' t
            RIGHT JOIN ' . $this->_tableObject . ' o
                ON o.' . $this->_prefixObject . $this->_primaryKey . ' = t.' . $this->_primaryKey . '
            GROUP BY o.' . $this->_prefixObject . $this->_primaryKey . '
            ORDER BY t.' . $this->_fieldPrefix . 'name DESC LIMIT 0,' . intval($limit);

        $data        = $this->query($sql);
        $tags        = array();
        $maxQuantity = 0;
        $minQuantity = 1000000;
        foreach ($data as $row) {
            $tag                 = clone $this->_entity->init($row);
            $tags[$tag->getId()] = $tag;

            if ($tag->quantity() < $minQuantity) {
                $minQuantity = $tag->quantity();
            }

            if ($tag->quantity() > $maxQuantity) {
                $maxQuantity = $tag->quantity();
            }

        }

        $this->_items += $tags;

        $numberOfRange = intval(VSSetting::s('tag_cloud_range_number', 5));
        $quantityRange = $maxQuantity - $minQuantity;
        $sizeVolume    = ceil($quantityRange / $numberOfRange);
        if ($quantityRange < $numberOfRange) {
            $sizeVolume = 1;
        }

        foreach ($tags as $tag) {
            $size = ceil(($tag->quantity() - $minQuantity) / $sizeVolume);
            if (empty($size)) {
                $size = 1;
            }

            $tag->setSize($size);
        }

        return $tags;
    }

    /**
     * Load tags for list of objects.
     * @param  array  $objects - List of VSEntity objects.
     * @return array          - VSEntity objects with loaded tags.
     */
    public function loadByObjects($objects = array())
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(VSArray::current($objects));
        $objectIds  = VSArray::keys($objects);

        $sql = 'SELECT t.*,tobj.' . $this->_prefixObject . 'item_id FROM ' . $this->_tableName . ' t ' .
        'LEFT JOIN ' . $this->_tableObject . ' tobj ' .
        'ON t.' . $this->_primaryKey . ' = ' . $this->_prefixObject . $this->_primaryKey . ' ' .
        'WHERE ' . $this->_prefixObject . 'object_type=? ' .
        'AND ' . $this->_prefixObject . 'item_id IN (' . implode(',', VSArray::parseInt( $objectIds)) . ')';

        $data = $this->query($sql, array($moduleName));

        foreach ($data as $v) {
            if (isset($objects[$v[$this->_prefixObject . 'item_id']])) {
                $tag = $this->parseEntity($v);
                $objects[$v[$this->_prefixObject . 'item_id']]->addTags(array($tag->getId() => $tag));
            }
        }

        return $this;
    }
}
