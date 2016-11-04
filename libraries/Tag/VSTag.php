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
    protected $_toTable  = TABLE_PREFIX . 'tags_objects';
    protected $_toPrefix = 'tags_objects_';

    private static $__instance = null;

    public function getTags($objectType = "", $itemId = "")
    {
        if (empty($objectType) || empty($itemId)) {
            return array();
        }

        $sql = "SELECT `t`.* FROM `" . $this->_tableName . "` `t`" .
        " RIGHT JOIN `" . $this->_toTable . "` `to`" .
        " ON `to`.`" . $this->_toPrefix . $this->_primaryKey . "` = `t`.`" . $this->_primaryKey . "`" .
        " WHERE `to`.`" . $this->_toPrefix . "item_id` = " . intval($itemId) .
        " AND `to`.`" . $this->_toPrefix . "object_type` = " . $this->doQuote($objectType);

        $result = $this->query($sql);

        $tags = array();
        foreach ($result as $data) {
            $item                 = $this->parseEntity($data);
            $tags[$item->getId()] = $item;
        }

        return $tags;
    }

    public function getTagsInput($objectType = "", $itemId = "")
    {
        if (empty($objectType) || empty($itemId)) {
            return array();
        }

        $sql = "SELECT `t`.`" . $this->_fieldPrefix . "name` FROM `" . $this->_tableName . "` `t`" .
        " RIGHT JOIN `" . $this->_toTable . "` `to`" .
        " ON `to`.`" . $this->_toPrefix . $this->_primaryKey . "` = `t`.`" . $this->_primaryKey . "`" .
        " WHERE `to`.`" . $this->_toPrefix . "item_id` = " . intval($itemId) .
        " AND `to`.`" . $this->_toPrefix . "object_type` = " . $this->doQuote($objectType);

        $result = $this->query($sql);

        $tags = array();
        foreach ($result as $data) {
            $tags[] = $data[$this->_fieldPrefix . 'name'];
        }

        return $tags;
    }

    /**
     * Get most used tags.
     * @return array - Most used tags.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getPopular()
    {
        $sql = "SELECT `t`.`" . $this->_fieldPrefix . "name`, count(`to`.`" . $this->_toPrefix . "item_id`) as num_used FROM `" . $this->_tableName . "` `t`" .
        " RIGHT JOIN `" . $this->_toTable . "` `to` ON `to`.`" . $this->_toPrefix . $this->_primaryKey . "` = `t`.`" . $this->_primaryKey . "`" .
        " GROUP BY `to`.`" . $this->_toPrefix . $this->_primaryKey . "` ORDER BY num_used DESC LIMIT 0, 10";

        $result = $this->query($sql);

        $tags = array();
        foreach ($result as $tag) {
            $tags[] = $tag[$this->_fieldPrefix . 'name'];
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
