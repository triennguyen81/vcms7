<?php
/**
 * Class VSAdminModelTrait
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2.1
 * @since VCMS 7.5, Admin 1.2.1
 */

trait VSAdminModelTrait {
    /**
     * Get admin by specified email.
     * @param  string $email
     * @param  string $status
     * @return VSAdminEntity
     */
    public function getByEmail($email = '', $status = '')
    {
        if (empty($email)) {
            return false;
        }

        $where = array($this->_fieldPrefix . 'email' => $email);
        if ($status != '') {
            $where[$this->_fieldPrefix . 'status'] = $status;
        }

        $data = $this->get(array(), $where);
        if (empty($data)) {
            return false;
        }

        $admin = $this->parseEntity(current($data));

        return $admin;
    }
}
