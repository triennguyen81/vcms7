<?php
/**
 * Class VSAdminModelBackend
 */

class VSAdminModelBackend extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'admin';
    protected $_primaryKey = 'admin_id';
    protected $_data       = array();

    public function __construct()
    {
        parent::__construct();
        $this->entity = VSEntity::getInstance()->load($this, 'VSAdminEntity');
    }

    public function reset()
    {
        $this->_data = array();
    }

    protected function _makeItem($data = array())
    {
        $this->entity->setId($data['admin_id']);
        $this->entity->setEmail($data['admin_email']);
        $this->entity->setFirstName($data['admin_first_name']);
        $this->entity->setLastName($data['admin_last_name']);
        $this->entity->setStatus($data['admin_status']);

        return $this->entity;
    }

    public function getAll()
    {
        $results = $this->all();
        foreach ($results as $key => $value) {
            $item                        = clone $this->_makeItem($value);
            $this->_data[$item->getId()] = $item;
        }

        return $this->_data;
    }

    public function getById($id = 0)
    {
        $id = intval($id);

        if (isset($this->_data[$id])) {
            return $this->_data[$id];
        }

        $data = $this->get(array(), array($this->_primaryKey => $id));

        if (empty($data)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        $item                        = $this->_makeItem(current($data));
        $this->_data[$item->getId()] = $item;

        return $item;
    }

    public function insertAdmin($data = array())
    {
        $item = $this->_makeItem($data);
        $id   = $this->insert($item->getMappingData());

        if (!$id) {
            return;
        }

        return $id;
    }

    public function deleteAdmin($id = 0)
    {
        $item = $this->getById($id);
        if (!$item) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        // Error deleting?
        if (!$this->delete($id)) {
            return;
        }

        unset($this->_data[$item->getId()]);

        return true;
    }

    public function updateAdmin($id = 0, $data = array())
    {
        $item = $this->getById($id);
        if (!$item) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Admin with specified id does not exist: " . __LINE__);
            return;
        }

        $item   = $this->_makeItem($data);
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            return;
        }

        return true;
    }

}
