<?php

require_once 'Trait/VSModel.php';

class VSProfilePublicModel extends VSModelPublic {
    protected $_tableName = TABLE_PREFIX . 'profiles';
    protected $_primaryKey = 'profiles_id';
    protected $_fieldPrefix = 'profiles_';
    
    use VSProfileModelTrait;

     public function getAll($filters = [])
     {
         $sql = 'SELECT * FROM '.$this->_tableName;

         $conditions = [];
         if (!empty($filters['name'])) {
             $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'first_name, '.$this->_fieldPrefix.'last_name)
                 AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
             $isSearch = true;
         }

         $conditions[] = $this->_fieldPrefix.'status > 0';
         if(!empty($conditions)) $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);

         $paging = false;
         if (!empty($filters['paging'])) {
             $paging = $filters['paging'];
         }

         $limit = VSSetting::s('profile_public_limit', 12);
         if (!empty($filters['limit'])) {
             $limit = $filters['limit'];
         }

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
         $profiles = $this->parseEntities($data);

         return $profiles;
     }
    public function loadByCreatorId($creator_id)
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . '
                WHERE  ' . $this->_fieldPrefix . 'creator_id = ' . $creator_id;
        $data = $this->query($sql);

        if (empty($data)) {
            return [];
        }

        $profiles = $this->parseEntities($data);
        return $profiles;
    }
    public function loadByStatus($status = 1)
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . '
                WHERE  ' . $this->_fieldPrefix . 'status = ' . $status . ' 
                ORDER BY ' . $this->_fieldPrefix . 'order DESC ';
        $data = $this->query($sql);

        if (empty($data)) {
            return [];
        }

        $profiles = $this->parseEntities($data);
        return $profiles;
    }
}
