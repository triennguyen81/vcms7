<?php
/**
 * Class VSFormbuilderModel
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFormquestionAnswerModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'question_answers';
    protected $_primaryKey  = 'question_answers_id';
    protected $_fieldPrefix = 'question_answers_';

    public function getAll($filter = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];

        if (!empty($filters['name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'name)
                AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['email'])) {
            $conditions[] = $this->_fieldPrefix . 'email LIKE ' . $this->doQuote('%' . $filters['email'] . '%');
            $isSearch     = true;
        }

        if (!empty($filters['phone'])) {
            $conditions[] = $this->_fieldPrefix . 'phone LIKE ' . $this->doQuote('%' . $filters['phone'] . '%');
            $isSearch     = true;
        }
        
        $paging = true;
        if (isset($filters['paging']) && false === $filters['paging']) {
            $paging = false;
        }

        $limit = 20;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }
        // Default order
        $order = ' ORDER BY ' . $this->_primaryKey . ' DESC';
        $sql .= $order;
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
        if (false === $paging) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }

        $items = $this->parseEntities($data);

        return $items;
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
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
