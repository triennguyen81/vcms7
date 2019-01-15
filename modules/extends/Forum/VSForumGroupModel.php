<?php
/**
 * Class VSForumModel
 */

class VSForumGroupModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'forum_groups';
    protected $_primaryKey     = 'forum_groups_id';
    protected $_fieldPrefix    = 'forum_groups_'; 
    
    protected $_guTableName    = TABLE_PREFIX.'forum_group_users';
    protected $_guPrefix       = 'forum_group_users_';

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
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function addUsersToGroup($userIds=array(),$groupId){
        if(empty($groupId)) {
            $this->back();
            throw new VSException(__METHOD__." - group id is empty");
        }
        // Start building mass insert query
        $data = array(
            $this->_guPrefix . 'group_id' => $groupId,
        );

        $arrValues = $arrBind = array();
        foreach ($userIds as $key => $id) {
            $data[$this->_guPrefix . 'user_id']        = $id;
            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_guTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add user to class error");
        }
        return true;
    }

    public function getByUserId($idUser){
        if(!$idUser)
            return false;

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_guTableName . " o " .
        "ON a." . $this->_primaryKey . "=o." . $this->_guPrefix . "group_id " .
        "WHERE o." . $this->_guPrefix . "user_id=? " ;

        $data = $this->query($sql, array($idUser));

        if($data)
            return clone $this->_entity->init(current($data));

        return false;
    }

    public function deleteUser($groupId = 0, $userId = 0){
       if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $groupId   = intval($groupId);
        $userId   = intval($userId);

        $sql = "DELETE FROM " . $this->_guTableName . " " .
        "WHERE " . $this->_guPrefix . "group_id=? " .
        "AND " . $this->_guPrefix . "user_id=? ";
        

        $result = $this->query($sql, array($groupId,$userId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting usre class error. Query: " . $sql);
        }

        return true; 
    }

    public function getUserIdsByGroup($idGroup=0){
        
        $idGroup   = intval($idGroup);

        $sql = "SELECT ".$this->_guPrefix."user_id FROM " . $this->_guTableName.        
        " WHERE " . $this->_guPrefix . "group_id=? ";

        $data = $this->query($sql, array($idGroup));
        return $data;
    }

    public function add($data=array()){
        // Begining the transaction
         $this->start();
         parent::setNoCommit();
         $groupId = parent::add($data);
         // Add user to group
         if($data['user_ids']) {
            $this->__checkUsers($data['user_ids']);
            $this->__addUsers($groupId, $data);
        }
         
         $this->end();
    }

    public function edit($id = 0, $data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);

        if($data['user_ids']){
            $this->__deleteUser($id);
            $this->__addUsers($id, $data);
        }

        $this->end();

        return true;
    }

    private function __checkUsers($idUsers=array()){
        if (empty($idUsers)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $sql = "SELECT * FROM " . $this->_guTableName .
        " WHERE " . $this->_guPrefix . "user_id in(".VSString::implode(",", $idUsers) . ")";

        $result = $this->query($sql, array($idUsers));
       
        $ids=array();

        if($result){
            foreach ($result as $key => $value) {
                $ids[]=$value['forum_group_users_user_id'];
            }
        }
        
        if($ids){
            $sql = "DELETE FROM " . $this->_guTableName .
            " WHERE " . $this->_guPrefix . "user_id in (".VSString::implode(",", $ids) . ")";

            $result = $this->query($sql, array($groupId));
            if ($result === false) {
                $this->back();
                throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
            }
            return $ids;
        }
        return false;        
    }

    private function __deleteUsers($userIds=array()){
        if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $groupId   = intval($groupId);

        $sql = "DELETE FROM " . $this->_guTableName .
        " WHERE " . $this->_guPrefix . "group_id=? ";

        $result = $this->query($sql, array($groupId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }
        return true;
    }

    private function __deleteUser($groupId = 0)
    {
        if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $groupId   = intval($groupId);

        $sql = "DELETE FROM " . $this->_guTableName .
        " WHERE " . $this->_guPrefix . "group_id=? ";

        $result = $this->query($sql, array($groupId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }
        return true;
    }

    private function __addUsers($groupId, $postData=array()){
        if(empty($groupId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }
        // Start building mass insert query
        $data = array(
            $this->_guPrefix . 'group_id' => $groupId,
        );

        $arrValues = $arrBind = array();
        foreach ($postData['user_ids'] as $key => $id) {
            $data[$this->_guPrefix . 'user_id']        = $id;
            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_guTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add user to class error");
        }
        return true;

    }

    public function getAll($filters) {
        
         $elements = array();
         $where    = array();
         if (isset($filters['active']) && $filters['active'] === true) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }

         $elements['where'] = $where;

         $data     = $this->getPagingData($elements);
         $groups  = $this->parseEntities($data);
         return $groups;
    }
}
