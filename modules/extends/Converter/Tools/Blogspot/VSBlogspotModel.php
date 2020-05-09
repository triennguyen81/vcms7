<?php
/**
 * Class VSBlogspotModel
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4
 */

class VSBlogspotModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName   = TABLE_PREFIX.'convert_blogspots';
    protected $_primaryKey  = 'convert_blogspots_id';
    protected $_fieldPrefix = 'convert_blogspots_';

    public function getAll() {
        $sql = 'SELECT * FROM '.$this->_tableName;
        $data = $this->getPagingByCustomSQL($sql,true,10);

        return $this->parseEntities($data);
    }

    /**
     * getInstance
     * @return $instance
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

        $this->_entity = VSEntity::load($this);
    }

}
