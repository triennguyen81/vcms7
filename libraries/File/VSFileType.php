<?php
/**
 * Class VSFileType
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, File 1.0
 */

class VSFileType extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . "file_types";
    protected $_primaryKey     = "file_types_id";
    protected $_fieldPrefix    = "file_types_";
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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAllIcon()
    {
        $list = $this->get(
            array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'extension',
                $this->_fieldPrefix . 'icon',
            ), array(), 'ORDER BY '.$this->_fieldPrefix.'name'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_fieldPrefix . 'extension']] = clone $this->_entity->init($v);
        }

        return $data;
    }

    /**
     * Get file type by specified extension.
     * @param  string $extension
     * @return VSFileTypeEntity
     * @author BabyWolf (Tony Nguyen)
     */
    public function getByExtension($extension = '')
    {
        if (empty($extension)) {
            return false;
        }

        $data = $this->first(array(),
            array($this->_fieldPrefix.'extension' => $extension)
        );

        if(empty($data)) return false;

        return $this->parseEntity($data);
    }
}
