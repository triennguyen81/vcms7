<?php
/**
 * Class VSLog
 * @category Library
 * @package Log
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 * Totally redeveloped, old type of log for visitors counter ommited.
 */

class VSLog extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'logs';
    protected $_primaryKey     = 'logs_id';
    protected $_fieldPrefix    = 'logs_';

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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public static function save($description = '', $detail = '', $object = null, $objectId = 0)
    {
        if (empty($description)) {
            throw new VSException(__METHOD__ . ' - Description is empty');
        }

        $instance = self::getInstance();

        if (null !== $object) {
            if (is_object($object)) {
                $objectName = VSModule::parseName($object);
                $objectId   = $object->getId();
            } else {
                $objectName = $object;
            }
        }

        // Getting groups
        $group = VSLogGroup::getByKey($objectName);
        if (null === $group) {
            $group = VSLogGroup::create($objectName);
        }

        $logId = $instance->add([
            'group_id'    => $group->getId(),
            'description' => $description,
            'detail'      => $detail,
            'object_type' => $objectName,
            'object_id'   => $objectId
        ]);

        return $instance->getItem($logId);
    }
}
