<?php
/**
 * Class VSCrontaskModel
 * @category Module
 * @package Crontask
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCrontaskModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'crontasks';
    protected $_primaryKey     = 'crontasks_id';
    protected $_fieldPrefix    = 'crontasks_';

    public function add($data = array())
    {
        // Auto generate a random key and make hash
        $data['key'] = VSPassword::hash(VSString::randomText(12));

        return parent::add($data);
    }

    /**
     * Authorize a cron task or check if it exist.
     * @param  string $path - Action to call crontask.
     * @param  string $key  - Key to authorize.
     * @return VSContaskEntity or false if authorization fail.
     */
    public function authorize($path = "", $key = "")
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'path' => $path,
        ));

        if (empty($data)) {
            throw new VSException(__METHOD__ . " - Crontask not found with specified path");
        }

        $cron = $this->parseEntity(VSArray::current($data));
        if ($key !== $cron->getKeyEncoded()) {
            throw new VSException(__METHOD__ . " - Crontask key verifying fail");
        }

        return $cron;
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

    public function getAll()
    {
        $elements = array();

        $where             = array();
        $elements['where'] = $where;

        $data = $this->getPagingData($elements);

        $crontasks = $this->parseEntities($data);

        return $crontasks;
    }
}
