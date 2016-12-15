<?php
/**
 * Class VSTag
 * @category Library
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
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
    protected $_objectPrefix = 'tags_objects_';

    private static $__instance = null;

    public function getByObject($objectType = "", $itemId = "")
    {
        if (empty($objectType) || empty($itemId)) {
            return array();
        }

        $sql = "SELECT t.* FROM " . $this->_tableName . " t" .
        " RIGHT JOIN " . $this->_tableObject . " o" .
        " ON o." . $this->_objectPrefix . $this->_primaryKey . " = t." . $this->_primaryKey . "" .
        " WHERE o." . $this->_objectPrefix . "item_id = " . intval($itemId) .
        " AND o." . $this->_objectPrefix . "object_type = " . $this->doQuote($objectType);

        $data = $this->query($sql);
        $tags = $this->parseEntities($data);

        return $tags;
    }

    /**
     * Get most used tags.
     * @return array - Most used tags.
     */
    public function getPopular($limit = 0)
    {
        if(empty($limit)) $limit = VSSetting::s('tag_popular_default_limit',20);

        $sql = "SELECT t.*, count(o." . $this->_objectPrefix . "item_id) as quantity FROM " . $this->_tableName . " t" .
        " RIGHT JOIN " . $this->_tableObject . " o ON o." . $this->_objectPrefix . $this->_primaryKey . " = t." . $this->_primaryKey . "" .
        " GROUP BY o." . $this->_objectPrefix . $this->_primaryKey . " ORDER BY t.".$this->_fieldPrefix."name DESC LIMIT 0,".intval($limit);

        $data = $this->query($sql);
        $tags = array();
        $maxQuantity = 0;
        $minQuantity = 1000000;
        foreach($data as $row) {
            $tag = clone $this->_entity->init($row);
            $tags[$tag->getId()] = $tag;

            if($tag->quantity() < $minQuantity) $minQuantity = $tag->quantity();
            if($tag->quantity() > $maxQuantity) $maxQuantity = $tag->quantity();
        }

        $this->_items += $tags;

        $numberOfRange = intval(VSSetting::s('tag_cloud_range_number',5));
        $quantityRange = $maxQuantity - $minQuantity;
        $sizeVolume = ceil($quantityRange/$numberOfRange);
        if($quantityRange < $numberOfRange) $sizeVolume = 1;

        foreach($tags as $tag) {
            $size = ceil(($tag->quantity()-$minQuantity)/$sizeVolume);
            if(empty($size)) $size = 1;
            
            $tag->setSize($size);
        }

        return $tags;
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

    public function __construct()
    {
        parent::__construct();
        // No need entity here
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
