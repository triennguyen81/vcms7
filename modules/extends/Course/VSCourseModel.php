<?php
/**
 * Class VSCourseModel
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.4.1
 * @since VCMS 7.0, Banner 1.0
 */

require_once __DIR__ . DS . 'VSCourseStatus' . PHP_EXT;

class VSCourseModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'courses';
    protected $_primaryKey  = 'courses_id';
    protected $_fieldPrefix = 'courses_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Get all courses in table
     * @return array array object banner entity
     */
    public function getAll()
    {
        $elements = [
            'paging' => true,
            'order'  => $this->_primaryKey . ' DESC',
        ];

        $list = $this->getPaging($elements);

        return $this->parseEntities($list);
    }
}
