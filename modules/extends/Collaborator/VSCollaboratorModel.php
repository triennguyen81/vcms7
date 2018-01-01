<?php
/**
 * Class VSCollaboratorModel
 * @category Module
 * @package Collaborator
 * @author DinhNguyen <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCollaboratorModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'collaborators';
    protected $_primaryKey  = 'collaborators_id';
    protected $_fieldPrefix = 'collaborators_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function getAll($filters = array())
    {
        /**
         * Build condition
         */
        $condition = array();
        // First name and last name
        if (!empty($filters['name'])) {
            $condition[] = 'MATCH(' . $this->_fieldPrefix . 'name' .
            'AGAINST(' . $this->doQuote($filters['search']) . ' IN NATURAL LANGUAGE MODE)';
        }
        // Address fulltext search
        if (!empty($filters['address'])) {
            $condition[] = 'MATCH(' . $this->_fieldPrefix . 'address) ' .
            'AGAINST(' . $this->doQuote($filters['address']) . ' IN NATURAL LANGUAGE MODE)';
        }
        // Other info
        if (!empty($filters['email'])) {
            $condition[] = $this->_fieldPrefix . 'email=' . $this->doQuote($filters['email']);
        }
        if (!empty($filters['phone'])) {
            $condition[] = $this->_fieldPrefix . 'phone=' . $this->doQuote($filters['phone']);
        }
        // Ignore ids
        if (!empty($filters['ignore_ids'])) {
            $condition[] = $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        // Sorting
        // Default sort
        $order = $this->_primaryKey . ' DESC';
        if (!empty($filters['sort'])) {
            $orderString = '';
            foreach ($filters['sort'] as $field => $type) {
                if ($this->_entity->hasField($field)) {
                    $orderString .= $this->_fieldPrefix . $field . ' ' . $type . ',';
                }
            }

            if (!empty($orderString)) {
                $order = trim($orderString, ',');
            }
        }

        $where = '';
        if (!empty($condition)) {
            $where = ' WHERE ' . VSString::implode(' AND ', $condition);
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' ' . $where . ' ORDER BY ' . $order;

        if (empty($filters['unlimit'])) {
            if (empty($filters['limit'])) {
                $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
            } else {
                $pageSize = $filters['limit'];
            }

            $paging = false;
            if (!empty($filters['paging'])) {
                $paging = $filters['paging'];
            }

            $data  = $this->getPagingByCustomSQL($sql, $pageSize, $paging);
            $users = $this->parseEntities($data);

            return $users;
        }

        $data = $this->query($sql);
        // $data = $this->parseEntities($data);
        return $data;
    }

    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . 'email = ' . $this->doQuote($email);

        if (!empty($except)) {
            $where .= ' AND ' . $this->_fieldPrefix . "email <> " . $this->doQuote($except);
        }

        return $this->count($where);
    }
}
