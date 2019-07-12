<?php
/**
 * Class VSFileDataModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileDataModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'file_data';
    protected $_primaryKey     = 'file_data_id';
    protected $_fieldPrefix    = 'file_data_';

    protected $_tableFile = TABLE_PREFIX.'files';
    protected $_prefixFile = 'files_';

    public function getRecentByGroup($group = '', $limit = 12) {
        $sql = 'SELECT f.* FROM '.$this->_tableFile.' f
           RIGHT JOIN '.$this->_tableName.' fd
               ON f.'.$this->_prefixFile.'id = fd.'.$this->_fieldPrefix.'file_id
           WHERE fd.'.$this->_fieldPrefix.'group = '.$this->doQuote($group).'
           GROUP BY f.'.$this->_prefixFile.'id
           ORDER BY fd.'.$this->_primaryKey.' DESC
           LIMIT 0,'.intval($limit);
       $data = $this->query($sql);

       if(empty($data)) return [];

       $modelFile = VSModel::load('File');

       return $modelFile->parseEntities($data);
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
}
