<?php
/**
 * Class VSPermissionModel
 * @category Module
 * @package Permission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Permission 1.0
 */

class VSPermissionModel extends VSAdminPermission
{
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function checkExist($path='') {
        if(empty($path)) return true;

        $result = $this->count($this->_fieldPrefix.'path='.$this->doQuote($path));
        if($result > 0) return true;

        return false;
    }
}
