<?php
/**
 * Class VSFileTypeModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, File 1.1
 */

class VSFileTypeModel extends VSFileType
{
    private $__all = array();

    public function getAll($filters = array())
    {
        if(!empty($this->__all)) return $this->__all;

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $sql   = 'SELECT * FROM ' . $this->_tableName;
        $data  = $this->getPagingByCustomSQL($sql, '', $filters);
        $this->__all = $types = $this->parseEntities($data);

        return $types;
    }
}
