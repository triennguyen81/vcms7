<?php
/**
 * Class VSAdminModel
 */

class VSAdminModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'admin';
    protected $_primaryKey = 'admin_id';
    protected $_email      = 'admin_email';
    protected $_password   = 'admin_password';
    protected $_status     = 'admin_status';
    private $__data        = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $results = $this->all();
        foreach ($results as $key => $value) {
            $item                         = clone $this->_entity->init($value);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }

    public function getAdmin($id = 0)
    {
        $id = intval($id);

        if (isset($this->__data[$id])) {
            return $this->__data[$id];
        }

        $data = $this->get(array(), array($this->_primaryKey => $id));

        if (empty($data)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        $item                         = clone $this->_entity->init(current($data));
        $this->__data[$item->getId()] = $item;

        return $item;
    }

    public function getAdminByEmail($email, $status = '')
    {
        $where = array($this->_email => $email);
        if ($status != '') {
            $where = array_merge($where, array($this->_status => $status));
        }
        $data = $this->get(array(), $where);

        if (empty($data)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified email does not exist: " . __LINE__);
            return;
        }
        return current($data);
    }

    public function getOthersAdminByEmail($email, $id, $status = '')
    {
        $where = array(
            $this->_primaryKey . ' <>'    => $id,
            'AND ' . $this->_email . ' =' => $email,
        );
        if ($status != '') {
            $where = array_merge($where, array($this->_status => $status));
        }
        $data = $this->get(array(), $where);

        if (empty($data)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified email does not exist: " . __LINE__);
            return;
        }
        return current($data);
    }

    public function insertAdmin($data = array())
    {
        $item = $this->getAdminByEmail($data[$this->_email]);
        if ($item) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id exist: " . __LINE__);
            return;
        }

        $item = $this->_entity->init($data);
        $id   = $this->insert($item->getMappingData());

        if (!$id) {
            return;
        }

        //Password
        if (!empty($data[$this->_password])) {
            $hash   = VSPassword::passwordHash($data[$this->_password]);
            $result = $this->update(array($this->_password => $hash), array($this->_primaryKey => $id));
        }

        return $id;
    }

    public function deleteAdmin($id = 0)
    {
        $item = $this->getAdmin($id);
        if (!$item) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        if (!$this->delete($id)) {
            return;
        }

        unset($this->__data[$item->getId()]);

        return true;
    }

    public function updateAdmin($id = 0, $data = array())
    {
        $item = $this->getAdmin($id);
        if (!$item) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        $item   = $this->_entity->init($data);
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            return;
        }

        //Password
        if (!empty($data[$this->_password])) {
            $hash   = VSPassword::passwordHash($data[$this->_password]);
            $result = $this->update(array($this->_password => $hash), array($this->_primaryKey => $id));
        } else {
            unset($data[$this->_password]);
        }

        return true;
    }

    public function adminIsLoggedIn()
    {
        return VSSession::adminIsLoggedIn();
    }
}
