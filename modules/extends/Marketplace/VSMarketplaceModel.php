<?php
/**
 * Class VSMarketplaceModel
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplaceModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'sellers';
    protected $_primaryKey = 'sellers_id';
    protected $_fieldPrefix = 'sellers_';

    public function getAll():array {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions   = [];

        $isSearch = false;
        if (isset($filters['search']) && !empty($filters['search'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'name, ' . $this->_fieldPrefix . 'short_name, ' . $this->_fieldPrefix . 'english_name) ' .
            'AGAINST(' . $this->doQuote($filters['search']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        $limit = VSSetting::s('marketplace_admin_pagesize', 20);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        // Sorting
        // Default sort
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = ' ORDER BY ' . $this->_primaryKey . ' DESC';
            if (!empty($filters['sort'])) {
                $orderString = '';
                foreach ($filters['sort'] as $field => $type) {
                    if ($this->_entity->hasField($field)) {
                        $orderString .= $this->_fieldPrefix . $field . ' ' . $type . ',';
                    }
                }

                if (!empty($orderString)) {
                    $order = ' ORDER BY ' . trim($orderString, ',');
                }
            }
        }

        $sql .= $order;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $sellers = $this->parseEntities($data);

        return $sellers;
    }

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
        $this->_entity = VSEntity::load($this);
    }
}
