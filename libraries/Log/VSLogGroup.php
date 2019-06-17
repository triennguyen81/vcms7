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

class VSLogGroup extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'log_groups';
    protected $_primaryKey     = 'log_groups_id';
    protected $_fieldPrefix    = 'log_groups_';

    public static function create($key = '') {
        $instance = self::getInstance();

        $groupId = $instance->add([
            'name' => $key,
            'key' => $key
        ]);

        return $instance->getItem($groupId);
    }

    public static function getByKey($key = '') {
        if(empty($key)) return null;

        $instance = self::getInstance();

        $data = $instance->first([], [
            $instance->_fieldPrefix.'key' => $key
        ]);

        if(empty($data)) return null;

        return $instance->parseEntity($data);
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
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
