<?php
/**
 * Class VSCommentPublicModel
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSCommentPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'comments';
    protected $_primaryKey     = 'comments_id';
    protected $_fieldPrefix    = 'comments_';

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

    public function getByObject($object = '', $itemId = 0)
    {
        if (empty($object) || empty($itemId)) {
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        $list = $this->get(array(), array(
            $this->_fieldPrefix . 'object_type' => $moduleName,
            $this->_fieldPrefix . 'item_id'     => $itemId,
        ));
        $data = array();

        foreach ($list as $v) {
            $item                 = $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }
}
